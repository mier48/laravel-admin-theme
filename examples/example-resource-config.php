<?php

/**
 * Ejemplo de configuración completa de un recurso
 * Copia este código en config/admin-theme.php dentro del array 'resources'
 */

return [
    // Ejemplo 1: Recurso básico sin traducción
    'categories' => [
        'model' => \App\Models\Category::class,
        'icon' => 'bi-folder',
        'label' => 'Categorías',
        'singular' => 'Categoría',
        'fields' => [
            'name' => [
                'type' => 'text',
                'required' => true,
            ],
            'slug' => [
                'type' => 'slug',
                'from' => 'name',
            ],
            'description' => [
                'type' => 'textarea',
            ],
            'is_active' => [
                'type' => 'boolean',
                'default' => true,
            ],
        ],
        'order' => 1,
    ],

    // Ejemplo 2: Recurso con traducción
    'articles' => [
        'model' => \App\Models\Article::class,
        'icon' => 'bi-newspaper',
        'label' => 'Artículos',
        'singular' => 'Artículo',
        'translatable' => ['title', 'content', 'excerpt', 'meta_title', 'meta_description'],
        'fields' => [
            'title' => [
                'type' => 'text',
                'required' => true,
                'max' => 255,
            ],
            'slug' => [
                'type' => 'slug',
                'from' => 'title',
                'unique' => true,
            ],
            'excerpt' => [
                'type' => 'textarea',
                'max' => 500,
            ],
            'content' => [
                'type' => 'wysiwyg',
                'required' => true,
            ],
            'featured_image' => [
                'type' => 'image',
                'disk' => 'public',
                'path' => 'articles',
                'max_size' => 5120, // 5MB
                'resize' => true,
                'max_width' => 1920,
                'max_height' => 1080,
                'quality' => 85,
            ],
            'category_id' => [
                'type' => 'select',
                'required' => true,
            ],
            'published_at' => [
                'type' => 'date',
            ],
            'is_featured' => [
                'type' => 'boolean',
                'default' => false,
            ],
            'is_active' => [
                'type' => 'boolean',
                'default' => true,
            ],
            // Campos SEO
            'meta_title' => [
                'type' => 'text',
                'max' => 60,
            ],
            'meta_description' => [
                'type' => 'textarea',
                'max' => 160,
            ],
            'meta_keywords' => [
                'type' => 'text',
            ],
        ],
        'order' => 2,
        'order_by' => 'published_at',
        'order_direction' => 'desc',
    ],

    // Ejemplo 3: Recurso con múltiples imágenes
    'products' => [
        'model' => \App\Models\Product::class,
        'icon' => 'bi-shop',
        'label' => 'Productos',
        'singular' => 'Producto',
        'translatable' => ['name', 'description', 'short_description'],
        'fields' => [
            'name' => [
                'type' => 'text',
                'required' => true,
            ],
            'slug' => [
                'type' => 'slug',
                'from' => 'name',
                'unique' => true,
            ],
            'sku' => [
                'type' => 'text',
                'unique' => true,
                'required' => true,
            ],
            'price' => [
                'type' => 'decimal',
                'required' => true,
            ],
            'discount_price' => [
                'type' => 'decimal',
            ],
            'stock' => [
                'type' => 'integer',
                'required' => true,
                'min' => 0,
            ],
            'short_description' => [
                'type' => 'textarea',
                'max' => 255,
            ],
            'description' => [
                'type' => 'wysiwyg',
            ],
            'main_image' => [
                'type' => 'image',
                'disk' => 'public',
                'path' => 'products',
                'resize' => true,
            ],
            'is_featured' => [
                'type' => 'boolean',
                'default' => false,
            ],
            'is_active' => [
                'type' => 'boolean',
                'default' => true,
            ],
        ],
        'order' => 3,
    ],

    // Ejemplo 4: Recurso de configuración (sin CRUD completo)
    'settings' => [
        'model' => \App\Models\Setting::class,
        'icon' => 'bi-gear',
        'label' => 'Configuración',
        'singular' => 'Configuración',
        'fields' => [
            'key' => [
                'type' => 'text',
                'required' => true,
                'unique' => true,
            ],
            'value' => [
                'type' => 'textarea',
            ],
            'type' => [
                'type' => 'select',
                'required' => true,
            ],
        ],
        'order' => 99,
    ],
];
