<?php

namespace Mier48\LaravelAdminTheme\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

abstract class AdminController extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Título de la página.
     */
    protected string $title = '';

    /**
     * Nombre del recurso.
     */
    protected string $resource = '';

    /**
     * Clase del modelo.
     */
    protected string $model = '';

    /**
     * Vista base para el recurso.
     */
    protected string $viewPath = '';

    /**
     * Nombre de la ruta base.
     */
    protected string $routeName = '';

    /**
     * Configuración del recurso.
     */
    protected array $resourceConfig = [];

    /**
     * Constructor.
     */
    public function __construct()
    {
        // Cargar configuración del recurso si está definido
        if ($this->resource) {
            $this->resourceConfig = app('admin-theme')->getResource($this->resource) ?? [];
            
            if (!$this->model && isset($this->resourceConfig['model'])) {
                $this->model = $this->resourceConfig['model'];
            }
            
            if (!$this->title && isset($this->resourceConfig['label'])) {
                $this->title = $this->resourceConfig['label'];
            }
        }
    }

    /**
     * Obtener breadcrumbs para la vista.
     */
    protected function getBreadcrumbs(array $additional = []): array
    {
        $breadcrumbs = [
            ['title' => 'Inicio', 'url' => route('admin.dashboard')]
        ];

        if ($this->title) {
            $breadcrumbs[] = [
                'title' => $this->title,
                'url' => $this->routeName ? route("{$this->routeName}.index") : null
            ];
        }

        return array_merge($breadcrumbs, $additional);
    }

    /**
     * Obtener datos comunes para las vistas.
     */
    protected function getViewData(array $data = []): array
    {
        return array_merge([
            'title' => $this->title,
            'resource' => $this->resource,
            'resourceConfig' => $this->resourceConfig,
        ], $data);
    }

    /**
     * Procesar campos traducibles del request.
     */
    protected function processTranslatableFields(array $data, array $translatableFields): array
    {
        $processed = [];
        $languages = admin_languages();
        $defaultLanguage = admin_default_language();

        foreach ($translatableFields as $field) {
            // Campo en idioma por defecto
            if (isset($data[$field])) {
                $processed[$field] = $data[$field];
            }

            // Campos traducidos
            foreach ($languages as $code => $config) {
                if ($code === $defaultLanguage) {
                    continue;
                }

                $translatedField = "{$field}_{$code}";
                if (isset($data[$translatedField])) {
                    $processed[$translatedField] = $data[$translatedField];
                }
            }
        }

        return $processed;
    }

    /**
     * Generar slug único.
     */
    protected function generateUniqueSlug(string $value, ?int $exceptId = null, string $field = 'slug'): string
    {
        return admin_generate_slug($this->model, $value, $exceptId, $field);
    }
}
