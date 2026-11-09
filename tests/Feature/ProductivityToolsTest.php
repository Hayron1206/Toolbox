<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\ArquivoResultadoService;
use App\Services\PdfCompressionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Process;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use TCPDF;
use Tests\TestCase;
use ZipArchive;

class ProductivityToolsTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        config(['cache.stores.history' => ['driver' => 'array', 'serialize' => false]]);
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    protected function tearDown(): void
    {
        if (isset($this->user)) {
            app(ArquivoResultadoService::class)->limparHistorico($this->user->id);
        }

        parent::tearDown();
    }

    public function test_text_tools_clean_deduplicate_split_and_format_text(): void
    {
        $this->post(route('ferramentas.texto.limpador.post'), [
            'texto_input' => 'Olá, mundo! 123 @',
        ])->assertOk()->assertSee('Olá mundo 123');

        $this->post(route('ferramentas.texto.duplicatas.post'), [
            'texto_input' => "Ana\nana\nBruno\nBruno",
            'ignorar_caixa' => '1',
            'remover_em_branco' => '1',
        ])->assertOk()->assertSee('Duplicatas removidas');

        $this->post(route('ferramentas.texto.separador.post'), [
            'texto_input' => "Ana\nBruno\nCarla",
            'tamanho_grupo' => 2,
        ])->assertOk()->assertSee('--- Grupo 2 ---')->assertSee('Carla');

        $this->post(route('ferramentas.texto.formatador.post'), [
            'texto_input' => "  OI   MUNDO.  OUTRA FRASE!\n\nTERCEIRA   LINHA  ",
            'acao' => 'frase',
            'opcoes' => ['aparar_linhas', 'reduzir_espacos', 'remover_linhas_vazias'],
        ])->assertOk()->assertSee('Oi mundo. Outra frase!')->assertSee('Terceira linha');

        $entradas = collect(Cache::store('history')->get('tool-history:user:' . $this->user->id));
        $this->assertEqualsCanonicalizing([
            'ferramentas.texto.limpador',
            'ferramentas.texto.duplicatas',
            'ferramentas.texto.separador',
            'ferramentas.texto.formatador',
        ], $entradas->pluck('tool_key')->all());
        $formatador = $entradas->firstWhere('tool_key', 'ferramentas.texto.formatador');
        $this->assertSame('frase', $formatador['options']['acao']);
        $this->assertSame(['aparar_linhas', 'reduzir_espacos', 'remover_linhas_vazias'], $formatador['options']['opcoes']);
    }

    public function test_image_resize_creates_a_resized_file_and_history_entry(): void
    {
        $this->post(route('ferramentas.imagem.redimensionar.post'), [
            'imagem' => UploadedFile::fake()->image('foto.png', 32, 24),
            'largura' => 16,
            'altura' => 12,
        ])->assertRedirect();

        $entrada = $this->historyEntry('ferramentas.imagem.redimensionar');
        $resultado = app(ArquivoResultadoService::class)->obter($entrada['result_token'], $this->user->id);
        $dimensoes = getimagesize($resultado['caminho']);

        $this->assertSame([16, 12], [$dimensoes[0], $dimensoes[1]]);
        $this->assertSame(['width' => 16, 'height' => 12], $entrada['options']);
    }

    public function test_batch_image_compression_creates_a_zip_and_history_entry(): void
    {
        $this->post(route('ferramentas.imagem.comprimir.post'), [
            'lote' => '1',
            'imagens' => [
                UploadedFile::fake()->image('um.png', 20, 20),
                UploadedFile::fake()->image('dois.png', 20, 20),
            ],
            'qualidade' => 65,
        ])->assertRedirect();

        $entrada = $this->historyEntry('ferramentas.imagem.comprimir');
        $resultado = app(ArquivoResultadoService::class)->obter($entrada['result_token'], $this->user->id);
        $zip = new ZipArchive();

        $this->assertSame('imagens_comprimidas.zip', $entrada['output_name']);
        $this->assertSame(true, $zip->open($resultado['caminho']));
        $this->assertSame(2, $zip->numFiles);
        $this->assertNotFalse($zip->locateName('01_um_comprimida.png'));
        $this->assertNotFalse($zip->locateName('02_dois_comprimida.png'));
        $zip->close();
    }

    public function test_image_converter_writes_all_supported_output_formats(): void
    {
        foreach (['jpeg', 'png', 'webp', 'gif', 'bmp', 'avif'] as $formato) {
            $this->post(route('ferramentas.imagem.conversor_imagem.post'), [
                'imagens' => [UploadedFile::fake()->image('entrada.png', 18, 18)],
                'formato_destino' => $formato,
                'qualidade' => 'equilibrada',
            ])->assertRedirect();
        }

        $entradas = collect(Cache::store('history')->get('tool-history:user:' . $this->user->id))
            ->where('tool_key', 'ferramentas.imagem.conversor_imagem');

        $this->assertCount(6, $entradas);
        $this->assertEqualsCanonicalizing(['jpg', 'png', 'webp', 'gif', 'bmp', 'avif'], $entradas->pluck('output_name')->map(fn ($nome) => pathinfo($nome, PATHINFO_EXTENSION))->all());

        foreach ($entradas as $entrada) {
            $resultado = app(ArquivoResultadoService::class)->obter($entrada['result_token'], $this->user->id);
            $this->assertFileExists($resultado['caminho']);
            $this->assertGreaterThan(0, filesize($resultado['caminho']));
        }
    }

    public function test_batch_image_conversion_creates_named_zip(): void
    {
        $this->post(route('ferramentas.imagem.conversor_imagem.post'), [
            'imagens' => [
                UploadedFile::fake()->image('um.png', 16, 16),
                UploadedFile::fake()->image('dois.png', 16, 16),
            ],
            'formato_destino' => 'webp',
            'qualidade' => 'alta',
            'nome_arquivo' => 'colecao',
        ])->assertRedirect();

        $entrada = $this->historyEntry('ferramentas.imagem.conversor_imagem');
        $resultado = app(ArquivoResultadoService::class)->obter($entrada['result_token'], $this->user->id);
        $zip = new ZipArchive();

        $this->assertSame('colecao.zip', $entrada['output_name']);
        $this->assertSame(true, $zip->open($resultado['caminho']));
        $this->assertSame(2, $zip->numFiles);
        $zip->close();
    }

    public function test_pdf_to_images_uses_python_process_and_saves_the_result(): void
    {
        Process::fake(function ($process) {
            $diretorioSaida = $process->command[3];
            (new ImageManager(new Driver()))
                ->create(12, 12, '#336699')
                ->save($diretorioSaida . DIRECTORY_SEPARATOR . 'pagina.png');

            return Process::result();
        });

        $this->post(route('ferramentas.imagem.pdf_para_imagens.post'), [
            'pdfs' => [$this->pdfUpload('documento.pdf')],
            'formato' => 'png',
        ])->assertRedirect();

        $entrada = $this->historyEntry('ferramentas.imagem.pdf_para_imagens');
        $resultado = app(ArquivoResultadoService::class)->obter($entrada['result_token'], $this->user->id);
        $this->assertSame('documento_pag_1.png', $entrada['output_name']);
        $this->assertSame('image/png', $resultado['mime_type']);
        $this->assertFileExists($resultado['caminho']);
    }

    public function test_pdf_merge_and_image_to_pdf_create_valid_pdf_results(): void
    {
        $this->post(route('ferramentas.pdf.juntar.post'), [
            'pdfs' => [$this->pdfUpload('um.pdf'), $this->pdfUpload('dois.pdf')],
            'nome_arquivo' => 'juntado',
        ])->assertRedirect();

        $resultadoJuntado = $this->resultFor('ferramentas.pdf.juntar');
        $this->assertStringStartsWith('%PDF-', file_get_contents($resultadoJuntado['caminho']));

        $this->post(route('ferramentas.pdf.imagens_para_pdf.post'), [
            'imagens' => [UploadedFile::fake()->image('foto.png', 20, 15)],
            'nome_arquivo' => 'fotos',
            'margem' => 'pequena',
            'orientacao' => 'P',
            'tamanho_pagina' => 'A4',
            'qualidade' => 'media',
        ])->assertRedirect();

        $resultadoImagens = $this->resultFor('ferramentas.pdf.imagens_para_pdf');
        $this->assertStringStartsWith('%PDF-', file_get_contents($resultadoImagens['caminho']));
    }

    public function test_pdf_compression_saves_a_valid_compressed_result(): void
    {
        $arquivoComprimido = storage_path('app/teste-pdf-comprimido-' . uniqid() . '.pdf');
        file_put_contents($arquivoComprimido, $this->pdfContent('PDF comprimido'));

        $compressor = $this->mock(PdfCompressionService::class);
        $compressor->shouldReceive('comprimir')->once()->andReturn($arquivoComprimido);

        $this->post(route('ferramentas.pdf.comprimir.post'), [
            'pdf' => $this->pdfUpload('original.pdf'),
            'qualidade' => 'media',
        ])->assertRedirect();

        $entrada = $this->historyEntry('ferramentas.pdf.comprimirpdf');
        $resultado = app(ArquivoResultadoService::class)->obter($entrada['result_token'], $this->user->id);
        $this->assertStringStartsWith('%PDF-', file_get_contents($resultado['caminho']));
        $this->assertSame('media', $entrada['options']['quality']);
    }

    public function test_qr_code_preview_and_generation_work(): void
    {
        $dados = [
            'conteudo' => 'https://toolbox.test',
            'largura' => 240,
            'altura' => 240,
            'fundo' => 'com_fundo',
        ];

        $this->post(route('ferramentas.utilitarios.qrcode.preview'), $dados)
            ->assertOk()
            ->assertHeader('content-type', 'image/svg+xml')
            ->assertSee('<svg', false);

        $this->post(route('ferramentas.utilitarios.qrcode.post'), $dados + [
            'formato' => 'svg',
            'nome_arquivo' => 'link-toolbox',
        ])->assertRedirect();

        $entrada = $this->historyEntry('ferramentas.utilitarios.qrcode');
        $resultado = app(ArquivoResultadoService::class)->obter($entrada['result_token'], $this->user->id);
        $this->assertSame('link_toolbox.svg', $entrada['output_name']);
        $this->assertStringContainsString('<svg', file_get_contents($resultado['caminho']));
    }

    public function test_zip_compactor_creates_an_archive_with_the_uploaded_files(): void
    {
        $this->post(route('ferramentas.utilitarios.compactar_zip.post'), [
            'arquivos' => [
                UploadedFile::fake()->createWithContent('um.txt', 'conteudo um'),
                UploadedFile::fake()->createWithContent('dois.txt', 'conteudo dois'),
            ],
            'nome' => 'documentos',
        ])->assertRedirect();

        $entrada = $this->historyEntry('ferramentas.utilitarios.compactar_zip');
        $resultado = app(ArquivoResultadoService::class)->obter($entrada['result_token'], $this->user->id);
        $zip = new ZipArchive();

        $this->assertSame('compactado_documentos.zip', $entrada['output_name']);
        $this->assertSame(true, $zip->open($resultado['caminho']));
        $this->assertSame(2, $zip->numFiles);
        $this->assertSame('conteudo um', $zip->getFromName('01_um.txt'));
        $this->assertSame('conteudo dois', $zip->getFromName('02_dois.txt'));
        $zip->close();
    }

    private function historyEntry(string $toolKey): array
    {
        $entry = collect(Cache::store('history')->get('tool-history:user:' . $this->user->id))
            ->first(fn (array $item) => $item['tool_key'] === $toolKey);

        $this->assertIsArray($entry, "Não foi encontrado registro para {$toolKey}.");

        return $entry;
    }

    private function resultFor(string $toolKey): array
    {
        $entry = $this->historyEntry($toolKey);

        return app(ArquivoResultadoService::class)->obter($entry['result_token'], $this->user->id);
    }

    private function pdfUpload(string $nome): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($nome, $this->pdfContent($nome));
    }

    private function pdfContent(string $titulo): string
    {
        $pdf = new TCPDF();
        $pdf->AddPage();
        $pdf->Write(0, $titulo);

        return $pdf->Output('', 'S');
    }
}
