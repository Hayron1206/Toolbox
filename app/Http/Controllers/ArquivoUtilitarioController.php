<?php

namespace App\Http\Controllers;

use App\Services\ArquivoResultadoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;
use ZipArchive;

class ArquivoUtilitarioController extends Controller
{
    public function __construct(private readonly ArquivoResultadoService $resultados)
    {
    }

    public function hash(): View
    {
        return view('ferramentas.utilitarios.hash', ['hashes' => []]);
    }

    public function calcularHash(Request $request): View|RedirectResponse
    {
        $dados = $request->validate([
            'arquivos' => ['required', 'array', 'min:1', 'max:20'],
            'arquivos.*' => ['required', 'file', 'max:20480'],
        ], [
            'arquivos.required' => 'Selecione pelo menos um arquivo.',
            'arquivos.max' => 'Selecione no máximo 20 arquivos.',
            'arquivos.*.max' => 'Cada arquivo pode ter no máximo 20 MB.',
        ]);

        try {
            $hashes = array_map(function (UploadedFile $arquivo) {
                $md5 = hash_file('md5', $arquivo->getPathname());
                $sha256 = hash_file('sha256', $arquivo->getPathname());

                if (! is_string($md5) || ! is_string($sha256)) {
                    throw new RuntimeException('Não foi possível ler um dos arquivos selecionados.');
                }

                return [
                    'nome' => $this->nomeOriginal($arquivo),
                    'md5' => $md5,
                    'sha256' => $sha256,
                ];
            }, $dados['arquivos']);
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'Não foi possível calcular os hashes. Confira os arquivos e tente novamente.');
        }

