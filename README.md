# Laravel Admin Theme

[![Latest Version on Packagist](https://img.shields.io/packagist/v/mier48/laravel-admin-theme.svg?style=flat-square)](https://packagist.org/packages/mier48/laravel-admin-theme)
[![Total Downloads](https://img.shields.io/packagist/dt/mier48/laravel-admin-theme.svg?style=flat-square)](https://packagist.org/packages/mier48/laravel-admin-theme)
[![License](https://img.shields.io/packagist/l/mier48/laravel-admin-theme.svg?style=flat-square)](https://packagist.org/packages/mier48/laravel-admin-theme)

Módulo de backoffice moderno y profesional para Laravel con soporte multiidioma y recursos configurables. Diseñado para ser instalado vía Composer en cualquier proyecto Laravel.

**Español** | **[English](README_EN.md)**

## Características Principales

✨ **Multi-idioma nativo**: Configura los idiomas que necesites y automáticamente genera campos traducibles para cada uno.

📦 **Recursos configurables**: Define tus modelos y tablas en un archivo de configuración y el sistema genera automáticamente los CRUDs.

🎨 **Interfaz moderna**: UI profesional basada en Bootstrap 5 con diseño responsive.

🔧 **Altamente personalizable**: Sidebar dinámico, formularios automáticos, validaciones integradas.

🚀 **Comandos Artisan**: Genera recursos completos (modelo, controlador, vistas, migraciones) con un solo comando.

🖼️ **Gestión de imágenes**: Redimensionamiento automático y optimización de imágenes con Intervention Image.

🔍 **SEO-friendly**: Campos meta integrados con preview de Google.

## Requisitos

- PHP 8.1 o superior
- Laravel 10.x o 11.x
- Intervention Image 3.x

## Instalación

### 1. Instalar el paquete vía Composer

```bash
composer require mier48/laravel-admin-theme
```

### 2. Ejecutar el comando de instalación

```bash
php artisan admin-theme:install
```

Este comando publicará:
- Archivo de configuración en `config/admin-theme.php`
- Vistas en `resources/views/vendor/admin-theme`
- Assets en `public/vendor/admin-theme`
- Traducciones en `lang/vendor/admin-theme`

### 3. Configurar idiomas y recursos

Edita el archivo `config/admin-theme.php` para configurar tus idiomas y recursos:

```php
'languages' => [
    'es' => [
        'name' => 'Español',
        'flag' => 'es',
        'locale' => 'es',
        'default' => true,
    ],
    'en' => [
        'name' => 'English',
        'flag' => 'gb',
        'locale' => 'en',
        'default' => false,
    ],
],

'resources' => [
    'pages' => [
        'model' => \App\Models\Page::class,
        'icon' => 'bi-file-text',
        'label' => 'Páginas',
        'singular' => 'Página',
        'translatable' => ['title', 'content', 'meta_title', 'meta_description'],
        'fields' => [
            'title' => ['type' => 'text', 'required' => true],
            'slug' => ['type' => 'slug', 'from' => 'title'],
            'content' => ['type' => 'wysiwyg'],
            'image' => ['type' => 'image', 'disk' => 'public', 'path' => 'pages'],
            'is_active' => ['type' => 'boolean', 'default' => true],
        ],
        'order' => 1,
    ],
],
```

## Uso Básico

### Crear un recurso completo

El comando más rápido para generar un recurso completo:

```bash
php artisan admin-theme:resource Page --translatable --migration
```

Este comando genera:
- Modelo (`app/Models/Page.php`) con trait de traducción
- Controlador (`app/Http/Controllers/Admin/PageController.php`)
- Vistas (index, create, edit, show)
- Migración de base de datos

### Crear solo un modelo

```bash
php artisan admin-theme:model Article --translatable
```

### Estructura de un modelo con traducciones

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Mier48\LaravelAdminTheme\Traits\HasTranslations;

class Page extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title',
        'title_en',
        'slug',
        'slug_en',
        'content',
        'content_en',
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $translatable = [
        'title',
        'content',
    ];
}
```

### Estructura de un controlador

```php
<?php

namespace App\Http\Controllers\Admin;

use Mier48\LaravelAdminTheme\Http\Controllers\CrudController;
use App\Models\Page;

class PageController extends CrudController
{
    protected string $resource = 'pages';
    protected string $model = Page::class;
    protected string $viewPath = 'admin.pages';
    protected string $routeName = 'admin.pages';
    protected string $title = 'Páginas';
}
```

### Registrar rutas

En tu archivo `routes/web.php`:

```php
use App\Http\Controllers\Admin\PageController;

Route::middleware(['web', 'auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('pages', PageController::class);
    });
```

## Componentes Blade

### Campos de formulario con traducción

```blade
<x-admin-theme::form-field 
    name="title" 
    label="Título" 
    type="text" 
    :required="true"
    :translatable="true"
    :model="$page"
/>
```

### Tipos de campos disponibles

- `text` - Campo de texto simple
- `textarea` - Área de texto
- `wysiwyg` - Editor WYSIWYG (CKEditor)
- `email` - Campo de email
- `number` - Campo numérico
- `date` - Selector de fecha
- `image` - Upload de imagen con preview
- `file` - Upload de archivo
- `select` - Select dropdown
- `boolean` - Switch checkbox

### Tabs de idiomas

```blade
<x-admin-theme::language-tabs 
    field="content" 
    type="wysiwyg" 
    :model="$page"
    :required="true"
/>
```

## Helpers disponibles

```php
// Configuración
admin_config('languages'); // Obtener idiomas configurados
admin_default_language(); // Idioma por defecto

// Traducciones
admin_trans_field($model, 'title'); // Obtener campo traducido
$model->getTranslated('title'); // Método del trait

// Rutas
admin_route('pages.index'); // Generar URL del admin
admin_active_route('admin.pages*'); // Verificar ruta activa

// Assets
admin_asset('css/app.css'); // URL de assets del admin

// Formato
admin_format_date($date, true); // Formatear fecha

// Slug
admin_generate_slug(Page::class, 'Mi Título', $exceptId); // Generar slug único
```

## Configuración Avanzada

### Personalizar el menú

En `config/admin-theme.php`:

```php
'menu' => [
    'auto_generate' => false, // Desactivar generación automática
    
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
        [
            'type' => 'dropdown',
            'label' => 'Páginas',
            'icon' => 'bi-file-text',
            'active' => 'admin.pages*',
            'children' => [
                ['label' => 'Todas', 'route' => 'admin.pages.index', 'active' => 'admin.pages.index'],
                ['label' => 'Nueva', 'route' => 'admin.pages.create', 'active' => 'admin.pages.create'],
            ],
        ],
    ],
],
```

### Validación personalizada

Override el método `getValidationRules` en tu controlador:

```php
protected function getValidationRules($item = null): array
{
    $rules = parent::getValidationRules($item);
    
    // Añadir reglas personalizadas
    $rules['custom_field'] = 'required|min:10';
    
    return $rules;
}
```

### Procesar datos antes de guardar

```php
public function store(Request $request)
{
    $validated = $this->validateRequest($request);
    
    // Procesar datos personalizados
    $validated['processed_field'] = $this->processData($request->input('field'));
    
    $item = $this->model::create($validated);
    
    return redirect()
        ->route("{$this->routeName}.index")
        ->with('success', 'Registro creado correctamente');
}
```

## Migraciones de ejemplo

```php
Schema::create('pages', function (Blueprint $table) {
    $table->id();
    
    // Campos en idioma por defecto
    $table->string('title');
    $table->string('slug')->unique();
    $table->text('content')->nullable();
    
    // Campos traducidos
    $table->string('title_en')->nullable();
    $table->string('slug_en')->unique()->nullable();
    $table->text('content_en')->nullable();
    
    // Campos SEO
    $table->string('meta_title')->nullable();
    $table->text('meta_description')->nullable();
    
    // Otros campos
    $table->string('image')->nullable();
    $table->boolean('is_active')->default(true);
    
    $table->timestamps();
    $table->softDeletes();
});
```

## Publicar assets

Para personalizar las vistas o assets:

```bash
# Publicar todo
php artisan vendor:publish --provider="Mier48\LaravelAdminTheme\LaravelAdminThemeServiceProvider"

# Publicar solo configuración
php artisan vendor:publish --tag=admin-theme-config

# Publicar solo vistas
php artisan vendor:publish --tag=admin-theme-views

# Publicar solo assets
php artisan vendor:publish --tag=admin-theme-assets
```

## Roadmap

- [ ] Sistema de permisos y roles integrado
- [ ] Generador de reportes
- [ ] API REST automática
- [ ] Importación/Exportación Excel
- [ ] Búsqueda avanzada y filtros
- [ ] Historial de cambios (Activity Log)
- [ ] Notificaciones en tiempo real
- [ ] Modo oscuro

## Testing

```bash
composer test
```

## Contribuir

Las contribuciones son bienvenidas! Por favor, lee la [guía de contribución](CONTRIBUTING.md).

## Seguridad

Si descubres algún problema de seguridad, por favor envía un email a contact@mier48.com en lugar de usar el issue tracker.

## Créditos

- [mier48](https://github.com/mier48)
- [Todos los contribuidores](../../contributors)

## Licencia

MIT License. Por favor mira el archivo [LICENSE](LICENSE) para más información.

## Soporte

Si te gusta este paquete, considera darle una ⭐ en GitHub!

Para soporte, abre un [issue](https://github.com/mier48/laravel-admin-theme/issues) o contacta por email.