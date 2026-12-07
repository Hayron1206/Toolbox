from docx import Document
from docx.shared import Cm, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_CELL_VERTICAL_ALIGNMENT
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.enum.section import WD_SECTION
from pathlib import Path

OUT = Path(r'C:\laragon\www\Toolbox\docwork\hayron_Toolbox_versão final.docx')
doc = Document()
sec = doc.sections[0]
sec.page_width, sec.page_height = Cm(21), Cm(29.7)
sec.top_margin, sec.bottom_margin, sec.left_margin, sec.right_margin = Cm(3), Cm(2), Cm(3), Cm(2)
sec.header_distance = sec.footer_distance = Cm(1.27)

# Visual language follows the supplied academic report: Arial, centered institutional cover,
# numbered sections, and concise module tables. The technical text is newly verified.
styles = doc.styles
for name in ['Normal','Title','Heading 1','Heading 2','Heading 3']:
    st=styles[name]
    st.font.name='Arial'
    st._element.rPr.rFonts.set(qn('w:eastAsia'),'Arial')
styles['Normal'].font.size=Pt(11)
styles['Normal'].paragraph_format.space_after=Pt(6)
styles['Normal'].paragraph_format.line_spacing=1.15
styles['Title'].font.size=Pt(16); styles['Title'].font.bold=True; styles['Title'].font.color.rgb=RGBColor(0,0,0)
styles['Heading 1'].font.size=Pt(12); styles['Heading 1'].font.bold=True; styles['Heading 1'].font.color.rgb=RGBColor(0,0,0)
styles['Heading 1'].paragraph_format.space_before=Pt(13); styles['Heading 1'].paragraph_format.space_after=Pt(6); styles['Heading 1'].paragraph_format.keep_with_next=True
styles['Heading 2'].font.size=Pt(11); styles['Heading 2'].font.bold=True; styles['Heading 2'].font.color.rgb=RGBColor(0,0,0)
styles['Heading 2'].paragraph_format.space_before=Pt(9); styles['Heading 2'].paragraph_format.keep_with_next=True
styles['Heading 3'].font.size=Pt(10); styles['Heading 3'].font.bold=True; styles['Heading 3'].font.color.rgb=RGBColor(0,0,0)

# Footer with page number field
footer=sec.footer.paragraphs[0]; footer.alignment=WD_ALIGN_PARAGRAPH.CENTER
r=footer.add_run('Toolbox | Documentação técnica | '); r.font.name='Arial'; r.font.size=Pt(8)
fld=OxmlElement('w:fldSimple'); fld.set(qn('w:instr'),'PAGE'); footer._p.append(fld)

def shade(cell, fill):
    tcPr=cell._tc.get_or_add_tcPr(); shd=OxmlElement('w:shd'); shd.set(qn('w:fill'),fill); tcPr.append(shd)
def set_cell_text(cell,text,bold=False,color=None,size=9):
    cell.text=''; p=cell.paragraphs[0]; p.paragraph_format.space_after=Pt(2)
    run=p.add_run(text); run.bold=bold; run.font.name='Arial'; run.font.size=Pt(size)
    if color: run.font.color.rgb=RGBColor(*color)
    cell.vertical_alignment=WD_CELL_VERTICAL_ALIGNMENT.CENTER

def table(headers, rows, widths=None):
    t=doc.add_table(rows=1, cols=len(headers)); t.alignment=WD_TABLE_ALIGNMENT.CENTER; t.style='Table Grid'; t.autofit=False
    for i,h in enumerate(headers):
        set_cell_text(t.rows[0].cells[i],h,True,(255,255,255),9); shade(t.rows[0].cells[i],'365F91')
    for row in rows:
        cells=t.add_row().cells
        for i,val in enumerate(row):
            set_cell_text(cells[i],str(val),False,None,8.5)
            if len(t.rows)%2==0: shade(cells[i],'F2F5F9')
    if widths:
        for row in t.rows:
            for i,w in enumerate(widths): row.cells[i].width=Cm(w)
    doc.add_paragraph()
    return t

def p(text='',boldlead=None,align=None):
    para=doc.add_paragraph()
    if align is not None: para.alignment=align
    if boldlead and text.startswith(boldlead):
        para.add_run(boldlead).bold=True; para.add_run(text[len(boldlead):])
    else: para.add_run(text)
    return para

