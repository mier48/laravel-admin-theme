<?php

namespace App\Http\Controllers\Admin;

use Mier48\LaravelAdminTheme\Http\Controllers\CrudController;
use App\Models\Article;
use Illuminate\Http\Request;

/**
 * Ejemplo de controlador extendiendo CrudController
 * 
 * Este controlador hereda toda la funcionalidad CRUD del CrudController base,
 * pero puedes sobrescribir métodos para personalizar el comportamiento.
 */
class ArticleController extends CrudController
{
    /**
     * Configuración básica del recurso
     */
    protected string $resource = 'articles';
    protected string $model = Article::class;
    protected string $viewPath = 'admin.articles';
    protected string $routeName = 'admin.articles';
    protected string $title = 'Artículos';
    protected int $perPage = 20;

    /**
     * Ejemplo: Personalizar el método index para añadir filtros
     */
    public function index()
    {
        $query = $this->model::query();
        
        // Filtrar por categoría si se proporciona
        if (request()->has('category_id')) {
            $query->where('category_id', request('category_id'));
        }
        
        // Filtrar por estado
        if (request()->has('is_active')) {
            $query->where('is_active', request('is_active'));
        }
        
        // Búsqueda por título
        if (request()->has('search')) {
            $search = request('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('title_en', 'LIKE', "%{$search}%");
            });
        }
        
        // Ordenar con opción desde request
        $orderBy = request('order_by', 'created_at');
        $orderDirection = request('order_direction', 'desc');
        
        $items = $query->orderBy($orderBy, $orderDirection)
            ->with('category', 'author') // Eager loading
            ->paginate($this->perPage);

        return view("{$this->viewPath}.index", $this->getViewData([
            'items' => $items,
            'breadcrumb' => $this->getBreadcrumbs(),
            'categories' => \App\Models\Category::all(), // Para el filtro
        ]));
    }

    /**
     * Ejemplo: Personalizar validación
     */
    protected function getValidationRules($item = null): array
    {
        $rules = parent::getValidationRules($item);
        
        // Añadir regla personalizada para el slug
        $rules['slug'] = [
            'required',
            'string',
            'max:255',
            'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
            'unique:articles,slug' . ($item ? ",{$item->id}" : ''),
        ];
        
        // Validar que el precio de descuento sea menor al precio normal
        if (isset($rules['discount_price'])) {
            $rules['discount_price'][] = 'lt:price';
        }
        
        return $rules;
    }

    /**
     * Ejemplo: Procesar datos antes de guardar
     */
    public function store(Request $request)
    {
        $validated = $this->validateRequest($request);
        
        // Procesar campos traducibles
        $translatableFields = $this->resourceConfig['translatable'] ?? [];
        if (!empty($translatableFields)) {
            $validated = array_merge(
                $validated,
                $this->processTranslatableFields($request->all(), $translatableFields)
            );
        }

        // Generar slug automáticamente
        $validated = $this->processSlug($validated);

        // Procesar imágenes
        $validated = $this->processImages($request, $validated);

        // Añadir el autor actual
        $validated['author_id'] = auth()->id();
        
        // Establecer published_at si is_active es true
        if ($validated['is_active'] ?? false) {
            $validated['published_at'] = $validated['published_at'] ?? now();
        }

        // Crear el registro
        $item = $this->model::create($validated);
        
        // Disparar evento personalizado (opcional)
        // event(new ArticleCreated($item));

        return redirect()
            ->route("{$this->routeName}.index")
            ->with('success', 'Artículo creado correctamente');
    }

    /**
     * Ejemplo: Personalizar el método update
     */
    public function update(Request $request, string $id)
    {
        $item = $this->model::findOrFail($id);
        
        // Verificar permisos (ejemplo)
        // if (!auth()->user()->can('update', $item)) {
        //     abort(403);
        // }
        
        $validated = $this->validateRequest($request, $item);
        
        // Procesar campos traducibles
        $translatableFields = $this->resourceConfig['translatable'] ?? [];
        if (!empty($translatableFields)) {
            $validated = array_merge(
                $validated,
                $this->processTranslatableFields($request->all(), $translatableFields)
            );
        }

        // Generar slug si ha cambiado el título
        $validated = $this->processSlug($validated, $item);

        // Procesar imágenes
        $validated = $this->processImages($request, $validated, $item);

        // Actualizar published_at si cambia el estado
        if (isset($validated['is_active']) && $validated['is_active'] && !$item->published_at) {
            $validated['published_at'] = now();
        }

        // Actualizar el registro
        $item->update($validated);

        return redirect()
            ->route("{$this->routeName}.index")
            ->with('success', 'Artículo actualizado correctamente');
    }

    /**
     * Ejemplo: Añadir método personalizado para duplicar un artículo
     */
    public function duplicate(string $id)
    {
        $original = $this->model::findOrFail($id);
        
        $duplicate = $original->replicate();
        $duplicate->title = $original->title . ' (Copia)';
        $duplicate->slug = null; // Se generará automáticamente
        $duplicate->is_active = false;
        $duplicate->published_at = null;
        $duplicate->save();

        return redirect()
            ->route("{$this->routeName}.edit", $duplicate)
            ->with('success', 'Artículo duplicado correctamente');
    }

    /**
     * Ejemplo: Método personalizado para cambiar el estado rápidamente
     */
    public function toggleStatus(string $id)
    {
        $item = $this->model::findOrFail($id);
        $item->is_active = !$item->is_active;
        
        if ($item->is_active && !$item->published_at) {
            $item->published_at = now();
        }
        
        $item->save();

        return back()->with('success', 'Estado actualizado correctamente');
    }
}
