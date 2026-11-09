import os
import sys

import pymupdf


PERFIS = {
    "alta": {"dpi_threshold": 600, "dpi_target": 450, "quality": 90},
    "media": {"dpi_threshold": 300, "dpi_target": 200, "quality": 75},
    "baixa": {"dpi_threshold": 180, "dpi_target": 120, "quality": 55},
}


class ErroCompressao(Exception):
    pass


def comprimir_pdf(entrada, saida, qualidade):
    perfil = PERFIS.get(qualidade)
    if perfil is None:
        raise ErroCompressao("Nível de compressão inválido.")

    with pymupdf.open(entrada) as documento:
        if not documento.is_pdf:
            raise ErroCompressao("O arquivo enviado não é um PDF válido.")
        if documento.needs_pass:
            raise ErroCompressao("O PDF está protegido por senha.")

        documento.rewrite_images(**perfil)
        documento.save(
            saida,
            garbage=4,
            deflate=True,
            deflate_images=True,
            deflate_fonts=True,
            use_objstms=True,
        )

    if not os.path.isfile(saida) or os.path.getsize(saida) == 0:
        raise ErroCompressao("O arquivo comprimido não foi gerado.")


if __name__ == "__main__":
    if len(sys.argv) != 4:
        print("Uso: comprimir_pdf.py <entrada.pdf> <saida.pdf> <alta|media|baixa>", file=sys.stderr)
        sys.exit(2)

    try:
        comprimir_pdf(sys.argv[1], sys.argv[2], sys.argv[3])
        print("SUCESSO")
    except ErroCompressao as erro:
        print(f"ERRO: {erro}", file=sys.stderr)
        sys.exit(1)
    except Exception:
        print("ERRO: O PyMuPDF não conseguiu processar este PDF.", file=sys.stderr)
        sys.exit(1)