def bullet(text):
    para=doc.add_paragraph(style='List Bullet'); para.paragraph_format.space_after=Pt(3); para.add_run(text); return para

def heading(text,level=1): doc.add_heading(text,level=level)

# Cover page
for _ in range(3): doc.add_paragraph()
for text in ['INSTITUTO FEDERAL DE EDUCAÇÃO, CIÊNCIA E TECNOLOGIA DO TOCANTINS','CAMPUS PORTO NACIONAL','CURSO SUPERIOR DE BACHARELADO EM SISTEMAS DE INFORMAÇÃO']:
    q=p(text,align=WD_ALIGN_PARAGRAPH.CENTER); q.runs[0].bold=True
for _ in range(3): doc.add_paragraph()
p('HAYRON RODRIGUES NEVES',align=WD_ALIGN_PARAGRAPH.CENTER)
for _ in range(2): doc.add_paragraph()
q=p('DOCUMENTAÇÃO DE SOFTWARE — TOOLBOX',align=WD_ALIGN_PARAGRAPH.CENTER); q.runs[0].bold=True; q.runs[0].font.size=Pt(16)
p('PLATAFORMA WEB DE PRODUTIVIDADE DIGITAL',align=WD_ALIGN_PARAGRAPH.CENTER)
p('RELATÓRIO TÉCNICO DO SISTEMA IMPLEMENTADO',align=WD_ALIGN_PARAGRAPH.CENTER)
for _ in range(5): doc.add_paragraph()
p('Porto Nacional',align=WD_ALIGN_PARAGRAPH.CENTER); p('2026',align=WD_ALIGN_PARAGRAPH.CENTER)
doc.add_page_break()

heading('SUMÁRIO',1)
for item in ['1. Contexto do sistema','2. Objetivo e público-alvo','3. Visão geral do produto','4. Arquitetura e tecnologias','5. Banco de dados e persistência','6. Acesso, navegação e conta','7. Ferramentas e funcionamento','8. Resultados de arquivos e segurança','9. Configuração e execução','10. Testes, limites e itens pendentes','11. Capturas de tela do sistema','12. Considerações finais']:
    p(item)
doc.add_page_break()

heading('1. CONTEXTO DO SISTEMA')
p('Esta seção situa o propósito do Toolbox e explica o critério usado no relatório: a descrição acompanha a implementação presente no repositório, enquanto o documento anterior orienta apenas a organização acadêmica. Isso evita confundir metas planejadas com comportamentos já disponíveis.')
p('O Toolbox é uma aplicação web construída com Laravel para reunir ferramentas de produtividade relacionadas a texto, imagens, PDFs e arquivos compactados. A pessoa usuária acessa as telas autenticada, envia os dados ou arquivos necessários e recebe o resultado processado pelo próprio sistema.')
p('Esta documentação descreve o comportamento encontrado no código do projeto. A documentação anterior foi usada como referência de organização acadêmica; afirmações sobre tecnologias, contagens e funcionalidades foram revistas para refletir o estado atual do repositório e do ambiente local.')

heading('2. OBJETIVO E PÚBLICO-ALVO')
p('O objetivo prático é reduzir etapas repetitivas ao reunir operações simples em um só ambiente. A pessoa usuária escolhe uma ferramenta, preenche campos ou envia arquivos e consulta o resultado apresentado pela aplicação.')
p('O sistema centraliza operações comuns em uma interface única. Seu público inclui estudantes e pessoas que realizam tarefas administrativas e precisam tratar listas, imagens, PDFs ou agrupar arquivos sem alternar entre várias ferramentas.')
p('A aplicação oferece cadastro e autenticação, página inicial com catálogo de ferramentas, perfil, favoritos e histórico de operações. As ferramentas aceitam entradas por formulário e, quando aplicável, arquivos enviados pelo navegador.')

