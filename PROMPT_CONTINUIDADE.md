# Prompt para continuar o trabalho no Toolbox

Copie o texto abaixo ao retomar o trabalho com outro assistente:

```text
Continue o trabalho existente no workspace C:\laragon\www\Toolbox. Não recomece do zero, não reverta alterações anteriores e preserve mudanças locais do usuário.

## Contexto do projeto

Toolbox é uma aplicação Laravel para ferramentas de produtividade, com autenticação e interface Blade/AdminLTE. O catálogo das ferramentas funcionais fica em config/toolbox.php. As rotas são separadas em arquivos por categoria dentro de routes/.

## Trabalho já feito

- Histórico de operações e favoritos por usuário, acessíveis pela seção SISTEMA da sidebar.
- Histórico com retenção em cache por 30 dias; operações podem ou não gerar arquivo baixável.
- Exclusão individual e total de itens de histórico, com proteção de propriedade dos resultados.
- Favoritos usam nomes completos de rotas como chaves; a Home recebe os favoritos e os cards funcionais podem alternar a estrela.
- Componentes reutilizáveis de interface e upload foram criados/ajustados, mantendo as prévias existentes. Não refaça o seletor de arquivos nem altere as prévias sem solicitação explícita.
- A tela de compressão de imagens não deve conter botões próprios de favoritos nem link de histórico; esses recursos ficam na Home e na sidebar.
- A tela de compactação ZIP e as telas de compressão foram padronizadas com as demais views.
- As notificações do sistema devem usar SweetAlert2; houve relato anterior de notificações que não apareciam em erros de compressão de imagens e ao favoritar, portanto esse comportamento merece validação visual e funcional.
- O favicon foi ajustado para usar o logotoolbox.png.
- A compressão de PDF foi implementada em Python com PyMuPDF, com perfis de qualidade, timeout configurável e tratamento de falhas. Não depende de Ghostscript.
- A tela de comprimir PDF foi completada e usa componentes de upload/controles reutilizáveis.
- A tela de PDF para imagens, de juntar PDFs e as demais prévias de anexos devem manter seus comportamentos existentes.
- O retorno da tela de resultado agora usa a ferramenta que produziu o arquivo, com compatibilidade para resultados antigos e normalização da rota antiga de compressão PDF.
- O código e a rota da compressão PDF usam a rota canônica ferramentas.pdf.comprimirpdf.
- Dados de demonstração DEMO_Paginacao_* foram removidos anteriormente; não os recrie. Registros pessoais existentes foram preservados.
- README.md foi atualizado e este arquivo resume o contexto de continuidade.

## Próximas verificações

1. Inspecione o estado atual do Git e leia os arquivos relevantes antes de editar.
2. Execute php artisan test --filter=ToolHistoryAndFavoritesTest --compact. Corrija eventuais regressões sem reintroduzir dados de demonstração.
3. Valide o fluxo de “Usar ferramenta novamente” para resultados criados por cada ferramenta de arquivo e para resultados antigos sem tool_key.
4. Confira que SweetAlert2 apresenta notificações de sucesso e erro tanto em formulários de ferramentas quanto ao favoritar/desfavoritar. Não substitua alertas nativos por texto fixo sem conferir o layout compartilhado.
5. Confira que cards sem implementação real/placeholders não são anunciados como ferramentas funcionais nem recebem ações falsas de favoritos.
6. Se editar a compressão PDF, confira a resolução do Python, dependência PyMuPDF, timeout, validação/limpeza de saída parcial e segurança de arquivos por usuário.
7. Rode lint PHP apenas nos arquivos alterados, se houver alterações PHP. Não faça push para o GitHub; só faça isso se o usuário pedir explicitamente.

## Restrições importantes

- Não altere o visual ou a lógica de prévia dos arquivos anexados sem autorização explícita.
- Não remova ou restaure arquivos em massa com base apenas no contexto antigo; verifique o Git e o conteúdo atual.
- Não crie dados de demonstração.
- Preserve o idioma português e os padrões existentes no projeto.
- Ao terminar, informe claramente o que mudou e quais verificações foram executadas.
```
