# Toolbox

Plataforma web de produtividade digital construída com Laravel. O Toolbox reúne ferramentas para arquivos, imagens, PDFs e texto, com acesso autenticado, histórico de operações e favoritos por usuário.

## Funcionalidades

- **Imagens:** redimensionar, comprimir individualmente ou em lote e converter PDF para imagens.
- **PDF:** juntar PDFs, criar PDF a partir de imagens, converter PDF para imagens e comprimir PDF.
- **Texto e listas:** comparar listas, limpar texto, detectar duplicatas, separar listas e formatar texto.
- **Utilitários:** compactar arquivos em ZIP. Há também páginas de QR Code e hash.
- **Sistema:** histórico de operações e favoritos, além de perfil e autenticação.

As ferramentas disponíveis e seus nomes de rota são centralizados em `config/toolbox.php`. O histórico é associado ao usuário; seus registros em cache têm retenção de 30 dias. Resultados com arquivo são acessados por links protegidos pelo usuário proprietário.

## Requisitos

- PHP 8.3 ou superior e Composer.
- Node.js e npm para compilar os recursos do front-end.
- Python para compressão de PDF, com PyMuPDF 1.26 ou superior.
- Um banco de dados suportado pelo Laravel. O arquivo `.env.example` usa SQLite como configuração inicial.

## Instalação local

Na raiz do projeto, execute:

```bash
composer run setup
```

Esse script instala dependências PHP e JavaScript, cria `.env` quando necessário, gera a chave da aplicação, executa as migrations e compila os recursos do front-end.

Instale o requisito Python usado pela compressão de PDF:

```bash
python -m pip install -r requirements.txt
```

Se o Python estiver em outro caminho, defina `PYTHON_BINARY` no `.env`. A variável `PDF_COMPRESSION_TIMEOUT` define o tempo limite em segundos (padrão: `120`).

Para iniciar o ambiente de desenvolvimento:

```bash
composer run dev
```

O comando inicia o servidor Laravel, o Vite, o processamento da fila e a visualização dos logs. Acesse a URL indicada pelo Laravel, geralmente `http://localhost:8000`.

## Banco de dados e arquivos

Configure a conexão em `.env`. Para usar SQLite, confirme que `DB_CONNECTION=sqlite` e que o arquivo `database/database.sqlite` existe; então execute:

```bash
php artisan migrate
```

Os arquivos temporários e resultados são gerenciados pelo armazenamento configurado no Laravel. Evite publicar arquivos de usuários ou o conteúdo local de `.env`.

## Testes

Execute a suíte completa com:

```bash
php artisan test
```

Para executar os testes do histórico e dos favoritos:

```bash
php artisan test --filter=ToolHistoryAndFavoritesTest --compact
```

## Estrutura útil

- `app/Http/Controllers/` — controladores das ferramentas e das áreas do sistema.
- `app/Services/` — processamento de resultados e compressão de PDF.
- `config/toolbox.php` — catálogo de ferramentas usadas pela Home e pelos favoritos.
- `routes/` — rotas agrupadas por categoria de ferramenta.
- `resources/views/` — telas Blade e componentes reutilizáveis.
- `scripts/comprimir_pdf.py` — implementação Python da compressão de PDF com PyMuPDF.
- `tests/Feature/ToolHistoryAndFavoritesTest.php` — testes do histórico e dos favoritos.

## Observações

Algumas opções exibidas em páginas administrativas ou utilitários podem ser informativas ou ainda não estar implementadas. O catálogo de ferramentas funcionais é a referência para os cards favoritados da Home.
