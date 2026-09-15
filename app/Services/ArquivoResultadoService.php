<?php

namespace App\Services;

use Illuminate\Support\Str;
use RuntimeException;

class ArquivoResultadoService
{
    public function criar(string $caminho, string $nomeArquivo, string $mimeType, int $userId): string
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
            'criado_em' => now()->toIso8601String(),
        ], JSON_THROW_ON_ERROR));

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
}