heading('3. VISÃO GERAL DO PRODUTO')
p('A organização por categoria ajuda a localizar rapidamente uma operação. A tabela diferencia o catálogo implementado de rotas que existem apenas para exibir uma indicação provisória; essa distinção é importante para avaliar corretamente a abrangência atual do produto.')
table(['Área','O que oferece','Situação observada'],[
('Imagens','Redimensionar, comprimir, converter formatos e converter PDF em imagens.','Implementada no catálogo e nas rotas.'),
('PDF','Unir PDFs, gerar PDF a partir de imagens e comprimir PDF.','Implementada no catálogo e nas rotas.'),
('Texto e listas','Comparar listas, limpar texto, remover duplicatas, dividir grupos e formatar texto.','Implementada no catálogo e nas rotas.'),
('Utilitários','Gerar QR Code e compactar arquivos em ZIP.','Implementada no catálogo e nas rotas.'),
('Planilhas','Páginas de unir planilhas e divisor.','As rotas atuais retornam textos de página provisória.'),
('Outros utilitários','Hash, renomeador e organizador.','Hash é uma view simples; renomeador e organizador retornam texto provisório. Não aparecem no catálogo funcional.')],[3.2,7.8,5.0])
p('O catálogo em config/toolbox.php contém 14 ferramentas. A existência de uma rota ou de um card não significa, por si só, que a operação esteja implementada; por isso os itens provisórios são identificados separadamente.')

heading('4. ARQUITETURA E TECNOLOGIAS')
p('O fluxo típico começa no navegador, segue para uma rota Laravel e chega ao controlador correspondente. Após validação, o processamento é realizado pelo controlador ou por um serviço especializado. A resposta pode ser uma página com os dados transformados ou um link para um arquivo salvo.')
p('A aplicação usa Laravel 13 com PHP 8.3 ou superior. As rotas web ficam agrupadas em arquivos por categoria e apontam para controladores. Os controladores validam entradas, executam a regra de processamento ou chamam serviços e retornam uma view, uma mensagem de erro ou um redirecionamento para o resultado.')
table(['Camada','Responsabilidade verificada'],[
('Rotas','Definem métodos HTTP, URLs, nomes das rotas e agrupamento por autenticação e prefixo ferramentas.'),
('Controladores','Recebem requisições, validam campos e coordenam o processamento das ferramentas.'),
('Serviços','ArquivoResultadoService armazena e entrega arquivos de resultado e administra o histórico. PdfCompressionService executa a compressão de PDF via Python.'),
('Interface','Views Blade e layouts da aplicação renderizam formulários, navegação, perfil, histórico e resultados.'),
('Banco de dados','Laravel Eloquent e migrations estruturam usuários e favoritos; o ambiente local ativo configura MySQL.'),
('Recursos de interface','Vite compila os recursos front-end; Bootstrap e outras dependências declaradas apoiam a interface.')],[3.2,12.8])
p('As rotas de aplicação são agrupadas pelo middleware auth. As rotas de autenticação são registradas por Auth::routes(). O backend utiliza validação do Laravel e proteção padrão das rotas web.')

heading('5. BANCO DE DADOS E PERSISTÊNCIA')
p('Esta seção separa três tipos de persistência para que a configuração do banco não seja confundida com os arquivos produzidos: registros relacionais, histórico temporário e artefatos de saída. A conexão MySQL foi lida do .env ativo; nenhum segredo de conexão é exposto.')
p('No .env ativo deste ambiente, a conexão configurada é MySQL, no host 127.0.0.1 e porta 3306, com o banco toolbox. Credenciais não são reproduzidas nesta documentação. O arquivo .env.example é apenas uma configuração de exemplo e nele consta SQLite; ele não representa a conexão ativa deste ambiente.')
p('O arquivo phpunit.xml define SQLite em memória (DB_CONNECTION=sqlite e DB_DATABASE=:memory:) durante os testes. Essa configuração isolada não altera o banco MySQL do ambiente de desenvolvimento.')
table(['Dados','Onde ficam e como são usados'],[
('Usuários','Tabela users, criada pelas migrations do Laravel; inclui nome, e-mail único, hash de senha, token de lembrança e timestamps.'),
('Favoritos','Tabela user_favorites no banco relacional, com user_id, tool_key e timestamps. Há unicidade por usuário e ferramenta.'),
('Histórico atual','ArquivoResultadoService mantém a lista no store de cache history, configurado como cache em arquivos em storage/framework/cache/history. Cada entrada tem expiração de 30 dias.'),
('Resultados gerados','Arquivos e metadados são gravados em storage/app/file-results. As operações do histórico e a remoção manual limpam arquivos associados quando aplicável.'),
('Histórico legado','Existe migration/model ToolHistory para registros legados em banco. Ao consultar histórico, o serviço migra entradas existentes válidas para o cache e remove os registros legados.')],[3.1,12.9])
p('Portanto, o histórico operacional corrente não é uma tabela MySQL alimentada a cada operação: a listagem corrente está no cache de arquivos. O MySQL permanece usado para dados relacionais como contas e favoritos.')

