<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin Panel Configuration
    |--------------------------------------------------------------------------
    |
    | Aquí puedes configurar todos los aspectos del panel de administración,
    | incluyendo idiomas, modelos, rutas y opciones de visualización.
    |
    */

    /**
     * Prefijo de ruta para el panel de administración
     */
    'route_prefix' => 'admin',

    /**
     * Middleware aplicado a todas las rutas del admin
     */
    'middleware' => ['web', 'auth'],

    /**
     * Nombre de la aplicación mostrado en el panel
     */
    'app_name' => env('APP_NAME', 'Laravel Admin'),

    /**
     * Logo de la aplicación (rutas relativas a public/)
     */
    'logo' => [
        'light' => 'images/logo-light.png',
        'dark' => 'images/logo-dark.png',
        'small' => 'images/logo-sm.png',
    ],

    /*
    |--------------------------------------------------------------------------
    | Configuración de idiomas
    |--------------------------------------------------------------------------
    |
    | Define los idiomas disponibles en tu aplicación. Cada modelo con campos
    | traducibles generará automáticamente campos para cada idioma configurado.
    |
    */

    'languages' => [
        'es' => [
            'name' => 'Español',
            'flag' => 'es', // Código de país para flags
            'locale' => 'es',
            'default' => true,
        ],
        'en' => [
            'name' => 'English',
            'flag' => 'gb',
            'locale' => 'en',
            'default' => false,
        ],
        // Añade más idiomas según necesites:
        // 'fr' => [
        //     'name' => 'Français',
        //     'flag' => 'fr',
        //     'locale' => 'fr',
        //     'default' => false,
        // ],
    ],

    /**
     * Idioma por defecto del panel de administración
     */
    'default_language' => 'es',

    /*
    |--------------------------------------------------------------------------
    | Resources Configuration
    |--------------------------------------------------------------------------
    |
    | Define your resources here. Each resource will automatically generate
    | CRUD routes, views, and menu items.
    |
    | Options:
    | - 'creatable' => false: Only allow editing existing records (no create button)
    | - 'has_content_blocks' => true: Enable content blocks for this resource
    | - 'content_block_sections' => []: Define available sections for content blocks
    |
    */

    'resources' => [
        // Example configuration:
        // 'pages' => [
        //     'model' => \App\Models\Page::class,
        //     'icon' => 'bi-file-text',
        //     'label' => 'Páginas',
        //     'singular' => 'Página',
        //     'creatable' => false, // Only edit, no create
        //     'has_content_blocks' => true,
        //     'content_block_sections' => [
        //         'hero' => 'Banner Principal',
        //         'content' => 'Contenido',
        //         'features' => 'Características',
        //     ],
        //     'translatable' => ['title', 'content', 'meta_title', 'meta_description'],
        //     'fields' => [
        //         'title' => ['type' => 'text', 'required' => true],
        //         'slug' => ['type' => 'slug', 'from' => 'title'],
        //         'content' => ['type' => 'wysiwyg'],
        //         'image' => ['type' => 'image', 'disk' => 'public', 'path' => 'pages'],
        //         'is_active' => ['type' => 'boolean', 'default' => true],
        //     ],
        //     'order' => 1,
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Menú del Sidebar
    |--------------------------------------------------------------------------
    |
    | Personaliza el menú lateral del panel de administración.
    | Se puede generar automáticamente desde 'resources' o definir manualmente.
    |
    */

    'menu' => [
        'auto_generate' => true, // Generar automáticamente desde resources

        // O definir manualmente:
        'items' => [
            [
                'type' => 'link',
                'label' => 'Dashboard',
                'icon' => 'bi-house-door',
                'route' => 'admin.dashboard',
                'active' => 'admin.dashboard',
            ],
            [
                'type' => 'divider',
                'label' => 'Contenido',
            ],
            // Los recursos se añadirán automáticamente aquí si auto_generate = true
            [
                'type' => 'divider',
                'label' => 'Configuración',
            ],
            [
                'type' => 'link',
                'label' => 'Ajustes',
                'icon' => 'bi-gear',
                'route' => 'admin.settings',
                'active' => 'admin.settings*',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Configuración de vistas
    |--------------------------------------------------------------------------
    */

    'views' => [
        /**
         * Tema de colores (light, dark)
         */
        'theme' => 'light',

        /**
         * Items por página en listados
         */
        'per_page' => 15,

        /**
         * Mostrar breadcrumbs
         */
        'show_breadcrumbs' => true,

        /**
         * Formato de fecha
         */
        'date_format' => 'd/m/Y',
        'datetime_format' => 'd/m/Y H:i',
    ],

    /*
    |--------------------------------------------------------------------------
    | Configuración de archivos
    |--------------------------------------------------------------------------
    */

    'files' => [
        /**
         * Disco de almacenamiento por defecto
         */
        'disk' => 'public',

        /**
         * Tamaño máximo de archivo en KB
         */
        'max_size' => 5120, // 5MB

        /**
         * Tipos MIME permitidos para imágenes
         */
        'image_mimes' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],

        /**
         * Configuración de redimensionamiento de imágenes
         */
        'image_resize' => [
            'enabled' => true,
            'max_width' => 1920,
            'max_height' => 1920,
            'quality' => 85,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Configuración de SEO
    |--------------------------------------------------------------------------
    */

    'seo' => [
        /**
         * Habilitar campos SEO en formularios
         */
        'enabled' => true,

        /**
         * Campos SEO disponibles
         */
        'fields' => ['meta_title', 'meta_description', 'meta_keywords'],

        /**
         * Mostrar preview de Google
         */
        'show_preview' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Content Blocks Configuration
    |--------------------------------------------------------------------------
    |
    | Configure the content blocks system for pages
    |
    */

    'content_blocks' => [
        'enabled' => true,
        'table' => 'content_blocks',
        'model' => \Mier48\LaravelAdminTheme\Models\ContentBlock::class,
        
        // Available block types
        'types' => [
            'text' => 'Text',
            'textarea' => 'Text Area',
            'wysiwyg' => 'WYSIWYG Editor',
            'image' => 'Image',
            'html' => 'HTML',
            'video' => 'Video URL',
        ],
        
        // Image processing
        'image' => [
            'disk' => 'public',
            'path' => 'content-blocks',
            'thumbnail_path' => 'content-blocks/thumbnails',
            'max_size' => 5120, // KB
            'max_width' => 1920,
            'max_height' => 1080,
            'thumbnail_width' => 300,
            'thumbnail_height' => 300,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Fixed Pages Configuration
    |--------------------------------------------------------------------------
    |
    | Define fixed pages that can only be edited, not created or deleted
    |
    */

    'fixed_pages' => [
        // Example:
        // 'home' => [
        //     'title' => 'Página de Inicio',
        //     'slug' => 'home',
        //     'sections' => [
        //         'hero' => 'Banner Principal',
        //         'intro' => 'Introducción',
        //         'features' => 'Características',
        //     ],
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Autenticación y Permisos
    |--------------------------------------------------------------------------
    */

    'auth' => [
        /**
         * Modelo de usuario
         */
        'user_model' => \App\Models\User::class,

        /**
         * Usar sistema de roles y permisos (requiere spatie/laravel-permission)
         */
        'use_permissions' => false,

        /**
         * Roles con acceso al panel
         */
        'allowed_roles' => ['admin', 'editor'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Configuración de base de datos
    |--------------------------------------------------------------------------
    */

    'database' => [
        /**
         * Prefijo para tablas generadas automáticamente
         */
        'table_prefix' => '',

        /**
         * Usar soft deletes por defecto
         */
        'soft_deletes' => true,

        /**
         * Usar timestamps por defecto
         */
        'timestamps' => true,
    ],
];
