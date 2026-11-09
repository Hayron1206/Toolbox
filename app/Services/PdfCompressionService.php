<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Exception\ProcessStartFailedException;
use Symfony\Component\Process\Exception\ProcessTimedOutException;
use Symfony\Component\Process\Process;

class PdfCompressionService
{
    public function comprimir(UploadedFile $pdf, string $qualidade): string
    {
        $arquivoEntrada = $pdf->getRealPath();
        if ($arquivoEntrada === false || ! is_file($arquivoEntrada)) {
            throw new RuntimeException('Não foi possível acessar o PDF enviado.');
        }

        $arquivoSaida = storage_path('app/temp_' . Str::random(24) . '.pdf');
        $script = base_path('scripts/comprimir_pdf.py');
        $python = $this->resolverPython();
        $process = new Process([$python, $script, $arquivoEntrada, $arquivoSaida, $qualidade]);
        $process->setTimeout((int) config('pdf.compression_timeout', 120));

        try {
            $process->run();
        } catch (ProcessStartFailedException $exception) {
            throw new RuntimeException('O Python não foi encontrado. Configure PYTHON_BINARY no arquivo .env.', previous: $exception);
        } catch (ProcessTimedOutException $exception) {
            $this->apagarSaidaParcial($arquivoSaida);
            throw new RuntimeException('A compressão excedeu o tempo limite. Tente um arquivo menor.', previous: $exception);
        }

        if (! $process->isSuccessful() || ! $this->ehPdfValido($arquivoSaida)) {
            $this->apagarSaidaParcial($arquivoSaida);
            $linhasErro = preg_split('/\R/', trim($process->getErrorOutput())) ?: [];
            $linhaErro = collect($linhasErro)
                ->map(fn (string $linha) => trim($linha))
                ->first(fn (string $linha) => str_starts_with($linha, 'ERRO:'));
            $detalhe = $linhaErro === null ? '' : trim(substr($linhaErro, 5));

            throw new RuntimeException($detalhe !== ''
                ? $detalhe
                : 'Não foi possível comprimir este PDF. Verifique se o PyMuPDF está instalado e se o arquivo não está protegido ou danificado.');
        }

        return $arquivoSaida;
    }

    private function resolverPython(): string
    {
        $configurado = config('pdf.python_binary');
        if (is_string($configurado) && $configurado !== '') {
            return $configurado;
        }

        $pythonVirtual = PHP_OS_FAMILY === 'Windows'
            ? base_path('.venv/Scripts/python.exe')
            : base_path('.venv/bin/python');

        return is_file($pythonVirtual) ? $pythonVirtual : 'python';
    }

    private function ehPdfValido(string $caminho): bool
    {
        if (! is_file($caminho) || filesize($caminho) === 0) {
            return false;
        }

        $arquivo = fopen($caminho, 'rb');
        if ($arquivo === false) {
            return false;
        }

        $assinatura = fread($arquivo, 5);
        fclose($arquivo);

        return $assinatura === '%PDF-';
    }

    private function apagarSaidaParcial(string $caminho): void
    {
        if (is_file($caminho)) {
            unlink($caminho);
        }
    }
}