heading('6. ACESSO, NAVEGAÇÃO E CONTA')
p('As áreas de conta e produtividade estão protegidas pelo grupo de rotas autenticadas. Depois do login, a navegação permite retornar à página inicial e consultar ferramentas, histórico, favoritos e perfil. As ações de alteração usam métodos PATCH, POST ou DELETE conforme a rota.')
bullet('Cadastro, login, logout e redefinição de senha seguem os controladores de autenticação do Laravel UI.')
bullet('A página inicial autenticada usa HomeController e carrega as chaves de favoritos do usuário para compor a tela home.')
bullet('O perfil é exibido e atualizado pelas rotas GET/PATCH /perfil.')
bullet('Favoritos são consultados em /favoritos; POST e DELETE em /favoritos/{toolKey} adicionam ou removem ferramentas do usuário. A chave precisa existir no catálogo config/toolbox.php.')
bullet('O histórico é exibido em /historico, com paginação de 15 itens. A pessoa usuária pode excluir um item ou limpar o histórico inteiro.')

heading('7. FERRAMENTAS E FUNCIONAMENTO')
p('As descrições desta seção resumem a entrada esperada e a saída geral observada nos controladores. Cada ferramenta possui uma rota de exibição e, nas operações processadas, uma rota POST. O nome completo inclui o prefixo /ferramentas aplicado pelo agrupamento de rotas.')
p('As ferramentas abaixo estão registradas no catálogo config/toolbox.php. As rotas GET mostram formulários ou telas e as rotas POST executam as operações nos casos que possuem processamento.')
table(['Categoria e ferramenta','Rota (GET/POST)','Funcionamento implementado'],[
('PDF: Juntar PDFs','/ferramentas/pdf/juntar','Recebe PDFs enviados, combina os documentos e cria um resultado para download.'),
('PDF: Imagens para PDF','/ferramentas/pdf/imagens-para-pdf','Recebe imagens e monta um documento PDF com opções de página/margem conforme formulário.'),
('PDF: Comprimir PDFs','/ferramentas/pdf/comprimir','Valida PDF de até 10 MB e nível alta, media ou baixa; chama o serviço Python/PyMuPDF.'),
('Imagens: Redimensionar','/ferramentas/imagem/redimensionar','Recebe imagem JPG/JPEG, PNG, GIF ou WEBP (até 5 MB) e dimensões de saída.'),
('Imagens: Comprimir','/ferramentas/imagem/comprimir','Comprime imagem individual; também há processamento em lote com ZIP para várias imagens.'),
('Imagens: Conversor','/ferramentas/imagem/conversor_img','Processa lote de imagens e permite conversão conforme formatos e opções aceitos pelo formulário/controlador.'),
('Imagens: PDF para imagens','/ferramentas/imagem/pdf-para-imagens','Renderiza páginas de PDF como imagens; múltiplas saídas podem ser empacotadas.'),
('Texto: Comparador de listas','/ferramentas/texto/comparador','Compara duas listas e prepara os grupos de resultado definidos pela implementação.'),
('Texto: Limpador','/ferramentas/texto/limpador','Processa o texto informado de acordo com a ação escolhida na tela.'),
('Texto: Duplicatas','/ferramentas/texto/duplicatas','Remove ocorrências repetidas de linhas conforme a regra do controlador.'),
('Texto: Dividir em grupos','/ferramentas/texto/separador','Divide uma lista em grupos segundo os parâmetros recebidos.'),
('Texto: Formatar texto','/ferramentas/texto/formatador','Aplica formatação de caixa e tratamento de espaços conforme a opção enviada.'),
('Utilitários: QR Code','/ferramentas/utilitarios/qrcode','Gera prévia SVG e permite salvar arquivo SVG ou PNG; PNG requer GD.'),
('Utilitários: Compactar ZIP','/ferramentas/utilitarios/compactar-zip','Recebe de 1 a 20 arquivos, até 20 MB cada, e cria arquivo ZIP; requer ZipArchive.')],[4.2,5.0,6.8])
p('As validações detalhadas estão distribuídas nos controladores e variam por ferramenta. Os limites de tamanho do PHP e do servidor também podem afetar uploads. Esta lista descreve o comportamento codificado, não afirma que todos os limites de produção foram configurados.')

