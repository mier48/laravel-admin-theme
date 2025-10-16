# Complete Installation Guide

This guide will take you step by step through the installation and configuration process of Laravel Admin Theme.

**[Español](INSTALLATION.md)** | **English**

## Prerequisites

Before starting, make sure you have:

- PHP 8.1 or higher installed
- Composer installed globally
- An existing Laravel 10.x or 11.x project
- Configured database (MySQL, PostgreSQL, SQLite, etc.)

## Step-by-step installation

### Step 1: Install the package

Open your terminal at the root of your Laravel project and run:

```bash
composer require mier48/laravel-admin-theme
```

### Step 2: Run the installation command

```bash
php artisan admin-theme:install
```

This command will perform the following actions:
- Publish the configuration file to `config/admin-theme.php`
- Publish views to `resources/views/vendor/admin-theme`
- Publish assets to `public/vendor/admin-theme`
- Publish translations to `lang/vendor/admin-theme`
- Create necessary directories
- Configure storage link if it doesn't exist

### Step 3: Configure the database

Make sure your `.env` file has the correct database configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

### Step 4: Configure languages

Edit `config/admin-theme.php` and configure the languages you need:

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
    // Add more languages if needed
],
```

### Step 5: Create your first resource

Let's create an example resource called "Pages":

```bash
php artisan admin-theme:resource Page --translatable --migration
```

### Step 6: Configure the resource

Open `config/admin-theme.php` and add the resource configuration in the `resources` array:

```php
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
            'meta_title' => ['type' => 'text'],
            'meta_description' => ['type' => 'textarea'],
        ],
        'order' => 1,
    ],
],
```

### Step 7: Update the migration

Edit the generated migration in `database/migrations/xxxx_create_pages_table.php`:

```php
public function up(): void
{
    Schema::create('pages', function (Blueprint $table) {
        $table->id();
        
        // Basic fields
        $table->string('title');
        $table->string('slug')->unique();
        $table->text('content')->nullable();
        $table->string('image')->nullable();
        $table->boolean('is_active')->default(true);
        
        // Translated fields (add one field per additional language)
        $table->string('title_en')->nullable();
        $table->string('slug_en')->unique()->nullable();
        $table->text('content_en')->nullable();
        
        // SEO fields
        $table->string('meta_title')->nullable();
        $table->text('meta_description')->nullable();
        $table->string('meta_title_en')->nullable();
        $table->text('meta_description_en')->nullable();
        
        $table->timestamps();
        $table->softDeletes();
    });
}
```

### Step 8: Run the migrations

```bash
php artisan migrate
```

### Step 9: Register the routes

Open `routes/web.php` and add the admin routes:

```php
use App\Http\Controllers\Admin\PageController;

Route::middleware(['web', 'auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('pages', PageController::class);
    });
```

### Step 10: Configure authentication (if you don't have it)

If you don't have authentication in your project yet:

```bash
composer require laravel/breeze --dev
php artisan breeze:install
php artisan migrate
npm install
npm run dev
```

### Step 11: Access the admin panel

Start your development server:

```bash
php artisan serve
```

Access:
- Admin panel: `http://localhost:8000/admin`
- Dashboard: `http://localhost:8000/admin/dashboard`
- Page management: `http://localhost:8000/admin/pages`

## Logo configuration

Place your logos in the `public/images/` folder:

- `logo-light.png` - Logo for light theme
- `logo-dark.png` - Logo for dark theme  
- `logo-sm.png` - Small logo for collapsed sidebar

Or update the paths in `config/admin-theme.php`:

```php
'logo' => [
    'light' => 'images/logo-light.png',
    'dark' => 'images/logo-dark.png',
    'small' => 'images/logo-sm.png',
],
```

## Additional customization

### Change the route prefix

In `config/admin-theme.php`:

```php
'route_prefix' => 'backoffice', // Will change /admin to /backoffice
```

### Configure custom middleware

```php
'middleware' => ['web', 'auth', 'verified', 'role:admin'],
```

### Enable soft deletes

```php
'database' => [
    'soft_deletes' => true, // Enable soft deletes for all models
],
```

## Troubleshooting

### Error: "Class 'Intervention\Image\ImageManager' not found"

Install Intervention Image:

```bash
composer require intervention/image
```

### Error: "Symlink already exists"

If the storage symlink already exists:

```bash
php artisan storage:link --force
```

### Assets not loading

Publish assets manually:

```bash
php artisan vendor:publish --tag=admin-theme-assets --force
```

### Routes not working

Clear route cache:

```bash
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

## Next steps

Now that you have the admin installed, you can:

1. Create more resources with `php artisan admin-theme:resource ResourceName`
2. Customize published views in `resources/views/vendor/admin-theme`
3. Add more languages in the configuration
4. Customize the sidebar and menu
5. Implement your business logic in the controllers

## Support

If you encounter any problems during installation:

1. Review the [complete documentation](README_EN.md)
2. Search in [GitHub issues](https://github.com/mier48/laravel-admin-theme/issues)
3. Open a new issue if you don't find a solution
4. Contact by email at contact@mier48.com
