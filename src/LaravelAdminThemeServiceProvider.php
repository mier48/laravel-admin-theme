<?php

namespace Mier48\LaravelAdminTheme;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Blade;

class LaravelAdminThemeServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Publicar configuración
        $this->publishes([
            __DIR__.'/../config/admin-theme.php' => config_path('admin-theme.php'),
        ], 'admin-theme-config');

        // Publicar vistas
        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/admin-theme'),
        ], 'admin-theme-views');

        // Publicar assets
        $this->publishes([
            __DIR__.'/../resources/assets' => public_path('vendor/admin-theme'),
        ], 'admin-theme-assets');

        // Publicar migraciones
        $this->publishes([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], 'admin-theme-migrations');

        // Publicar traducciones
        $this->publishes([
            __DIR__.'/../lang' => lang_path('vendor/admin-theme'),
        ], 'admin-theme-translations');

        // Cargar vistas
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'admin-theme');

        // Cargar traducciones
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'admin-theme');

        // Cargar rutas
        $this->loadRoutesFrom(__DIR__.'/../routes/admin.php');

        // Registrar directivas Blade personalizadas
        $this->registerBladeDirectives();

        // Register Artisan commands
        if ($this->app->runningInConsole()) {
            $this->commands([
                \Mier48\LaravelAdminTheme\Console\InstallCommand::class,
                \Mier48\LaravelAdminTheme\Console\MakeResourceCommand::class,
                \Mier48\LaravelAdminTheme\Console\MakeModelCommand::class,
                \Mier48\LaravelAdminTheme\Console\MakeAdminUserCommand::class,
            ]);
        }
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Fusionar configuración
        $this->mergeConfigFrom(
            __DIR__.'/../config/admin-theme.php',
            'admin-theme'
        );

        // Registrar singleton
        $this->app->singleton('admin-theme', function ($app) {
            return new AdminThemeManager($app);
        });
    }

    /**
     * Registrar directivas Blade personalizadas.
     */
    protected function registerBladeDirectives(): void
    {
        // Directiva para mostrar contenido traducido
        Blade::directive('trans_field', function ($expression) {
            return "<?php echo admin_trans_field($expression); ?>";
        });

        // Directiva para verificar si un idioma está activo
        Blade::if('admin_locale', function ($locale) {
            return app()->getLocale() === $locale;
        });

        // Directiva para generar tabs de idiomas
        Blade::directive('language_tabs', function ($expression) {
            return "<?php echo view('admin-theme::components.language-tabs', ['field' => $expression])->render(); ?>";
        });
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return ['admin-theme'];
    }
}
