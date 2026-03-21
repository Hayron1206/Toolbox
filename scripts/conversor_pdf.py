import sys
import os
import fitz  # PyMuPDF que você já tem instalado!

def converter_pdf(caminho_pdf, pasta_saida, formato):
    try:
        # Abre o PDF
        doc = fitz.open(caminho_pdf)
        
        # Percorre cada página e transforma em imagem
        for i in range(len(doc)):
            pagina = doc.load_page(i)
            # Aumentamos a resolução (dpi=150) para a imagem não ficar desfocada
            pix = pagina.get_pixmap(dpi=150)
            
            # Define o nome (ex: pagina_1.jpg)
            nome_arquivo = f"pagina_{i+1}.{formato}"
            caminho_imagem = os.path.join(pasta_saida, nome_arquivo)
            
            # Guarda a imagem
            pix.save(caminho_imagem)
            
        print("SUCESSO")
    except Exception as e:
        print(f"ERRO: {str(e)}")
        sys.exit(1)

if __name__ == "__main__":
    # O Laravel vai enviar 3 argumentos: [1] PDF, [2] Pasta Destino, [3] Formato
    if len(sys.argv) == 4:
        converter_pdf(sys.argv[1], sys.argv[2], sys.argv[3])
    else:
        print("ERRO: Argumentos insuficientes")
        sys.exit(1)