        return view('ferramentas.utilitarios.hash', ['hashes' => $hashes]);
    }

    public function renomeador(): View
    {
        return view('ferramentas.utilitarios.renomeador');
    }

    public function processarRenomeador(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'arquivos' => ['required', 'array', 'min:1', 'max:20'],
            'arquivos.*' => ['required', 'file', 'max:20480'],
            'prefixo' => ['required', 'string', 'max:50', 'regex:/^[\pL\pN _.-]+$/u'],
            'inicio' => ['required', 'integer', 'min:1', 'max:999999'],
        ], [
            'arquivos.required' => 'Selecione pelo menos um arquivo.',
            'arquivos.max' => 'Selecione no máximo 20 arquivos.',
            'arquivos.*.max' => 'Cada arquivo pode ter no máximo 20 MB.',
            'inicio.min' => 'A numeração inicial deve ser maior que zero.',
        ]);

        $arquivos = $dados['arquivos'];
        $prefixo = Str::slug(trim((string) ($dados['prefixo'] ?? '')), '_') ?: 'arquivo';
        $inicio = (int) $dados['inicio'];
        $nomesNoZip = array_map(
            fn (UploadedFile $arquivo, int $indice) => $prefixo . '_' . str_pad((string) ($inicio + $indice), 3, '0', STR_PAD_LEFT) . $this->extensaoComPonto($arquivo),
            $arquivos,
            array_keys($arquivos)
        );

        return $this->responderComZip(
            $request,
            $arquivos,
            $nomesNoZip,
            'arquivos_renomeados.zip',
            'ferramentas.utilitarios.renomeador',
            ['prefix' => $prefixo, 'start_number' => $inicio],
            'Não foi possível preparar os arquivos renomeados. Confira a extensão ZIP do PHP e tente novamente.'
        );
    }

    public function organizador(): View
    {
        return view('ferramentas.utilitarios.organizador');
    }

    public function processarOrganizador(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'arquivos' => ['required', 'array', 'min:1', 'max:20'],
            'arquivos.*' => ['required', 'file', 'max:20480'],
            'group_by' => ['sometimes', 'string', 'in:extension,category,date,initial_letter'],
            'datas_arquivo' => ['required_if:group_by,date', 'array'],
            'datas_arquivo.*' => ['nullable', 'date_format:Y-m-d'],
            'nome_arquivo' => ['required', 'string', 'max:100', 'regex:/^[\pL\pN][\pL\pN _.-]*$/u'],
            'pastas' => ['sometimes', 'array'],
            'pastas.*' => ['required', 'string', 'max:50', 'regex:/^[\pL\pN][\pL\pN _.-]*$/u'],
        ], [
            'arquivos.required' => 'Selecione pelo menos um arquivo.',
            'arquivos.max' => 'Selecione no máximo 20 arquivos.',
            'arquivos.*.max' => 'Cada arquivo pode ter no máximo 20 MB.',
            'nome_arquivo.regex' => 'O nome do ZIP deve começar com uma letra ou número e conter apenas letras, números, espaços, pontos, hífens ou sublinhados.',
            'pastas.*.regex' => 'Os nomes das pastas devem começar com uma letra ou número e conter apenas letras, números, espaços, pontos, hífens ou sublinhados.',
        ]);

        $arquivos = $dados['arquivos'];
        $groupBy = $dados['group_by'] ?? 'extension';
        $datasArquivo = array_values($dados['datas_arquivo'] ?? []);

        if ($groupBy === 'date' && count($datasArquivo) !== count($arquivos)) {
            return back()->withInput()->withErrors([
                'datas_arquivo' => 'Não foi possível ler a data de modificação de cada arquivo. Selecione os arquivos novamente.',
            ]);
        }

        $nomesNoZip = [];
        $nomesUsados = [];
        $pastasSolicitadas = $dados['pastas'] ?? [];
        $pastasUsadas = [];

        foreach ($arquivos as $indice => $arquivo) {
            [$chavePasta, $pastaPadrao] = $this->grupoOrganizador(
                $arquivo,
                $groupBy,
                $datasArquivo[$indice] ?? null
            );
            $pasta = Str::slug(trim((string) ($pastasSolicitadas[$chavePasta] ?? $pastaPadrao)), '_');
            $pastasUsadas[$chavePasta] = $pasta;
            $nomesNoZip[] = $this->nomeUnicoNoZip($pasta, $this->nomeOriginal($arquivo), $nomesUsados);
        }

        $nomeBaseZip = pathinfo(trim($dados['nome_arquivo']), PATHINFO_FILENAME);
        $nomeArquivo = Str::slug($nomeBaseZip, '_') . '.zip';

        return $this->responderComZip(
            $request,
            $arquivos,
            $nomesNoZip,
            $nomeArquivo,
            'ferramentas.utilitarios.organizador',
            ['group_by' => $groupBy, 'folders' => $pastasUsadas],
            'Não foi possível organizar os arquivos. Confira a extensão ZIP do PHP e tente novamente.'
        );
    }

    private function grupoOrganizador(UploadedFile $arquivo, string $groupBy, ?string $dataModificacao): array
    {
        return match ($groupBy) {
            'category' => $this->grupoPorCategoria($arquivo),
            'date' => [
                $dataModificacao ? 'data_' . str_replace('-', '_', $dataModificacao) : 'data_sem_data',
                $dataModificacao ?: 'sem_data',
            ],
            'initial_letter' => $this->grupoPorLetraInicial($arquivo),
            default => $this->grupoPorExtensao($arquivo),
        };
    }

    private function grupoPorExtensao(UploadedFile $arquivo): array
    {
        $extensao = $this->extensao($arquivo);

        return [
            $extensao !== '' ? 'ext_' . $extensao : 'sem_extensao',
            $extensao !== '' ? $extensao : 'sem_extensao',
        ];
    }

    private function grupoPorCategoria(UploadedFile $arquivo): array
    {
        $extensoes = [
            'imagens' => ['avif', 'bmp', 'gif', 'jpeg', 'jpg', 'png', 'svg', 'tif', 'tiff', 'webp'],
            'documentos' => ['csv', 'doc', 'docx', 'odt', 'pdf', 'ppt', 'pptx', 'rtf', 'txt', 'xls', 'xlsx'],
            'audio' => ['aac', 'flac', 'm4a', 'mp3', 'ogg', 'wav', 'wma'],
            'video' => ['avi', 'm4v', 'mkv', 'mov', 'mp4', 'mpeg', 'mpg', 'webm', 'wmv'],
            'compactados' => ['7z', 'gz', 'rar', 'tar', 'zip'],
        ];
        $extensao = $this->extensao($arquivo);
        $categoria = 'outros';

        foreach ($extensoes as $nomeCategoria => $extensoesCategoria) {
            if (in_array($extensao, $extensoesCategoria, true)) {
                $categoria = $nomeCategoria;
                break;
            }
        }

        return ['categoria_' . $categoria, $categoria];
    }

    private function grupoPorLetraInicial(UploadedFile $arquivo): array
    {
        $nome = $this->nomeOriginal($arquivo);
        $inicial = mb_strtoupper(mb_substr($nome, 0, 1, 'UTF-8'), 'UTF-8');
        $inicialAscii = Str::ascii($inicial);

        if (preg_match('/^[A-Z]$/', $inicialAscii)) {
            return ['letra_' . $inicialAscii, $inicialAscii];
        }

        if (preg_match('/^[0-9]$/', $inicial)) {
            return ['letra_0_9', '0-9'];
        }

        return ['letra_outros', 'outros'];
    }

    private function responderComZip(
        Request $request,
        array $arquivos,
        array $nomesNoZip,
        string $nomeArquivo,
        string $toolKey,
        array $options,
        string $mensagemErro
    ): RedirectResponse {
        try {
            $caminhoZip = $this->criarZip($arquivos, $nomesNoZip);

            try {
                $token = $this->resultados->criar(
                    $caminhoZip,
                    $nomeArquivo,
                    'application/zip',
                    (int) $request->user()->id,
                    $toolKey,
                    [
                        'input_files' => array_map(fn (UploadedFile $arquivo) => $this->nomeOriginal($arquivo), $arquivos),
                        'options' => $options,
                    ]
                );
            } finally {
                if (is_file($caminhoZip) && ! unlink($caminhoZip)) {
                    report(new RuntimeException('Não foi possível remover um arquivo ZIP temporário.'));
                }
            }
        } catch (Throwable $exception) {
            report($exception);

            return back()->withInput()->with('error', $mensagemErro);
        }

        return redirect()->route('ferramentas.resultado_arquivo', $token);
    }

    private function criarZip(array $arquivos, array $nomesNoZip): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('A extensão ZIP do PHP está desabilitada.');
        }

        $caminhoZip = storage_path('app/utilitario_' . Str::random(40) . '.zip');
        $zip = new ZipArchive();

        if ($zip->open($caminhoZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            if (is_file($caminhoZip) && ! unlink($caminhoZip)) {
                report(new RuntimeException('Não foi possível remover um arquivo ZIP temporário.'));
            }

            throw new RuntimeException('Não foi possível criar o arquivo ZIP.');
        }

        $aberto = true;

        try {
            foreach ($arquivos as $indice => $arquivo) {
                if (! isset($nomesNoZip[$indice]) || ! $zip->addFile($arquivo->getPathname(), $nomesNoZip[$indice])) {
                    throw new RuntimeException('Não foi possível adicionar um arquivo ao ZIP.');
                }
            }

            if (! $zip->close()) {
                throw new RuntimeException('Não foi possível finalizar o arquivo ZIP.');
            }
            $aberto = false;
        } catch (Throwable $exception) {
            if ($aberto) {
                try {
                    $zip->close();
                } catch (Throwable $erroFechamento) {
                    report($erroFechamento);
                }
            }

            if (is_file($caminhoZip) && ! unlink($caminhoZip)) {
                report(new RuntimeException('Não foi possível remover um arquivo ZIP temporário.'));
            }

            throw $exception;
        }

        return $caminhoZip;
    }

    private function nomeOriginal(UploadedFile $arquivo): string
    {
        $nome = basename(str_replace('\\', '/', $arquivo->getClientOriginalName()));
        $nome = preg_replace('/[\x00-\x1F\x7F]/', '_', $nome) ?? '';

        return in_array($nome, ['', '.', '..'], true) ? 'arquivo' : $nome;
    }

    private function extensao(UploadedFile $arquivo): string
    {
        $extensao = strtolower(pathinfo($this->nomeOriginal($arquivo), PATHINFO_EXTENSION));

        return preg_replace('/[^a-z0-9]+/', '', $extensao) ?? '';
    }

    private function extensaoComPonto(UploadedFile $arquivo): string
    {
        $extensao = $this->extensao($arquivo);

        return $extensao !== '' ? '.' . $extensao : '';
    }

    private function nomeUnicoNoZip(string $pasta, string $nome, array &$nomesUsados): string
    {
        $nomeBase = pathinfo($nome, PATHINFO_FILENAME);
        $extensao = pathinfo($nome, PATHINFO_EXTENSION);
        $candidato = $nome;
        $sufixo = 2;
        $caminho = $pasta . '/' . $candidato;

        while (isset($nomesUsados[strtolower($caminho)])) {
            $candidato = $nomeBase . '_' . $sufixo++ . ($extensao !== '' ? '.' . $extensao : '');
            $caminho = $pasta . '/' . $candidato;
        }

        $nomesUsados[strtolower($caminho)] = true;

        return $caminho;
    }
}
