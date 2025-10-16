# Guía de Instalación Completa

Esta guía te llevará paso a paso por el proceso de instalación y configuración del Laravel Admin Theme.

**Español** | **[English](INSTALLATION_EN.md)**

## Requisitos previos

Antes de comenzar, asegúrate de tener:

- PHP 8.1 o superior instalado
- Composer instalado globalmente
- Un proyecto Laravel 10.x o 11.x existente
- Base de datos configurada (MySQL, PostgreSQL, SQLite, etc.)

## Instalación paso a paso

### Paso 1: Instalar el paquete

Abre tu terminal en la raíz de tu proyecto Laravel y ejecuta:

```bash
composer require mier48/laravel-admin-theme
```

### Paso 2: Ejecutar el comando de instalación

```bash
php artisan admin-theme:install
```

Este comando realizará las siguientes acciones:
- Publicará el archivo de configuración en `config/admin-theme.php`
- Publicará las vistas en `resources/views/vendor/admin-theme`
- Publicará los assets en `public/vendor/admin-theme`
- Publicará las traducciones en `lang/vendor/admin-theme`
- Creará los directorios necesarios
- Configurará el storage link si no existe

### Paso 3: Configurar la base de datos

Asegúrate de que tu archivo `.env` tenga la configuración correcta de la base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tu_base_de_datos
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_password
```

### Paso 4: Configurar idiomas

Edita `config/admin-theme.php` y configura los idiomas que necesitas:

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
    // Añade más idiomas si lo necesitas
],
```

### Paso 5: Crear tu primer recurso

Vamos a crear un recurso de ejemplo llamado "Páginas":

```bash
php artisan admin-theme:resource Page --translatable --migration
```

### Paso 6: Configurar el recurso

Abre `config/admin-theme.php` y añade la configuración del recurso en el array `resources`:

```php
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
            'meta_title' => ['type' => 'text'],
            'meta_description' => ['type' => 'textarea'],
        ],
        'order' => 1,
    ],
],
```

### Paso 7: Actualizar la migración

Edita la migración generada en `database/migrations/xxxx_create_pages_table.php`:

```php
public function up(): void
{
    Schema::create('pages', function (Blueprint $table) {
        $table->id();
        
        // Campos básicos
        $table->string('title');
        $table->string('slug')->unique();
        $table->text('content')->nullable();
        $table->string('image')->nullable();
        $table->boolean('is_active')->default(true);
        
        // Campos traducidos (añade un campo por cada idioma adicional)
        $table->string('title_en')->nullable();
        $table->string('slug_en')->unique()->nullable();
        $table->text('content_en')->nullable();
        
        // Campos SEO
        $table->string('meta_title')->nullable();
        $table->text('meta_description')->nullable();
        $table->string('meta_title_en')->nullable();
        $table->text('meta_description_en')->nullable();
        
        $table->timestamps();
        $table->softDeletes();
    });
}
```

### Paso 8: Ejecutar las migraciones

```bash
php artisan migrate
```

### Paso 9: Registrar las rutas

Abre `routes/web.php` y añade las rutas del admin:

```php
use App\Http\Controllers\Admin\PageController;

Route::middleware(['web', 'auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('pages', PageController::class);
    });
```

### Paso 10: Configurar autenticación (si no la tienes)

Si aún no tienes autenticación en tu proyecto:

```bash
composer require laravel/breeze --dev
php artisan breeze:install
php artisan migrate
npm install
npm run dev
```

### Paso 11: Acceder al panel de administración

Inicia tu servidor de desarrollo:

```bash
php artisan serve
```

Accede a:
- Panel de admin: `http://localhost:8000/admin`
- Dashboard: `http://localhost:8000/admin/dashboard`
- Gestión de páginas: `http://localhost:8000/admin/pages`

## Configuración de logos

Coloca tus logos en la carpeta `public/images/`:

- `logo-light.png` - Logo para el tema claro
- `logo-dark.png` - Logo para el tema oscuro  
- `logo-sm.png` - Logo pequeño para el sidebar colapsado

O actualiza las rutas en `config/admin-theme.php`:

```php
'logo' => [
    'light' => 'images/logo-light.png',
    'dark' => 'images/logo-dark.png',
    'small' => 'images/logo-sm.png',
],
```

## Personalización adicional

### Cambiar el prefijo de ruta

En `config/admin-theme.php`:

```php
'route_prefix' => 'backoffice', // Cambiará /admin a /backoffice
```

### Configurar middleware personalizado

```php
'middleware' => ['web', 'auth', 'verified', 'role:admin'],
```

### Activar soft deletes

```php
'database' => [
    'soft_deletes' => true, // Activa soft deletes para todos los modelos
],
```

## Resolución de problemas

### Error: "Class 'Intervention\Image\ImageManager' not found"

Instala Intervention Image:

```bash
composer require intervention/image
```

### Error: "Symlink already exists"

Si el symlink de storage ya existe:

```bash
php artisan storage:link --force
```

### Los assets no cargan

Publica los assets manualmente:

```bash
php artisan vendor:publish --tag=admin-theme-assets --force
```

### Las rutas no funcionan

Limpia la caché de rutas:

```bash
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

## Próximos pasos

Ahora que tienes el admin instalado, puedes:

1. Crear más recursos con `php artisan admin-theme:resource NombreRecurso`
2. Personalizar las vistas publicadas en `resources/views/vendor/admin-theme`
3. Añadir más idiomas en la configuración
4. Personalizar el sidebar y el menú
5. Implementar tu lógica de negocio en los controladores

## Soporte

Si encuentras algún problema durante la instalación:

1. Revisa la [documentación completa](README.md)
2. Busca en los [issues de GitHub](https://github.com/mier48/laravel-admin-theme/issues)
3. Abre un nuevo issue si no encuentras solución
4. Contacta por email a contact@mier48.com
