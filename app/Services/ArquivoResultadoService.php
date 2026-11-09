<?php

namespace App\Services;

use App\Models\ToolHistory;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use RuntimeException;

class ArquivoResultadoService
{
    private const HISTORY_TTL_DAYS = 30;

    public function criar(
        string $caminho,
        string $nomeArquivo,
        string $mimeType,
        int $userId,
        ?string $toolKey = null,
        array $historyData = []
    ): string
    {
        if (!is_file($caminho)) {
            throw new RuntimeException('O arquivo temporário não foi encontrado.');
        }

        $diretorio = storage_path('app/file-results');
        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0755, true);
        }

        $token = Str::random(64);
        $extensao = pathinfo($nomeArquivo, PATHINFO_EXTENSION) ?: 'bin';
        $caminhoFinal = $diretorio . DIRECTORY_SEPARATOR . $token . '.' . strtolower($extensao);
        rename($caminho, $caminhoFinal);

        file_put_contents($diretorio . DIRECTORY_SEPARATOR . $token . '.json', json_encode([
            'user_id' => $userId,
            'nome_arquivo' => $nomeArquivo,
            'mime_type' => $mimeType,
            'caminho' => $caminhoFinal,
            'tool_key' => $toolKey,
            'criado_em' => now()->toIso8601String(),
        ], JSON_THROW_ON_ERROR));

        if ($toolKey !== null) {
            $this->registrarHistorico($userId, [
                'tool_key' => $toolKey,
                'input_files' => $historyData['input_files'] ?? [],
                'options' => $historyData['options'] ?? [],
                'output_name' => $nomeArquivo,
                'output_mime_type' => $mimeType,
                'output_size' => filesize($caminhoFinal),
                'result_token' => $token,
                'status' => 'completed',
            ]);
        }

        return $token;
    }

    public function obter(string $token, int $userId): array
    {
        if (!preg_match('/^[A-Za-z0-9]+$/', $token)) {
            abort(404);
        }

        $metadados = storage_path('app/file-results/' . $token . '.json');
        if (!is_file($metadados)) {
            abort(404);
        }

        $resultado = json_decode(file_get_contents($metadados), true, 512, JSON_THROW_ON_ERROR);
        if ((int) ($resultado['user_id'] ?? 0) !== $userId || !is_file($resultado['caminho'] ?? '')) {
            abort(404);
        }

        return $resultado;
    }

    public function historico(int $userId): array
    {
        $cache = Cache::store('history');
        $entries = $cache->get($this->historyKey($userId), []);

        // Move any existing records from the first database-backed version to cache.
        $legacyEntries = ToolHistory::query()->where('user_id', $userId)->get();
        foreach ($legacyEntries as $legacy) {
            $createdAt = $legacy->created_at ?? now();
            $expiresAt = $createdAt->copy()->addDays(self::HISTORY_TTL_DAYS);
            $entry = [
                'tool_key' => $this->normalizarToolKey($legacy->tool_key),
                'input_files' => $legacy->input_files ?? [],
                'options' => $legacy->options ?? [],
                'output_name' => $legacy->output_name,
                'output_mime_type' => $legacy->output_mime_type,
                'output_size' => $legacy->output_size,
                'result_token' => $legacy->result_token,
                'status' => $legacy->status,
                'created_at' => $createdAt->toIso8601String(),
                'expires_at' => $expiresAt->toIso8601String(),
            ];

            if ($expiresAt->isFuture()) {
                $entries[] = $entry;
            } else {
                $this->removerArquivoResultado($userId, $entry);
            }
        }

        $activeEntries = [];
        foreach ($entries as $entry) {
            if (isset($entry['expires_at']) && now()->lt($entry['expires_at'])) {
                $entry['tool_key'] = $this->normalizarToolKey($entry['tool_key'] ?? '');
                $entry['id'] ??= $entry['result_token'] ?: (string) Str::uuid();
                $activeEntries[] = $entry;
            } else {
                $this->removerArquivoResultado($userId, $entry);
            }
        }

        if ($legacyEntries->isNotEmpty() || count($activeEntries) !== count($entries)) {
            $this->salvarHistoricoCache($userId, $activeEntries);
            if ($legacyEntries->isNotEmpty()) {
                ToolHistory::query()->where('user_id', $userId)->delete();
            }
        }

        usort($activeEntries, fn (array $a, array $b) => strcmp($b['created_at'], $a['created_at']));

        return $activeEntries;
    }

    public function registrarHistorico(int $userId, array $entry): void
    {
        $entries = $this->historico($userId);
        $now = now();
        $entry['created_at'] = $now->toIso8601String();
        $entry['expires_at'] = $now->copy()->addDays(self::HISTORY_TTL_DAYS)->toIso8601String();
        $entry['result_token'] = $entry['result_token'] ?? null;
        $entry['id'] = (string) ($entry['result_token'] ?: Str::uuid());

        $entries[] = $entry;
        $this->salvarHistoricoCache($userId, $entries);
    }

    public function apagarHistorico(int $userId, string $token): bool
    {
        $entries = $this->historico($userId);
        $entry = collect($entries)->first(fn (array $item) => ($item['id'] ?? null) === $token || ($item['result_token'] ?? null) === $token);
        if ($entry === null) {
            return false;
        }

        if (!empty($entry['result_token'])) {
            $this->removerArquivoResultado($userId, $entry);
        }
        $entries = array_values(array_filter($entries, fn (array $item) => ($item['id'] ?? null) !== $token && ($item['result_token'] ?? null) !== $token));
        $this->salvarHistoricoCache($userId, $entries);

        return true;
    }

    public function limparHistorico(int $userId): void
    {
        foreach ($this->historico($userId) as $entry) {
            if (!empty($entry['result_token'])) {
                $this->removerArquivoResultado($userId, $entry);
            }
        }

        Cache::store('history')->forget($this->historyKey($userId));
    }

    private function salvarHistoricoCache(int $userId, array $entries): void
    {
        $cache = Cache::store('history');
        $key = $this->historyKey($userId);
        if ($entries === []) {
            $cache->forget($key);
            return;
        }

        $ultimaExpiracao = max(array_column($entries, 'expires_at'));
        $cache->put($key, array_values($entries), now()->parse($ultimaExpiracao));
    }

    private function historyKey(int $userId): string
    {
        return 'tool-history:user:' . $userId;
    }

    private function normalizarToolKey(string $toolKey): string
    {
        return match ($toolKey) {
            'imagem.comprimir' => 'ferramentas.imagem.comprimir',
            default => $toolKey,
        };
    }

    private function removerArquivoResultado(int $userId, array $entry): void
    {
        $token = (string) ($entry['result_token'] ?? '');
        if (!preg_match('/^[A-Za-z0-9]+$/', $token)) {
            return;
        }

        $metadados = storage_path('app/file-results/' . $token . '.json');
        if (is_file($metadados)) {
            $resultado = json_decode(file_get_contents($metadados), true);
            if ((int) ($resultado['user_id'] ?? 0) !== $userId) {
                abort(404);
            }
            $nomeArquivo = $resultado['nome_arquivo'] ?? $entry['output_name'] ?? '';
        } else {
            $nomeArquivo = $entry['output_name'] ?? '';
        }

        $extensao = pathinfo($nomeArquivo, PATHINFO_EXTENSION) ?: 'bin';
        $arquivo = storage_path('app/file-results/' . $token . '.' . strtolower($extensao));
        if (is_file($arquivo)) {
            unlink($arquivo);
        }
        if (is_file($metadados)) {
            unlink($metadados);
        }
    }
}
