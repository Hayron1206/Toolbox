import sys
from pathlib import Path
import fitz  # PyMuPDF


def juntar_pdfs(arquivos, caminho_saida):
    if not arquivos:
        raise ValueError("Nenhum arquivo PDF foi informado.")

    destino = Path(caminho_saida)
    destino.parent.mkdir(parents=True, exist_ok=True)

    pdf_saida = fitz.open()

    try:
        for caminho in arquivos:
            pdf_atual = fitz.open(caminho)

            if pdf_atual.is_encrypted:
                pdf_atual.authenticate("")

            for pagina in range(pdf_atual.page_count):
                pdf_saida.insert_pdf(pdf_atual, from_page=pagina, to_page=pagina)

            pdf_atual.close()

        pdf_saida.save(destino)
        print(f"SUCESSO: {len(arquivos)} PDF(s) unidos em '{destino}'")
    finally:
        pdf_saida.close()


if __name__ == "__main__":
    if len(sys.argv) < 3:
        print("Uso: python juntar_pdfs.py <arquivo_saida.pdf> <arquivo1.pdf> [arquivo2.pdf ...]")
        sys.exit(1)

    caminho_saida = sys.argv[1]
    arquivos_entrada = sys.argv[2:]

    try:
        juntar_pdfs(arquivos_entrada, caminho_saida)
    except Exception as erro:
        print(f"ERRO: {erro}")
        sys.exit(1)
