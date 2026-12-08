<?php

return [
    'tools' => [
        'ferramentas.imagem.redimensionar' => [
            'name' => 'Redimensionar Imagens',
            'description' => 'Altere as dimensões de uma imagem.',
            'icon' => 'fas fa-expand-arrows-alt',
            'route' => 'ferramentas.imagem.redimensionar',
        ],
        'ferramentas.imagem.comprimir' => [
            'name' => 'Comprimir Imagens',
            'description' => 'Comprima uma ou várias imagens e ajuste a qualidade.',
            'icon' => 'fas fa-compress-arrows-alt',
            'route' => 'ferramentas.imagem.comprimir',
        ],
        'ferramentas.imagem.conversor_imagem' => [
            'name' => 'Conversor de Imagens',
            'description' => 'Converta imagens para os formatos JPG, PNG ou WEBP.',
            'icon' => 'fas fa-exchange-alt',
            'route' => 'ferramentas.imagem.conversor_imagem',
        ],
        'ferramentas.imagem.pdf_para_imagens' => [
            'name' => 'PDF para Imagens',
            'description' => 'Extraia as páginas de um ou vários PDFs como imagens.',
            'icon' => 'fas fa-file-export',
            'route' => 'ferramentas.imagem.pdf_para_imagens',
        ],
        'ferramentas.pdf.juntar' => [
            'name' => 'Juntar PDFs',
            'description' => 'Una vários arquivos PDF em um único documento.',
            'icon' => 'fas fa-layer-group',
            'route' => 'ferramentas.pdf.juntar',
        ],
        'ferramentas.pdf.imagens_para_pdf' => [
            'name' => 'Imagens para PDF',
            'description' => 'Crie um PDF a partir de várias imagens.',
            'icon' => 'fas fa-file-image',
            'route' => 'ferramentas.pdf.imagens_para_pdf',
        ],
        'ferramentas.pdf.comprimirpdf' => [
            'name' => 'Comprimir PDFs',
            'description' => 'Reduza o tamanho em MB dos arquivos PDF sem perder qualidade.',
            'icon' => 'fas fa-compress',
            'route' => 'ferramentas.pdf.comprimirpdf',
        ],
        'ferramentas.texto.comparador' => [
            'name' => 'Comparador de Listas',
            'description' => 'Encontre interseções e diferenças entre duas listas.',
            'icon' => 'fas fa-not-equal',
            'route' => 'ferramentas.texto.comparador',
        ],
        'ferramentas.texto.limpador' => [
            'name' => 'Limpar Caracteres e Extrair Números',
            'description' => 'Remova caracteres especiais ou mantenha apenas os números do texto.',
            'icon' => 'fas fa-broom',
            'route' => 'ferramentas.texto.limpador',
        ],
        'ferramentas.texto.duplicatas' => [
            'name' => 'Remover Linhas Duplicadas',
            'description' => 'Remova linhas repetidas de uma lista e mantenha uma ocorrência de cada item.',
            'icon' => 'fas fa-copy',
            'route' => 'ferramentas.texto.duplicatas',
        ],
        'ferramentas.texto.separador' => [
            'name' => 'Dividir Lista em Grupos',
            'description' => 'Separe uma lista em grupos com a quantidade de itens que você escolher.',
            'icon' => 'fas fa-list-ol',
            'route' => 'ferramentas.texto.separador',
        ],
        'ferramentas.texto.formatador' => [
            'name' => 'Formatar Texto e Espaçamento',
            'description' => 'Altere a caixa das letras e limpe espaços ou linhas vazias.',
            'icon' => 'fas fa-font',
            'route' => 'ferramentas.texto.formatador',
        ],
        'ferramentas.utilitarios.qrcode' => [
            'name' => 'Gerador de QR Code',
            'description' => 'Gere QR Codes para textos e links.',
            'icon' => 'fas fa-qrcode',
            'route' => 'ferramentas.utilitarios.qrcode',
        ],
        'ferramentas.utilitarios.hash' => [
            'name' => 'Calculadora Hash',
            'description' => 'Calcule os hashes MD5 e SHA-256 de arquivos.',
            'icon' => 'fas fa-fingerprint',
            'route' => 'ferramentas.utilitarios.hash',
        ],
        'ferramentas.utilitarios.renomeador' => [
            'name' => 'Renomeador em massa',
            'description' => 'Renomeie cópias de arquivos com prefixo e numeração sequencial.',
            'icon' => 'fas fa-edit',
            'route' => 'ferramentas.utilitarios.renomeador',
        ],
        'ferramentas.utilitarios.organizador' => [
            'name' => 'Organizador de arquivos',
            'description' => 'Organize cópias dos arquivos em pastas por extensão.',
            'icon' => 'fas fa-folder-open',
            'route' => 'ferramentas.utilitarios.organizador',
        ],
        'ferramentas.utilitarios.compactar_zip' => [
            'name' => 'Compactar em ZIP',
            'description' => 'Reúna vários arquivos em um único arquivo ZIP.',
            'icon' => 'fas fa-file-archive',
            'route' => 'ferramentas.utilitarios.compactar_zip',
        ],
    ],
];



