# Laravel Admin Theme

[![Latest Version on Packagist](https://img.shields.io/packagist/v/mier48/laravel-admin-theme.svg?style=flat-square)](https://packagist.org/packages/mier48/laravel-admin-theme)
[![Total Downloads](https://img.shields.io/packagist/dt/mier48/laravel-admin-theme.svg?style=flat-square)](https://packagist.org/packages/mier48/laravel-admin-theme)
[![License](https://img.shields.io/packagist/l/mier48/laravel-admin-theme.svg?style=flat-square)](https://packagist.org/packages/mier48/laravel-admin-theme)

Modern and professional backoffice module for Laravel with multilingual support and configurable resources. Designed to be installed via Composer in any Laravel project.

**[Español](README.md)** | **English**

## Main Features

✨ **Native Multi-language**: Configure the languages you need and automatically generate translatable fields for each one.

📦 **Configurable Resources**: Define your models and tables in a configuration file and the system automatically generates CRUDs.

🎨 **Modern Interface**: Professional UI based on Bootstrap 5 with responsive design.

🔧 **Highly Customizable**: Dynamic sidebar, automatic forms, integrated validations.

🚀 **Artisan Commands**: Generate complete resources (model, controller, views, migrations) with a single command.

🖼️ **Image Management**: Automatic resizing and image optimization with Intervention Image.

🔍 **SEO-friendly**: Integrated meta fields with Google preview.

## Requirements

- PHP 8.1 or higher
- Laravel 10.x or 11.x
- Intervention Image 3.x

## Installation

### 1. Install the package via Composer

```bash
composer require mier48/laravel-admin-theme
```

### 2. Run the installation command

```bash
php artisan admin-theme:install
```

This command will publish:
- Configuration file to `config/admin-theme.php`
- Views to `resources/views/vendor/admin-theme`
- Assets to `public/vendor/admin-theme`
- Translations to `lang/vendor/admin-theme`

### 3. Configure languages and resources

Edit the `config/admin-theme.php` file to configure your languages and resources:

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
        'label' => 'Pages',
        'singular' => 'Page',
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

## Basic Usage

### Create a complete resource

The fastest command to generate a complete resource:

```bash
php artisan admin-theme:resource Page --translatable --migration
```

This command generates:
- Model (`app/Models/Page.php`) with translation trait
- Controller (`app/Http/Controllers/Admin/PageController.php`)
- Views (index, create, edit, show)
- Database migration

### Create only a model

```bash
php artisan admin-theme:model Article --translatable
```

### Structure of a model with translations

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

### Controller structure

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
    protected string $title = 'Pages';
}
```

### Register routes

In your `routes/web.php` file:

```php
use App\Http\Controllers\Admin\PageController;

Route::middleware(['web', 'auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('pages', PageController::class);
    });
```

## Blade Components

### Form fields with translation

```blade
<x-admin-theme::form-field 
    name="title" 
    label="Title" 
    type="text" 
    :required="true"
    :translatable="true"
    :model="$page"
/>
```

### Available field types

- `text` - Simple text field
- `textarea` - Text area
- `wysiwyg` - WYSIWYG editor (CKEditor)
- `email` - Email field
- `number` - Numeric field
- `date` - Date selector
- `image` - Image upload with preview
- `file` - File upload
- `select` - Select dropdown
- `boolean` - Switch checkbox

### Language tabs

```blade
<x-admin-theme::language-tabs 
    field="content" 
    type="wysiwyg" 
    :model="$page"
    :required="true"
/>
```

## Available Helpers

```php
// Configuration
admin_config('languages'); // Get configured languages
admin_default_language(); // Default language

// Translations
admin_trans_field($model, 'title'); // Get translated field
$model->getTranslated('title'); // Trait method

// Routes
admin_route('pages.index'); // Generate admin URL
admin_active_route('admin.pages*'); // Check active route

// Assets
admin_asset('css/app.css'); // Admin assets URL

// Formatting
admin_format_date($date, true); // Format date

// Slug
admin_generate_slug(Page::class, 'My Title', $exceptId); // Generate unique slug
```

## Advanced Configuration

### Customize the menu

In `config/admin-theme.php`:

```php
'menu' => [
    'auto_generate' => false, // Disable automatic generation
    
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
            'label' => 'Content',
        ],
        [
            'type' => 'dropdown',
            'label' => 'Pages',
            'icon' => 'bi-file-text',
            'active' => 'admin.pages*',
            'children' => [
                ['label' => 'All', 'route' => 'admin.pages.index', 'active' => 'admin.pages.index'],
                ['label' => 'New', 'route' => 'admin.pages.create', 'active' => 'admin.pages.create'],
            ],
        ],
    ],
],
```

### Custom validation

Override the `getValidationRules` method in your controller:

```php
protected function getValidationRules($item = null): array
{
    $rules = parent::getValidationRules($item);
    
    // Add custom rules
    $rules['custom_field'] = 'required|min:10';
    
    return $rules;
}
```

### Process data before saving

```php
public function store(Request $request)
{
    $validated = $this->validateRequest($request);
    
    // Process custom data
    $validated['processed_field'] = $this->processData($request->input('field'));
    
    $item = $this->model::create($validated);
    
    return redirect()
        ->route("{$this->routeName}.index")
        ->with('success', 'Record created successfully');
}
```

## Example migrations

```php
Schema::create('pages', function (Blueprint $table) {
    $table->id();
    
    // Default language fields
    $table->string('title');
    $table->string('slug')->unique();
    $table->text('content')->nullable();
    
    // Translated fields
    $table->string('title_en')->nullable();
    $table->string('slug_en')->unique()->nullable();
    $table->text('content_en')->nullable();
    
    // SEO fields
    $table->string('meta_title')->nullable();
    $table->text('meta_description')->nullable();
    
    // Other fields
    $table->string('image')->nullable();
    $table->boolean('is_active')->default(true);
    
    $table->timestamps();
    $table->softDeletes();
});
```

## Publish assets

To customize views or assets:

```bash
# Publish everything
php artisan vendor:publish --provider="Mier48\LaravelAdminTheme\LaravelAdminThemeServiceProvider"

# Publish only configuration
php artisan vendor:publish --tag=admin-theme-config

# Publish only views
php artisan vendor:publish --tag=admin-theme-views

# Publish only assets
php artisan vendor:publish --tag=admin-theme-assets
```

## Roadmap

- [ ] Integrated permissions and roles system
- [ ] Report generator
- [ ] Automatic REST API
- [ ] Excel Import/Export
- [ ] Advanced search and filters
- [ ] Change history (Activity Log)
- [ ] Real-time notifications
- [ ] Dark mode

## Testing

```bash
composer test
```

## Contributing

Contributions are welcome! Please read the [contribution guide](CONTRIBUTING.md).

## Security

If you discover any security issues, please email contact@mier48.com instead of using the issue tracker.

## Credits

- [mier48](https://github.com/mier48)
- [All contributors](../../contributors)

## License

MIT License. Please see the [LICENSE](LICENSE) file for more information.

## Support

If you like this package, consider giving it a ⭐ on GitHub!

For support, open an [issue](https://github.com/mier48/laravel-admin-theme/issues) or contact by email.