heading('8. RESULTADOS DE ARQUIVOS E SEGURANÇA')
p('O resultado não é disponibilizado como um caminho público previsível. O token funciona como identificador opaco, e a autorização é refeita no servidor ao abrir prévia ou download. Essa regra vincula o arquivo à conta que realizou a operação.')
p('Quando uma ferramenta produz arquivo, ArquivoResultadoService cria um token aleatório, move o resultado para storage/app/file-results e grava metadados associados ao ID do usuário. A tela de resultado oferece visualização ou download de acordo com o tipo de conteúdo e as rotas correspondentes.')
p('A consulta do resultado confere o token e o ID do usuário autenticado antes de entregar o arquivo. Assim, outro usuário não deve conseguir acessar um resultado apenas por possuir o endereço. Os arquivos do histórico têm expiração de 30 dias na lista; a rotina de leitura descarta entradas vencidas e remove resultados associados.')
p('A exclusão de um item do histórico remove o registro e o arquivo associado quando há token. A limpeza integral repete essa remoção para os itens do usuário e apaga a chave de cache correspondente.')

heading('9. CONFIGURAÇÃO E EXECUÇÃO')
p('Esta seção descreve os requisitos que influenciam a execução local. O .env guarda configurações específicas da instalação, enquanto .env.example fornece valores de exemplo para novos ambientes. Antes de executar migrations, a conexão e o banco devem corresponder ao ambiente desejado.')
p('Os requisitos declarados incluem PHP 8.3+, Composer, Node.js e npm. A compressão de PDF também depende de Python e PyMuPDF (requirements.txt indica PyMuPDF 1.26.0 ou superior). O script scripts/comprimir_pdf.py é executado por PdfCompressionService; o caminho do interpretador pode ser configurado em PYTHON_BINARY e o timeout vem da configuração pdf.compression_timeout.')
p('O script composer setup instala dependências, cria .env a partir de .env.example quando ainda não existe, gera uma chave, executa migrations e compila o front-end. Neste projeto, como o ambiente ativo já possui .env próprio, deve-se preservar a configuração local e conferir os parâmetros antes de rodar migrations.')
p('Para iniciar o conjunto de processos de desenvolvimento definido no composer.json, usa-se composer run dev. Ele inicia servidor Laravel, fila, logs e Vite. A disponibilidade do banco MySQL e as extensões PHP necessárias para cada operação (por exemplo, GD para PNG e ZipArchive para ZIP) dependem da configuração do ambiente.')

heading('10. TESTES, LIMITES E ITENS PENDENTES')
p('A configuração de testes cria um contexto separado da aplicação em uso: SQLite em memória evita depender do banco local. As páginas provisórias e dependências externas são registradas para que leitores saibam o que precisa ser considerado ao avaliar ou demonstrar o sistema.')
p('A suíte PHPUnit é executada por php artisan test. O arquivo phpunit.xml isola os testes com SQLite em memória, cache array, fila síncrona e sessão array. A quantidade e o resultado atual dos testes não são afirmados aqui, pois dependem da execução da suíte no ambiente em cada revisão.')
p('As rotas de /ferramentas/planilhas/unir e /ferramentas/planilhas/divisor devolvem textos provisórios. As rotas de utilitários renomeador e organizador também devolvem texto provisório; a view hash está registrada sem processamento POST. Esses caminhos não constam no catálogo das 14 ferramentas funcionais.')
p('O código ainda depende de recursos do ambiente para uploads e arquivos temporários: capacidade de armazenamento, limites de execução e extensões PHP. A compressão PDF depende do Python/PyMuPDF; falha de execução e timeout são tratados pelo serviço com mensagens para o usuário.')

heading('11. CAPTURAS DE TELA DO SISTEMA')
p('Esta seção foi ampliada para receber imagens da interface depois da geração deste documento. Há uma página para cada ferramenta do catálogo funcional, com dois espaços: um para a tela/formulário de entrada e outro para a tela de resultado. Se uma operação apresentar etapas adicionais, use o espaço de observações para registrar a legenda ou acrescente uma imagem abaixo da página correspondente.')
p('Também foram reservadas páginas para telas transversais, como autenticação, página inicial, histórico, favoritos, perfil e itens ainda provisórios. As imagens não foram incluídas automaticamente; os quadros são áreas vazias para inserção posterior.')

