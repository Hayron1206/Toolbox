from pathlib import Path
p=Path(r'C:\laragon\www\Toolbox\docwork\build_doc.py')
s=p.read_text(encoding='utf-8-sig')
old="""heading('11. CAPTURAS DE TELA DO SISTEMA')
p('Insira nesta seção capturas atuais da interface. Os espaços abaixo são reservados para colagem das imagens; substitua as indicações entre colchetes por uma legenda e a captura correspondente.')
for title in ['Tela de login e cadastro','Página inicial e catálogo de ferramentas','Tela de processamento de uma ferramenta','Tela de resultado e download','Histórico de operações','Favoritos e perfil']:
    doc.add_page_break()
    heading(title,2)
    p('[INSERIR PRINT AQUI]',align=WD_ALIGN_PARAGRAPH.CENTER)
    t=doc.add_table(rows=1,cols=1); t.alignment=WD_TABLE_ALIGNMENT.CENTER; t.style='Table Grid'; t.autofit=False
    c=t.cell(0,0); c.width=Cm(15); c.height=Cm(12); c.vertical_alignment=WD_CELL_VERTICAL_ALIGNMENT.CENTER
    shade(c,'F7F9FC'); set_cell_text(c,'Espaço reservado para captura de tela',False,(120,120,120),11)
    p('Legenda: ______________________________________________________________')
"""
new="""heading('11. CAPTURAS DE TELA DO SISTEMA')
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
"""
if old not in s: raise SystemExit('bloco de capturas não encontrado')
s=s.replace(old,new)
# Extend explanations at section starts, retaining existing factual content.
repls={
"heading('1. CONTEXTO DO SISTEMA')":"heading('1. CONTEXTO DO SISTEMA')\np('Esta seção situa o propósito do Toolbox e explica o critério usado no relatório: a descrição acompanha a implementação presente no repositório, enquanto o documento anterior orienta apenas a organização acadêmica. Isso evita confundir metas planejadas com comportamentos já disponíveis.')",
"heading('2. OBJETIVO E PÚBLICO-ALVO')":"heading('2. OBJETIVO E PÚBLICO-ALVO')\np('O objetivo prático é reduzir etapas repetitivas ao reunir operações simples em um só ambiente. A pessoa usuária escolhe uma ferramenta, preenche campos ou envia arquivos e consulta o resultado apresentado pela aplicação.')",
"heading('3. VISÃO GERAL DO PRODUTO')":"heading('3. VISÃO GERAL DO PRODUTO')\np('A organização por categoria ajuda a localizar rapidamente uma operação. A tabela diferencia o catálogo implementado de rotas que existem apenas para exibir uma indicação provisória; essa distinção é importante para avaliar corretamente a abrangência atual do produto.')",
"heading('4. ARQUITETURA E TECNOLOGIAS')":"heading('4. ARQUITETURA E TECNOLOGIAS')\np('O fluxo típico começa no navegador, segue para uma rota Laravel e chega ao controlador correspondente. Após validação, o processamento é realizado pelo controlador ou por um serviço especializado. A resposta pode ser uma página com os dados transformados ou um link para um arquivo salvo.')",
"heading('5. BANCO DE DADOS E PERSISTÊNCIA')":"heading('5. BANCO DE DADOS E PERSISTÊNCIA')\np('Esta seção separa três tipos de persistência para que a configuração do banco não seja confundida com os arquivos produzidos: registros relacionais, histórico temporário e artefatos de saída. A conexão MySQL foi lida do .env ativo; nenhum segredo de conexão é exposto.')",
"heading('6. ACESSO, NAVEGAÇÃO E CONTA')":"heading('6. ACESSO, NAVEGAÇÃO E CONTA')\np('As áreas de conta e produtividade estão protegidas pelo grupo de rotas autenticadas. Depois do login, a navegação permite retornar à página inicial e consultar ferramentas, histórico, favoritos e perfil. As ações de alteração usam métodos PATCH, POST ou DELETE conforme a rota.')",
"heading('7. FERRAMENTAS E FUNCIONAMENTO')":"heading('7. FERRAMENTAS E FUNCIONAMENTO')\np('As descrições desta seção resumem a entrada esperada e a saída geral observada nos controladores. Cada ferramenta possui uma rota de exibição e, nas operações processadas, uma rota POST. O nome completo inclui o prefixo /ferramentas aplicado pelo agrupamento de rotas.')",
"heading('8. RESULTADOS DE ARQUIVOS E SEGURANÇA')":"heading('8. RESULTADOS DE ARQUIVOS E SEGURANÇA')\np('O resultado não é disponibilizado como um caminho público previsível. O token funciona como identificador opaco, e a autorização é refeita no servidor ao abrir prévia ou download. Essa regra vincula o arquivo à conta que realizou a operação.')",
"heading('9. CONFIGURAÇÃO E EXECUÇÃO')":"heading('9. CONFIGURAÇÃO E EXECUÇÃO')\np('Esta seção descreve os requisitos que influenciam a execução local. O .env guarda configurações específicas da instalação, enquanto .env.example fornece valores de exemplo para novos ambientes. Antes de executar migrations, a conexão e o banco devem corresponder ao ambiente desejado.')",
"heading('10. TESTES, LIMITES E ITENS PENDENTES')":"heading('10. TESTES, LIMITES E ITENS PENDENTES')\np('A configuração de testes cria um contexto separado da aplicação em uso: SQLite em memória evita depender do banco local. As páginas provisórias e dependências externas são registradas para que leitores saibam o que precisa ser considerado ao avaliar ou demonstrar o sistema.')"
}
for a,b in repls.items():
    if a not in s: raise SystemExit('marcador ausente: '+a)
    s=s.replace(a,b,1)
p.write_text(s,encoding='utf-8')
