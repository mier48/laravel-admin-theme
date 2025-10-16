<?php

namespace Mier48\LaravelAdminTheme\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

abstract class CrudController extends AdminController
{
    /**
     * Items por página.
     */
    protected int $perPage = 15;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = $this->model::query();
        
        // Aplicar ordenamiento por defecto
        $orderBy = $this->resourceConfig['order_by'] ?? 'created_at';
        $orderDirection = $this->resourceConfig['order_direction'] ?? 'desc';
        
        $items = $query->orderBy($orderBy, $orderDirection)
            ->paginate($this->perPage);

        return view("{$this->viewPath}.index", $this->getViewData([
            'items' => $items,
            'breadcrumb' => $this->getBreadcrumbs(),
            'creatable' => $this->resourceConfig['creatable'] ?? true,
        ]));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("{$this->viewPath}.create", $this->getViewData([
            'breadcrumb' => $this->getBreadcrumbs([
                ['title' => 'Crear', 'url' => null]
            ]),
        ]));
    }

    /**
     * Store a newly created resource in storage.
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

        // Generar slug si existe y no está definido
        $validated = $this->processSlug($validated);

        // Procesar imágenes
        $validated = $this->processImages($request, $validated);

        // Crear el registro
        $item = $this->model::create($validated);

        return redirect()
            ->route("{$this->routeName}.index")
            ->with('success', ($this->resourceConfig['singular'] ?? 'Registro') . ' creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = $this->model::findOrFail($id);

        return view("{$this->viewPath}.show", $this->getViewData([
            'item' => $item,
            'breadcrumb' => $this->getBreadcrumbs([
                ['title' => 'Ver', 'url' => null]
            ]),
        ]));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = $this->model::findOrFail($id);

        $viewData = [
            'item' => $item,
            'breadcrumb' => $this->getBreadcrumbs([
                ['title' => 'Editar', 'url' => null]
            ]),
        ];

        // Check if resource has content blocks
        if ($this->hasContentBlocks()) {
            $viewData['hasContentBlocks'] = true;
            $viewData['contentBlocks'] = $this->getContentBlocks($item);
            $viewData['contentBlockSections'] = $this->resourceConfig['content_block_sections'] ?? [];
        }

        return view("{$this->viewPath}.edit", $this->getViewData($viewData));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = $this->model::findOrFail($id);
        
        $validated = $this->validateRequest($request, $item);
        
        // Procesar campos traducibles
        $translatableFields = $this->resourceConfig['translatable'] ?? [];
        if (!empty($translatableFields)) {
            $validated = array_merge(
                $validated,
                $this->processTranslatableFields($request->all(), $translatableFields)
            );
        }

        // Generar slug si existe y ha cambiado
        $validated = $this->processSlug($validated, $item);

        // Procesar imágenes
        $validated = $this->processImages($request, $validated, $item);

        // Actualizar el registro
        $item->update($validated);

        // Update content blocks if resource has them
        if ($this->hasContentBlocks()) {
            $this->updateContentBlocks($request, $item);
        }

        return redirect()
            ->route("{$this->routeName}.index")
            ->with('success', ($this->resourceConfig['singular'] ?? 'Registro') . ' actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = $this->model::findOrFail($id);
        
        // Eliminar imágenes asociadas
        $this->deleteImages($item);
        
        $item->delete();

        return redirect()
            ->route("{$this->routeName}.index")
            ->with('success', ($this->resourceConfig['singular'] ?? 'Registro') . ' eliminado correctamente');
    }

    /**
     * Validar el request según la configuración del recurso.
     */
    protected function validateRequest(Request $request, $item = null): array
    {
        $rules = $this->getValidationRules($item);
        return $request->validate($rules);
    }

    /**
     * Obtener reglas de validación.
     */
    protected function getValidationRules($item = null): array
    {
        $rules = [];
        $fields = $this->resourceConfig['fields'] ?? [];
        $languages = admin_languages();
        $defaultLanguage = admin_default_language();

        foreach ($fields as $fieldName => $fieldConfig) {
            $fieldRules = [];

            // Requerido
            if ($fieldConfig['required'] ?? false) {
                $fieldRules[] = 'required';
            } else {
                $fieldRules[] = 'nullable';
            }

            // Tipo de campo
            switch ($fieldConfig['type'] ?? 'text') {
                case 'text':
                case 'slug':
                    $fieldRules[] = 'string';
                    $fieldRules[] = 'max:' . ($fieldConfig['max'] ?? 255);
                    break;
                case 'email':
                    $fieldRules[] = 'email';
                    break;
                case 'number':
                case 'integer':
                    $fieldRules[] = 'integer';
                    break;
                case 'decimal':
                    $fieldRules[] = 'numeric';
                    break;
                case 'boolean':
                    $fieldRules[] = 'boolean';
                    break;
                case 'date':
                    $fieldRules[] = 'date';
                    break;
                case 'image':
                    $fieldRules[] = 'image';
                    $fieldRules[] = 'max:' . ($fieldConfig['max_size'] ?? 5120);
                    break;
                case 'file':
                    $fieldRules[] = 'file';
                    $fieldRules[] = 'max:' . ($fieldConfig['max_size'] ?? 10240);
                    break;
            }

            // Único
            if ($fieldConfig['unique'] ?? false) {
                $uniqueRule = 'unique:' . (new $this->model)->getTable() . ',' . $fieldName;
                if ($item) {
                    $uniqueRule .= ',' . $item->id;
                }
                $fieldRules[] = $uniqueRule;
            }

            $rules[$fieldName] = implode('|', $fieldRules);

            // Campos traducibles
            if (in_array($fieldName, $this->resourceConfig['translatable'] ?? [])) {
                foreach ($languages as $code => $config) {
                    if ($code === $defaultLanguage) {
                        continue;
                    }

                    $translatedFieldName = "{$fieldName}_{$code}";
                    $translatedRules = array_filter($fieldRules, function($rule) {
                        return !str_starts_with($rule, 'required') && !str_starts_with($rule, 'unique');
                    });
                    $translatedRules = array_merge(['nullable'], $translatedRules);
                    $rules[$translatedFieldName] = implode('|', $translatedRules);
                }
            }
        }

        return $rules;
    }

    /**
     * Procesar slug.
     */
    protected function processSlug(array $validated, $item = null): array
    {
        $fields = $this->resourceConfig['fields'] ?? [];
        
        foreach ($fields as $fieldName => $fieldConfig) {
            if (($fieldConfig['type'] ?? '') === 'slug') {
                if (empty($validated[$fieldName]) && isset($fieldConfig['from'])) {
                    $fromField = $fieldConfig['from'];
                    if (isset($validated[$fromField])) {
                        $validated[$fieldName] = $this->generateUniqueSlug(
                            $validated[$fromField],
                            $item?->id,
                            $fieldName
                        );
                    }
                }

                // Procesar slugs traducidos
                if (in_array($fieldName, $this->resourceConfig['translatable'] ?? [])) {
                    $languages = admin_languages();
                    $defaultLanguage = admin_default_language();
                    
                    foreach ($languages as $code => $config) {
                        if ($code === $defaultLanguage) {
                            continue;
                        }

                        $translatedFieldName = "{$fieldName}_{$code}";
                        $translatedFromField = "{$fieldConfig['from']}_{$code}";
                        
                        if (empty($validated[$translatedFieldName]) && isset($validated[$translatedFromField])) {
                            $validated[$translatedFieldName] = $this->generateUniqueSlug(
                                $validated[$translatedFromField],
                                $item?->id,
                                $translatedFieldName
                            );
                        }
                    }
                }
            }
        }

        return $validated;
    }

    /**
     * Procesar imágenes.
     */
    protected function processImages(Request $request, array $validated, $item = null): array
    {
        $fields = $this->resourceConfig['fields'] ?? [];
        
        foreach ($fields as $fieldName => $fieldConfig) {
            if (in_array($fieldConfig['type'] ?? '', ['image', 'file'])) {
                if ($request->hasFile($fieldName)) {
                    // Eliminar imagen anterior si existe
                    if ($item && $item->{$fieldName}) {
                        Storage::disk($fieldConfig['disk'] ?? 'public')
                            ->delete($item->{$fieldName});
                    }

                    // Guardar nueva imagen
                    $path = $request->file($fieldName)->store(
                        $fieldConfig['path'] ?? $this->resource,
                        $fieldConfig['disk'] ?? 'public'
                    );

                    $validated[$fieldName] = $path;

                    // Redimensionar si es imagen y está configurado
                    if ($fieldConfig['type'] === 'image' && ($fieldConfig['resize'] ?? true)) {
                        $this->resizeImage($path, $fieldConfig);
                    }
                }
            }
        }

        return $validated;
    }

    /**
     * Redimensionar imagen.
     */
    protected function resizeImage(string $path, array $config): void
    {
        if (!admin_config('files.image_resize.enabled', true)) {
            return;
        }

        $disk = $config['disk'] ?? 'public';
        $fullPath = Storage::disk($disk)->path($path);

        if (!file_exists($fullPath)) {
            return;
        }

        $manager = new \Intervention\Image\ImageManager(
            new \Intervention\Image\Drivers\Gd\Driver()
        );

        $image = $manager->read($fullPath);
        
        $maxWidth = $config['max_width'] ?? admin_config('files.image_resize.max_width', 1920);
        $maxHeight = $config['max_height'] ?? admin_config('files.image_resize.max_height', 1920);
        
        $image->scaleDown($maxWidth, $maxHeight);
        
        $quality = $config['quality'] ?? admin_config('files.image_resize.quality', 85);
        $image->save($fullPath, quality: $quality);
    }

    /**
     * Eliminar imágenes de un item.
     */
    protected function deleteImages($item): void
    {
        $fields = $this->resourceConfig['fields'] ?? [];
        
        foreach ($fields as $fieldName => $fieldConfig) {
            if (in_array($fieldConfig['type'] ?? '', ['image', 'file'])) {
                if ($item->{$fieldName}) {
                    Storage::disk($fieldConfig['disk'] ?? 'public')
                        ->delete($item->{$fieldName});
                }
            }
        }
    }

    /**
     * Check if resource has content blocks enabled
     */
    protected function hasContentBlocks(): bool
    {
        return ($this->resourceConfig['has_content_blocks'] ?? false) && admin_config('content_blocks.enabled', true);
    }

    /**
     * Get content blocks for an item
     */
    protected function getContentBlocks($item)
    {
        if (!$this->hasContentBlocks()) {
            return collect();
        }

        $contentBlockModel = admin_config('content_blocks.model', \Mier48\LaravelAdminTheme\Models\ContentBlock::class);
        $pageIdentifier = $item->slug ?? $this->resource;

        return $contentBlockModel::getByPage($pageIdentifier, false);
    }

    /**
     * Update content blocks from request
     */
    protected function updateContentBlocks(Request $request, $item): void
    {
        if (!$this->hasContentBlocks()) {
            return;
        }

        $contentBlockModel = admin_config('content_blocks.model', \Mier48\LaravelAdminTheme\Models\ContentBlock::class);
        $pageIdentifier = $item->slug ?? $this->resource;
        
        $blocks = $contentBlockModel::getByPage($pageIdentifier, false);
        $languages = admin_languages();
        $defaultLanguage = admin_default_language();

        foreach ($blocks as $block) {
            $blockId = $block->id;
            
            // Update content for each language
            foreach ($languages as $code => $lang) {
                $suffix = $code === $defaultLanguage ? '' : '_' . $code;
                
                if ($request->has("content_block_{$blockId}_title{$suffix}")) {
                    $block->{"title{$suffix}"} = $request->input("content_block_{$blockId}_title{$suffix}");
                }
                
                if ($request->has("content_block_{$blockId}_content{$suffix}")) {
                    $block->{"content{$suffix}"} = $request->input("content_block_{$blockId}_content{$suffix}");
                }
            }
            
            // Update active status
            $block->active = $request->has("content_block_{$blockId}_active");
            
            // Handle image upload
            if ($request->hasFile("content_block_{$blockId}_image")) {
                $block->image = $this->processContentBlockImage($request->file("content_block_{$blockId}_image"), $block);
            }
            
            $block->save();
        }
    }

    /**
     * Process content block image upload
     */
    protected function processContentBlockImage($file, $block): string
    {
        $config = admin_config('content_blocks.image');
        $disk = $config['disk'] ?? 'public';
        $path = $config['path'] ?? 'content-blocks';

        // Delete old image if exists
        if ($block->image) {
            Storage::disk($disk)->delete($block->image);
        }
        if ($block->thumbnail) {
            Storage::disk($disk)->delete($block->thumbnail);
        }

        // Store new image
        $imagePath = $file->store($path, $disk);

        // Create thumbnail
        $this->createContentBlockThumbnail($imagePath, $config);

        return $imagePath;
    }

    /**
     * Create thumbnail for content block image
     */
    protected function createContentBlockThumbnail(string $imagePath, array $config): void
    {
        $disk = $config['disk'] ?? 'public';
        $thumbnailPath = $config['thumbnail_path'] ?? 'content-blocks/thumbnails';
        $fullPath = Storage::disk($disk)->path($imagePath);

        if (!file_exists($fullPath)) {
            return;
        }

        $manager = new \Intervention\Image\ImageManager(
            new \Intervention\Image\Drivers\Gd\Driver()
        );

        $image = $manager->read($fullPath);
        
        $thumbWidth = $config['thumbnail_width'] ?? 300;
        $thumbHeight = $config['thumbnail_height'] ?? 300;
        
        $image->scaleDown($thumbWidth, $thumbHeight);
        
        $filename = basename($imagePath);
        $thumbnailFullPath = Storage::disk($disk)->path($thumbnailPath . '/thumb_' . $filename);
        
        // Create directory if it doesn't exist
        $dir = dirname($thumbnailFullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        $image->save($thumbnailFullPath, quality: 85);
    }
}
