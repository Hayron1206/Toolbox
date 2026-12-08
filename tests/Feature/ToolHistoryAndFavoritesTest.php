<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Tests\TestCase;

class ToolHistoryAndFavoritesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['cache.stores.history' => ['driver' => 'array', 'serialize' => false]]);
    }

    public function test_user_can_add_and_remove_image_compression_from_favorites(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('favoritos.store', ['toolKey' => 'ferramentas.imagem.comprimir']))
            ->assertRedirect();

        $this->assertDatabaseHas('user_favorites', [
            'user_id' => $user->id,
            'tool_key' => 'ferramentas.imagem.comprimir',
        ]);

        $this->get(route('ferramentas.imagem.comprimir'))
            ->assertOk();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Remover dos favoritos');

        $this->get(route('favoritos.index'))
            ->assertOk()
            ->assertSee('Comprimir Imagens');

        $this->delete(route('favoritos.destroy', ['toolKey' => 'ferramentas.imagem.comprimir']))
            ->assertRedirect();

        $this->assertDatabaseMissing('user_favorites', [
            'user_id' => $user->id,
            'tool_key' => 'ferramentas.imagem.comprimir',
        ]);

        $this->get(route('favoritos.index'))
            ->assertOk()
            ->assertSee('Sua lista está vazia');
    }

    public function test_pdf_compression_can_be_favorited_and_home_renders_search_sidebar_and_favorites_section(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('tool-search-input')
            ->assertSee('Exibindo todas as 21 ferramentas disponíveis')
            ->assertSee('Calculadora Hash')
            ->assertSee('Renomeador em massa')
            ->assertSee('Organizador de arquivos')
            ->assertSee('data-widget="sidebar-search"', false)
            ->assertDontSee('id="favorites-section"', false);

        $this->post(route('favoritos.store', ['toolKey' => 'ferramentas.pdf.comprimirpdf']))
            ->assertRedirect();

        $this->assertDatabaseHas('user_favorites', [
            'user_id' => $user->id,
            'tool_key' => 'ferramentas.pdf.comprimirpdf',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="favorites-section"', false)
            ->assertSee('Comprimir PDFs');

        $this->get(route('favoritos.index'))
            ->assertOk()
            ->assertSee('Comprimir PDFs');
    }

    public function test_successful_image_compression_is_saved_in_user_history(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->post(route('ferramentas.imagem.comprimir.post'), [
            'imagem' => UploadedFile::fake()->image('foto.jpg', 24, 24)->size(120),
            'qualidade' => 60,
        ]);

        $response->assertRedirect();
        $historico = collect(Cache::store('history')->get('tool-history:user:' . $user->id))->sole();
        $this->assertSame('ferramentas.imagem.comprimir', $historico['tool_key']);
        $this->assertSame('foto_comprimida.jpg', $historico['output_name']);
        $this->assertSame(['foto.jpg'], $historico['input_files']);
        $this->assertSame(60, $historico['options']['quality']);
        $this->assertGreaterThan(0, $historico['output_size']);
        $this->assertSame(now()->addDays(30)->toDateString(), \Illuminate\Support\Carbon::parse($historico['expires_at'])->toDateString());

        $this->get(route('historico.index'))
            ->assertOk()
            ->assertSee('Histórico')
            ->assertSee('foto.jpg')
            ->assertSee('foto_comprimida.jpg');

        $this->get(route('ferramentas.resultado_arquivo.download', $historico['result_token']))
            ->assertOk();

        $this->delete(route('historico.destroy', $historico['result_token']))
            ->assertRedirect();

        $this->assertSame([], Cache::store('history')->get('tool-history:user:' . $user->id, []));
        $this->get(route('ferramentas.resultado_arquivo.download', $historico['result_token']))
            ->assertNotFound();
    }

    public function test_history_renders_array_values_in_options(): void
    {
        $user = User::factory()->create();
        app(\App\Services\ArquivoResultadoService::class)->registrarHistorico($user->id, [
            'tool_key' => 'ferramentas.imagem.conversor_imagem',
            'input_files' => ['entrada.png'],
            'options' => [
                'formats' => ['png', 'jpg'],
                'group_by' => 'extension',
                'folders' => ['ext_png' => 'png', 'ext_jpg' => 'jpg'],
            ],
            'output_name' => 'saida.zip',
            'status' => 'completed',
        ]);

        $this->actingAs($user)
            ->get(route('historico.index'))
            ->assertOk()
            ->assertSee('Formatos: PNG, JPG')
            ->assertSee('Agrupar por: Extensão')
            ->assertSee('Pastas de destino: png, jpg')
            ->assertDontSee('ext_png')
            ->assertDontSee('group_by');
    }

    public function test_user_can_clear_all_cached_history(): void
    {
        $user = User::factory()->create();
        app(\App\Services\ArquivoResultadoService::class)->registrarHistorico($user->id, [
            'tool_key' => 'ferramentas.imagem.comprimir',
            'input_files' => ['uma.png'],
            'options' => ['quality' => 60],
            'output_name' => 'uma_comprimida.png',
            'result_token' => Str::random(64),
            'status' => 'completed',
        ]);

        $this->actingAs($user)
            ->delete(route('historico.destroy_all'))
            ->assertRedirect();

        $this->assertNull(Cache::store('history')->get('tool-history:user:' . $user->id));
    }

    public function test_cached_history_expires_after_thirty_days(): void
    {
        $user = User::factory()->create();
        app(\App\Services\ArquivoResultadoService::class)->registrarHistorico($user->id, [
            'tool_key' => 'imagem.comprimir',
            'input_files' => ['antiga.png'],
            'options' => ['quality' => 60],
            'output_name' => 'antiga_comprimida.png',
            'result_token' => Str::random(64),
            'status' => 'completed',
        ]);

        $this->travel(31)->days();

        $this->actingAs($user)
            ->get(route('historico.index'))
            ->assertOk()
            ->assertSee('Ainda não há operações registradas.');

        $this->assertNull(Cache::store('history')->get('tool-history:user:' . $user->id));
    }

    public function test_history_shows_fifteen_items_per_adminlte_page(): void
    {
        $user = User::factory()->create();
        $resultados = app(\App\Services\ArquivoResultadoService::class);

        for ($indice = 0; $indice < 16; $indice++) {
            $this->travel(1)->second();
            $resultados->registrarHistorico($user->id, [
                'tool_key' => 'ferramentas.imagem.comprimir',
                'input_files' => [sprintf('entrada-%02d.png', $indice)],
                'options' => ['quality' => 60],
                'output_name' => sprintf('saida-%02d.png', $indice),
                'result_token' => Str::random(64),
                'status' => 'completed',
            ]);
        }

        $this->actingAs($user)
            ->get(route('historico.index'))
            ->assertOk()
            ->assertSee('entrada-15.png')
            ->assertDontSee('entrada-00.png')
            ->assertSee('pagination');

        $this->get(route('historico.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('entrada-00.png')
            ->assertDontSee('entrada-15.png');
    }

    public function test_history_time_is_rendered_in_the_configured_sao_paulo_timezone(): void
    {
        config(['app.timezone' => 'America/Sao_Paulo']);
        $user = User::factory()->create();
        $createdAt = Carbon::now('UTC')->setTime(15, 0, 0);

        Cache::store('history')->put('tool-history:user:' . $user->id, [[
            'tool_key' => 'ferramentas.imagem.comprimir',
            'input_files' => ['hora.png'],
            'options' => ['quality' => 60],
            'output_name' => 'hora_comprimida.png',
            'result_token' => Str::random(64),
            'status' => 'completed',
            'created_at' => $createdAt->toIso8601String(),
            'expires_at' => $createdAt->copy()->addDays(30)->toIso8601String(),
        ]], now()->addDays(30));

        $horarioEsperado = $createdAt->copy()->setTimezone('America/Sao_Paulo')->format('d/m/Y H:i');

        $this->actingAs($user)
            ->get(route('historico.index'))
            ->assertOk()
            ->assertSee($horarioEsperado);
    }

    public function test_text_tool_operations_are_recorded_without_storing_user_text(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('ferramentas.texto.comparador.post'), [
                'lista_a' => "Ana\nBruno\nCarla",
                'lista_b' => "Bruno\nDiego",
                'ignorar_caixa' => '1',
            ])
            ->assertOk()
            ->assertSee('Resultados da Comparação');

        $historico = collect(Cache::store('history')->get('tool-history:user:' . $user->id))->sole();
        $this->assertSame('ferramentas.texto.comparador', $historico['tool_key']);
        $this->assertSame('Comparação de listas', $historico['output_name']);
        $this->assertNull($historico['result_token']);
        $this->assertSame(['Lista A (3 itens)', 'Lista B (2 itens)'], $historico['input_files']);
        $this->assertStringNotContainsString('Ana', json_encode($historico));

        $this->get(route('historico.index'))
            ->assertOk()
            ->assertSee('Comparador de Listas')
            ->assertSee('Lista A (3 itens)');
    }
}
