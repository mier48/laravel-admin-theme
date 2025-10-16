<?php

namespace Mier48\LaravelAdminTheme;

use Illuminate\Support\Collection;

class AdminThemeManager
{
    protected $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    /**
     * Generar menú automáticamente desde los recursos configurados.
     */
    public function generateMenu(): array
    {
        $menuItems = [];
        $resources = admin_resources();
        
        // Ordenar recursos por 'order'
        uasort($resources, function ($a, $b) {
            return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
        });
        
        foreach ($resources as $key => $config) {
            $menuItems[] = [
                'type' => 'link',
                'label' => $config['label'] ?? ucfirst($key),
                'icon' => $config['icon'] ?? 'bi-file-text',
                'route' => "admin.{$key}.index",
                'active' => "admin.{$key}*",
            ];
        }
        
        return $menuItems;
    }

    /**
     * Obtener configuración de un recurso.
     */
    public function getResource(string $name): ?array
    {
        $resources = admin_resources();
        return $resources[$name] ?? null;
    }

    /**
     * Verificar si un recurso existe.
     */
    public function hasResource(string $name): bool
    {
        return $this->getResource($name) !== null;
    }

    /**
     * Obtener todos los recursos como colección.
     */
    public function resources(): Collection
    {
        return collect(admin_resources());
    }
}