def screenshot_box(label, height=5.3):
    q=p('[INSERIR PRINT — ' + label.upper() + ']',align=WD_ALIGN_PARAGRAPH.CENTER)
    q.paragraph_format.space_after=Pt(3)
    t=doc.add_table(rows=1,cols=1); t.alignment=WD_TABLE_ALIGNMENT.CENTER; t.style='Table Grid'; t.autofit=False
    c=t.cell(0,0); c.width=Cm(15); c.height=Cm(height); c.vertical_alignment=WD_CELL_VERTICAL_ALIGNMENT.CENTER
    shade(c,'F7F9FC'); set_cell_text(c,'Área reservada para colar a captura de tela',False,(120,120,120),10)
    q=p('Legenda: ______________________________________________________________')
    q.paragraph_format.space_after=Pt(5)

for title in ['Tela de login','Tela de cadastro','Página inicial e catálogo de ferramentas','Histórico de operações','Lista de favoritos','Perfil do usuário']:
    doc.add_page_break()
    heading(title,2)
    p('Área geral do sistema. Insira a captura correspondente e descreva brevemente o que a tela demonstra.')
    screenshot_box('tela principal', 10.0)

screens = [
('Juntar PDFs','/ferramentas/pdf/juntar'),
('Imagens para PDF','/ferramentas/pdf/imagens-para-pdf'),
('Comprimir PDFs','/ferramentas/pdf/comprimir'),
('Redimensionar imagens','/ferramentas/imagem/redimensionar'),
('Comprimir imagens','/ferramentas/imagem/comprimir'),
('Conversor de imagens','/ferramentas/imagem/conversor_img'),
('PDF para imagens','/ferramentas/imagem/pdf-para-imagens'),
('Comparador de listas','/ferramentas/texto/comparador'),
('Limpador de texto','/ferramentas/texto/limpador'),
('Remover duplicatas','/ferramentas/texto/duplicatas'),
('Dividir lista em grupos','/ferramentas/texto/separador'),
('Formatador de texto','/ferramentas/texto/formatador'),
('Gerador de QR Code','/ferramentas/utilitarios/qrcode'),
('Compactar em ZIP','/ferramentas/utilitarios/compactar-zip'),
]
for title, route in screens:
    doc.add_page_break()
    heading('Prints — ' + title,2)
    p('Rota da ferramenta: ' + route + '. Registre aqui a aparência real da tela e o resultado produzido após o envio dos dados. Para ferramentas que mostram o resultado na própria página, use a segunda área para essa mesma tela após o processamento.')
    screenshot_box('formulário / tela de entrada', 5.4)
    screenshot_box('resultado / retorno do processamento', 5.4)
    p('Observações sobre a captura: ______________________________________________________________')

for title, route in [('Página de planilhas — unir','/ferramentas/planilhas/unir'),('Página de planilhas — divisor','/ferramentas/planilhas/divisor'),('Hash','/ferramentas/utilitarios/hash'),('Renomeador','/ferramentas/utilitarios/renomeador'),('Organizador','/ferramentas/utilitarios/organizador')]:
    doc.add_page_break()
    heading('Prints — ' + title,2)
    p('Rota: ' + route + '. Esta página é incluída para documentar o estado apresentado pelo sistema, mesmo quando a rota ainda é provisória ou não executa processamento.')
    screenshot_box('tela atual', 9.0)
    p('Observações sobre o estado da tela: ______________________________________________________________')

heading('12. CONSIDERAÇÕES FINAIS')
p('O código atual do Toolbox integra autenticação, catálogo de ferramentas, operações sobre texto e arquivos, resultados protegidos por usuário, favoritos persistidos no banco relacional e histórico temporário em cache. O ambiente local ativo usa MySQL conforme o .env; SQLite está definido apenas como exemplo em .env.example e como banco em memória para testes.')
p('A documentação registra o comportamento efetivamente encontrado e separa as rotas funcionais das páginas provisórias. A seção de capturas permanece pronta para receber imagens reais do sistema antes da entrega acadêmica.')

# Document metadata
doc.core_properties.title='Documentação de Software — Toolbox'
doc.core_properties.subject='Relatório técnico baseado no código atual do sistema'
doc.core_properties.author='Hayron Rodrigues Neves'
doc.core_properties.keywords='Toolbox, Laravel, MySQL, documentação técnica'
doc.save(OUT)
print(OUT)
