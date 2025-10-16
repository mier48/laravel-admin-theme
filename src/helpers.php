<?php

use Illuminate\Support\Str;

if (!function_exists('admin_config')) {
    /**
     * Obtener valor de configuración del admin theme.
     */
    function admin_config(string $key, mixed $default = null): mixed
    {
        return config("admin-theme.{$key}", $default);
    }
}

if (!function_exists('admin_route')) {
    /**
     * Generar URL para rutas del admin.
     */
    function admin_route(string $name, array $parameters = []): string
    {
        $prefix = admin_config('route_prefix', 'admin');
        return route("{$prefix}.{$name}", $parameters);
    }
}

if (!function_exists('admin_languages')) {
    /**
     * Obtener idiomas configurados.
     */
    function admin_languages(): array
    {
        return admin_config('languages', []);
    }
}

if (!function_exists('admin_default_language')) {
    /**
     * Obtener idioma por defecto.
     */
    function admin_default_language(): string
    {
        $languages = admin_languages();
        
        foreach ($languages as $code => $config) {
            if ($config['default'] ?? false) {
                return $code;
            }
        }
        
        return admin_config('default_language', 'es');
    }
}

if (!function_exists('admin_trans_field')) {
    /**
     * Obtener campo traducido del modelo según el idioma actual.
     */
    function admin_trans_field(object $model, string $field): mixed
    {
        $locale = app()->getLocale();
        $defaultLocale = admin_default_language();
        
        // Si es el idioma por defecto, devolver el campo sin sufijo
        if ($locale === $defaultLocale) {
            return $model->{$field} ?? null;
        }
        
        // Intentar obtener el campo traducido
        $translatedField = "{$field}_{$locale}";
        
        if (isset($model->{$translatedField}) && !empty($model->{$translatedField})) {
            return $model->{$translatedField};
        }
        
        // Fallback al campo por defecto
        return $model->{$field} ?? null;
    }
}

if (!function_exists('admin_get_translatable_fields')) {
    /**
     * Obtener todos los campos traducibles para un modelo.
     */
    function admin_get_translatable_fields(string $modelClass): array
    {
        if (!class_exists($modelClass)) {
            return [];
        }
        
        $model = new $modelClass;
        
        if (property_exists($model, 'translatable')) {
            return $model->translatable;
        }
        
        return [];
    }
}

if (!function_exists('admin_generate_slug')) {
    /**
     * Generar slug único para un modelo.
     */
    function admin_generate_slug(string $modelClass, string $value, ?int $exceptId = null, string $field = 'slug'): string
    {
        $slug = Str::slug($value);
        $originalSlug = $slug;
        $count = 1;
        
        while (true) {
            $query = $modelClass::where($field, $slug);
            
            if ($exceptId) {
                $query->where('id', '!=', $exceptId);
            }
            
            if (!$query->exists()) {
                break;
            }
            
            $slug = "{$originalSlug}-{$count}";
            $count++;
        }
        
        return $slug;
    }
}

if (!function_exists('admin_asset')) {
    /**
     * Generar URL para assets del admin theme.
     */
    function admin_asset(string $path): string
    {
        return asset("vendor/admin-theme/{$path}");
    }
}

if (!function_exists('admin_breadcrumbs')) {
    /**
     * Generar breadcrumbs automáticamente.
     */
    function admin_breadcrumbs(array $items): array
    {
        $breadcrumbs = [
            ['title' => 'Inicio', 'url' => admin_route('dashboard')]
        ];
        
        return array_merge($breadcrumbs, $items);
    }
}

if (!function_exists('admin_can')) {
    /**
     * Verificar si el usuario tiene permiso para una acción.
     */
    function admin_can(string $permission): bool
    {
        if (!admin_config('auth.use_permissions', false)) {
            return true;
        }
        
        $user = auth()->user();
        
        if (!$user) {
            return false;
        }
        
        if (method_exists($user, 'can')) {
            return $user->can($permission);
        }
        
        return true;
    }
}

if (!function_exists('admin_format_date')) {
    /**
     * Formatear fecha según configuración.
     */
    function admin_format_date($date, bool $includeTime = false): string
    {
        if (!$date) {
            return '';
        }
        
        if (is_string($date)) {
            $date = \Carbon\Carbon::parse($date);
        }
        
        $format = $includeTime 
            ? admin_config('views.datetime_format', 'd/m/Y H:i')
            : admin_config('views.date_format', 'd/m/Y');
        
        return $date->format($format);
    }
}

if (!function_exists('admin_active_route')) {
    /**
     * Verificar si la ruta actual coincide con el patrón.
     */
    function admin_active_route(string $pattern): bool
    {
        return request()->routeIs($pattern);
    }
}

if (!function_exists('admin_resources')) {
    /**
     * Obtener recursos configurados.
     */
    function admin_resources(): array
    {
        return admin_config('resources', []);
    }
}

if (!function_exists('admin_menu_items')) {
    /**
     * Obtener items del menú (generados o manuales).
     */
    function admin_menu_items(): array
    {
        $menuConfig = admin_config('menu', []);
        
        if ($menuConfig['auto_generate'] ?? false) {
            return app('admin-theme')->generateMenu();
        }
        
        return $menuConfig['items'] ?? [];
    }
}
