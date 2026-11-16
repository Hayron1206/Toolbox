# Recomendações de Ambiente e Execução de Testes — Toolbox

Este documento consolida as recomendações técnicas, requisitos de ambiente e instruções para execução de testes automatizados referentes às ferramentas desenvolvidas e aprimoradas no Toolbox.

---

## 1. Requisitos do Ambiente de Execução

### 1.1 Configuração do PHP (Laragon)
Para que todas as ferramentas operem corretamente sem erros em tempo de execução, certifique-se de que as seguintes extensões estão habilitadas no arquivo `php.ini`:

1. **`ext-gd`**:
   * **Finalidade:** Geração de imagens PNG no gerador de QR Code (`imagecreatetruecolor`, `imagepng`, etc.) e manipulação/conversão/redimensionamento de imagens através do *Intervention Image*.
   * **Configuração:** No `php.ini`, descomente ou adicione a linha:
     ```ini
     extension=gd
     ```

2. **`ext-zip`**:
   * **Finalidade:** Essencial para o empacotamento de múltiplos arquivos gerados em lote (download em lote no Conversor de Imagens, Compressão de Imagens e Utilitário de Compactar ZIP).
   * **Configuração:** No `php.ini`, certifique-se de que a extensão está ativa:
     ```ini
     extension=zip
     ```

> **Dica:** No Laragon, você também pode ativar essas extensões clicando com o botão direito no ícone do Laragon > **PHP** > **Quick Settings** / **Extensions** e marcando `gd` e `zip`. Após alterar, reinicie os serviços do servidor web (Apache/Nginx).

---

### 1.2 Ambiente Python (Compressão de PDF)
A funcionalidade de compressão de PDF utiliza um script externo baseado em **PyMuPDF**, garantindo alta taxa de compressão sem depender de binários pesados como o Ghostscript.

1. **Dependências Python:**
   * Certifique-se de que o Python 3.10+ está instalado e acessível no sistema.
   * Instale as dependências listadas no `requirements.txt`:
     ```bash
     pip install -r requirements.txt
     ```
     *(ou diretamente `pip install pymupdf`)*

2. **Configuração no `.env`:**
   * Caso o Python esteja em um ambiente virtual ou em um caminho específico (diferente do `python` global), configure a variável no `.env`:
     ```env
     PYTHON_BINARY=C:\laragon\www\Toolbox\.venv\Scripts\python.exe
     PDF_COMPRESSION_TIMEOUT=120
     ```

---

## 2. Execução da Suíte de Testes Automatizados

Para garantir que futuras alterações não introduzam regressões funcionais nas ferramentas de produtividade, execute a suíte de testes do PHPUnit:

### 2.1 Testes das Ferramentas de Produtividade
Executa os testes das ferramentas de Texto, Imagens, PDF, QR Code e Compactação ZIP:
```powershell
php artisan test --filter=ProductivityToolsTest --compact
```

### 2.2 Testes de Histórico e Favoritos
Valida a persistência em cache (30 dias), exclusões pontuais/totais e controle de favoritos por usuário:
```powershell
php artisan test --filter=ToolHistoryAndFavoritesTest --compact
```

### 2.3 Execução Completa da Suíte
Para rodar todos os testes automatizados do projeto:
```powershell
php artisan test --compact
```

---

## 3. Boas Práticas e Diretrizes de Manutenção

* **Componentes de Interface e Upload:** Preserve a estrutura e lógica de pré-visualização dos componentes Blade (`pdf-upload`, `image-queue`, `file-upload`). Evite alterar os seletores sem alinhamento prévio.
* **Notificações:** O sistema adota o padrão visual com **SweetAlert2** para mensagens de sucesso e erro. Mantenha os disparos de flash session (`with('success', ...)` e `with('error', ...)`) alinhados aos listeners das views.
* **Limpeza de Temporários:** Ao manipular arquivos temporários no backend (em `storage/app/temp_*`), certifique-se de que blocos `try/finally` ou tratamento de exceções excluam arquivos parciais para evitar acúmulo desnecessário em disco.
* **Dados de Demonstração:** Não recrie mocks ou registros fictícios no banco de dados (`DEMO_Paginacao_*`).
