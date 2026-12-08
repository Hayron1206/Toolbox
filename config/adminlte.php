<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    */
    'title' => 'Toolbox',
    'title_prefix' => '',
    'title_postfix' => '',

    /*
    |--------------------------------------------------------------------------
    | Favicon
    |--------------------------------------------------------------------------
    */
    'use_ico_only' => true,
    'use_full_favicon' => false,

    /*
    |--------------------------------------------------------------------------
    | Google Fonts
    |--------------------------------------------------------------------------
    */
    'google_fonts' => [
        'allowed' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Logo
    |--------------------------------------------------------------------------
    */
    'logo' => '<b>TOOLBOX</b>',
    'logo_img' => 'vendor/adminlte/dist/img/logotoolbox.png',
    'logo_img_class' => 'brand-image',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => 'Admin Logo',

    /*
    |--------------------------------------------------------------------------
    | Authentication Logo
    |--------------------------------------------------------------------------
    */
    'auth_logo' => [
        'enabled' => false,
        'img' => [
            'path' => 'vendor/adminlte/dist/img/logotoolbox.png',
            'alt' => 'Auth Logo',
            'class' => '',
            'width' => 50,
            'height' => 50,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Preloader Animation
    |--------------------------------------------------------------------------
    */
    'preloader' => [
        'enabled' => true,
        'mode' => 'fullscreen',
        'img' => [
            'path' => 'vendor/adminlte/dist/img/logotoolbox.png',
            'alt' => 'AdminLTE Preloader Image',
            'effect' => 'animation__shake',
            'width' => 60,
            'height' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Menu
    |--------------------------------------------------------------------------
    */
    'usermenu_enabled' => true,
    'usermenu_header' => false,
    'usermenu_header_class' => 'bg-primary',
    'usermenu_image' => true,
    'usermenu_desc' => false,
    'usermenu_profile_url' => false,

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    */
    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => true,
    'layout_fixed_navbar' => true,
    'layout_fixed_footer' => null,
    'layout_dark_mode' => null,

    /*
    |--------------------------------------------------------------------------
    | Authentication Views Classes
    |--------------------------------------------------------------------------
    */
    'classes_auth_card' => 'card-outline card-primary',
    'classes_auth_header' => '',
    'classes_auth_body' => '',
    'classes_auth_footer' => '',
    'classes_auth_icon' => '',
    'classes_auth_btn' => 'btn-flat btn-primary',

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Classes
    |--------------------------------------------------------------------------
    */
    'classes_body' => '',
    'classes_brand' => '',
    'classes_brand_text' => '',
    'classes_content_wrapper' => '',
    'classes_content_header' => '',
    'classes_content' => '',
    'classes_sidebar' => 'sidebar-dark-primary elevation-4',
    'classes_sidebar_nav' => '',
    'classes_topnav' => 'navbar-dark navbar-dark',
    'classes_topnav_nav' => 'navbar-expand',
    'classes_topnav_container' => 'container',

    /*
    |--------------------------------------------------------------------------
    | Sidebar
    |--------------------------------------------------------------------------
    */
    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_collapse_auto_size' => false,
    'sidebar_collapse_remember' => false,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'l',
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 300,

    /*
    |--------------------------------------------------------------------------
    | Control Sidebar (Right Sidebar)
    |--------------------------------------------------------------------------
    */
    'right_sidebar' => false,
    'right_sidebar_icon' => 'fas fa-cogs',
    'right_sidebar_theme' => 'dark',
    'right_sidebar_slide' => true,
    'right_sidebar_push' => true,
    'right_sidebar_scrollbar_theme' => 'os-theme-light',
    'right_sidebar_scrollbar_auto_hide' => 'l',

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    */
    'use_route_url' => false,
    'dashboard_url' => 'home',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => 'register',
    'password_reset_url' => 'password/reset',
    'password_email_url' => 'password/email',
    'profile_url' => '/perfil',
    'disable_darkmode_routes' => false,

    /*
    |--------------------------------------------------------------------------
    | Laravel Asset Bundling
    |--------------------------------------------------------------------------
    */
    'laravel_asset_bundling' => false,
    'laravel_css_path' => 'css/app.css',
    'laravel_js_path' => 'js/app.js',

    /*
    |--------------------------------------------------------------------------
    | Menu Items
    |--------------------------------------------------------------------------
    */
    'menu' => [
        [
            'type'         => 'darkmode-widget',
            'topnav_right' => true,
        ],
        [
            'type' => 'sidebar-menu-search',
            'text' => 'Buscar no menu...',
        ],
        ['header' => 'TOOLBOX'],
        [
            'text'  => 'Início',
            'route' => 'home',
            'icon'  => 'fas fa-fw fa-home',
        ],
        ['header' => 'FERRAMENTAS'],
        [
            'text'    => 'Texto e Listas',
            'icon'    => 'fas fa-fw fa-file-alt',
            'submenu' => [
                [
                    'text'  => 'Comparador de Listas',
                    'route' => 'ferramentas.texto.comparador',
                    'icon'  => 'fas fa-fw fa-not-equal',
                ],
                [
                    'text'  => 'Limpar Caracteres e Extrair Números',
                    'route' => 'ferramentas.texto.limpador',
                    'icon'  => 'fas fa-fw fa-broom',
                ],
                [
                    'text'  => 'Remover Linhas Duplicadas',
                    'route' => 'ferramentas.texto.duplicatas',
                    'icon'  => 'fas fa-fw fa-copy',
                ],
                [
                    'text'  => 'Dividir Lista em Grupos',
                    'route' => 'ferramentas.texto.separador',
                    'icon'  => 'fas fa-fw fa-list-ol',
                ],
                [
                    'text'  => 'Formatar Texto e Espaçamento',
                    'route' => 'ferramentas.texto.formatador',
                    'icon'  => 'fas fa-fw fa-font',
                ],
            ],
        ],
        [
            'text'    => 'Planilhas',
            'icon'    => 'fas fa-fw fa-file-excel',
            'submenu' => [
                [
                    'text'  => 'Unir Planilhas (EM BREVE)',
                    'url'   => '#',
                    'class' => 'disabled',
                    'icon'  => 'far fa-fw fa-circle',
                ],
                [
                    'text'  => 'Divisor de Planilhas (EM BREVE)',
                    'url'   => '#',
                    'class' => 'disabled',
                    'icon'  => 'far fa-fw fa-circle',
                ],
            ],
        ],
        [
            'text'    => 'PDF',
            'icon'    => 'fas fa-fw fa-file-pdf',
            'submenu' => [
                [
                    'text'  => 'Juntar PDFs',
                    'route' => 'ferramentas.pdf.juntar',
                    'icon'  => 'fas fa-fw fa-layer-group',
                ],
                [
                    'text'  => 'Imagens para PDF',
                    'route' => 'ferramentas.pdf.imagens_para_pdf', 
                    'icon'  => 'fas fa-fw fa-file-image',
                ],
                [
                    'text'  => 'Comprimir PDF',
                    'route' => 'ferramentas.pdf.comprimirpdf', 
                    'icon'  => 'fas fa-fw fa-compress',
                ],
            ],
        ],
        [
            'text'    => 'Imagens',
            'icon'    => 'fas fa-fw fa-image',
            'submenu' => [
                [
                    'text'  => 'Redimensionar',
                    'route' => 'ferramentas.imagem.redimensionar',
                    'icon'  => 'fas fa-fw fa-expand-arrows-alt',
                ],
                [
                    'text'  => 'Comprimir',
                    'route' => 'ferramentas.imagem.comprimir',
                    'icon'  => 'fas fa-fw fa-compress-arrows-alt',
                ],
                [
                    'text'  => 'PDF para Imagens',
                    'route' => 'ferramentas.imagem.pdf_para_imagens', 
                    'icon'  => 'fas fa-fw fa-file-pdf',
                ],
                [
                    'text'  => 'Conversor de Imagens',
                    'route' => 'ferramentas.imagem.conversor_imagem', 
                    'icon'  => 'fas fa-exchange-alt',
                ],
            ],
        ],

        
        [
            'text'    => 'Utilitários Gerais',
            'icon'    => 'fas fa-fw fa-tools',
            'submenu' => [
                [
                    'text'  => 'Gerador de QR Code',
                    'route' => 'ferramentas.utilitarios.qrcode',
                    'icon'  => 'fas fa-fw fa-qrcode',
                ],
                [
                    'text'  => 'Calculadora Hash',
                    'route' => 'ferramentas.utilitarios.hash',
                    'icon'  => 'fas fa-fw fa-hashtag',
                ],
                [
                    'text'  => 'Renomeador em massa',
                    'route' => 'ferramentas.utilitarios.renomeador',
                    'icon'  => 'fas fa-fw fa-edit',
                ],
                [
                    'text'  => 'Organizador de arquivos',
                    'route' => 'ferramentas.utilitarios.organizador',
                    'icon'  => 'fas fa-fw fa-folder-open',
                ],
                [
                    'text'  => 'Compactar em ZIP',
                    'route' => 'ferramentas.utilitarios.compactar_zip',
                    'icon'  => 'fas fa-fw fa-file-archive',
                ],
            ],
        ],
        ['header' => 'SISTEMA'],
        [
            'text'  => 'Histórico',
            'route' => 'historico.index',
            'icon'  => 'fas fa-fw fa-history',
        ],
        [
            'text'  => 'Favoritos',
            'route' => 'favoritos.index',
            'icon'  => 'fas fa-fw fa-star',
        ],
        [
            'text'    => 'Configurações',
            'icon'    => 'fas fa-fw fa-cog',
            'submenu' => [
                [
                    'text'  => 'Perfil',
                    'route' => 'profile.edit',
                    'icon'  => 'fas fa-fw fa-user-cog',
                ],
                [
                    'text'   => 'Demo AdminLTE (Local)',
                    'url'    => 'adminlte-demo/index.html',
                    'icon'   => 'fas fa-fw fa-desktop',
                    'target' => '_blank',
                ],
                [
                    'text'   => 'Documentação Laravel',
                    'url'    => 'https://laravel.com/docs',
                    'icon'   => 'fab fa-fw fa-laravel',
                    'target' => '_blank',
                ],
                [
                    'text'   => 'Doc. AdminLTE',
                    'url'    => 'https://github.com/jeroennoten/Laravel-AdminLTE/wiki',
                    'icon'   => 'fab fa-fw fa-github',
                    'target' => '_blank',
                ],
            ],
        ],
        
    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Filters
    |--------------------------------------------------------------------------
    */
    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Plugins Initialization
    |--------------------------------------------------------------------------
    */
    'plugins' => [
        'Datatables' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css',
                ],
            ],
        ],
        'Select2' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.css',
                ],
            ],
        ],
        'Chartjs' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.0/Chart.bundle.min.js',
                ],
            ],
        ],
        'Sweetalert2' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => 'https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => 'https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js',
                ],
            ],
        ],
        'SystemNotifications' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => true,
                    'location' => 'js/system-notifications.js',
                ],
            ],
        ],
        'Pace' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/themes/blue/pace-theme-center-radar.min.css',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/pace.min.js',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | IFrame
    |--------------------------------------------------------------------------
    */
    'iframe' => [
        'default_tab' => [
            'url' => null,
            'title' => null,
        ],
        'buttons' => [
            'close' => true,
            'close_all' => true,
            'close_all_other' => true,
            'scroll_left' => true,
            'scroll_right' => true,
            'fullscreen' => true,
        ],
        'options' => [
            'loading_screen' => 1000,
            'auto_show_new_tab' => true,
            'use_navbar_items' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Livewire
    |--------------------------------------------------------------------------
    */
    'livewire' => false,
];
