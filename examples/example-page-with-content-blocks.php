<?php

/**
 * Ejemplo completo: Página con Content Blocks
 * 
 * Este ejemplo muestra cómo configurar una página que:
 * - Solo puede ser editada (no creada/eliminada)
 * - Tiene 3 tabs: Configuración General, SEO y Contenido
 * - Usa content blocks para gestionar el contenido por bloques
 */

// ============================================================================
// 1. CONFIGURACIÓN EN config/admin-theme.php
// ============================================================================

return [
    'resources' => [
        'pages' => [
            'model' => \App\Models\Page::class,
            'icon' => 'bi-file-text',
            'label' => 'Páginas',
            'singular' => 'Página',
            
            // Solo permite editar, NO crear nuevas páginas
            'creatable' => false,
            
            // Habilita el sistema de content blocks
            'has_content_blocks' => true,
            
            // Define las secciones de content blocks disponibles
            'content_block_sections' => [
                'hero' => 'Banner Principal',
                'intro' => 'Introducción',
                'features' => 'Características',
                'gallery' => 'Galería',
                'testimonials' => 'Testimonios',
                'cta' => 'Llamada a la Acción',
            ],
            
            // Campos traducibles
            'translatable' => ['title', 'meta_title', 'meta_description'],
            
            // Campos normales de la página
            'fields' => [
                'title' => [
                    'type' => 'text',
                    'required' => true,
                    'label' => 'Título',
                ],
                'slug' => [
                    'type' => 'slug',
                    'from' => 'title',
                    'unique' => true,
                ],
                'is_active' => [
                    'type' => 'boolean',
                    'default' => true,
                    'label' => 'Activa',
                ],
                'meta_title' => [
                    'type' => 'text',
                    'max' => 60,
                ],
                'meta_description' => [
                    'type' => 'textarea',
                    'max' => 160,
                ],
                'meta_keywords' => [
                    'type' => 'text',
                ],
            ],
            'order' => 1,
        ],
    ],
];

// ============================================================================
// 2. MODELO: app/Models/Page.php
// ============================================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mier48\LaravelAdminTheme\Traits\HasTranslations;

class Page extends Model
{
    use SoftDeletes, HasTranslations;

    protected $fillable = [
        'title',
        'title_en',
        'slug',
        'slug_en',
        'is_active',
        'meta_title',
        'meta_title_en',
        'meta_description',
        'meta_description_en',
        'meta_keywords',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $translatable = [
        'title',
        'meta_title',
        'meta_description',
    ];

    /**
     * Get content blocks for this page
     */
    public function contentBlocks()
    {
        return $this->hasMany(\Mier48\LaravelAdminTheme\Models\ContentBlock::class, 'page', 'slug')
            ->ordered();
    }

    /**
     * Get active content blocks grouped by section
     */
    public function getContentBlocksBySection()
    {
        return $this->contentBlocks()
            ->active()
            ->get()
            ->groupBy('section');
    }
}

// ============================================================================
// 3. MIGRACIÓN: database/migrations/xxxx_create_pages_table.php
// ============================================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            
            // Campos básicos
            $table->string('title');
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);
            
            // Campos traducidos
            $table->string('title_en')->nullable();
            $table->string('slug_en')->unique()->nullable();
            
            // Campos SEO
            $table->string('meta_title', 60)->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            
            // Campos SEO traducidos
            $table->string('meta_title_en', 60)->nullable();
            $table->text('meta_description_en')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['is_active', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};

// ============================================================================
// 4. SEEDER: Crear páginas iniciales con content blocks
// ============================================================================

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;
use Mier48\LaravelAdminTheme\Models\ContentBlock;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        // Crear página de inicio
        $homePage = Page::create([
            'title' => 'Inicio',
            'title_en' => 'Home',
            'slug' => 'home',
            'slug_en' => 'home',
            'is_active' => true,
            'meta_title' => 'Bienvenido a nuestro sitio',
            'meta_title_en' => 'Welcome to our site',
            'meta_description' => 'Descripción de la página de inicio',
            'meta_description_en' => 'Home page description',
        ]);

        // Crear content blocks para la página de inicio
        $blocks = [
            // Hero section
            [
                'page' => 'home',
                'section' => 'hero',
                'identifier' => 'main_title',
                'type' => 'text',
                'title' => 'Título Principal',
                'title_en' => 'Main Title',
                'content' => 'Bienvenido a nuestro sitio web',
                'content_en' => 'Welcome to our website',
                'order' => 1,
                'active' => true,
            ],
            [
                'page' => 'home',
                'section' => 'hero',
                'identifier' => 'main_image',
                'type' => 'image',
                'title' => 'Imagen de fondo',
                'title_en' => 'Background image',
                'order' => 2,
                'active' => true,
            ],
            
            // Intro section
            [
                'page' => 'home',
                'section' => 'intro',
                'identifier' => 'intro_title',
                'type' => 'text',
                'title' => '¿Quiénes somos?',
                'title_en' => 'Who we are?',
                'content' => 'Título de la sección de introducción',
                'content_en' => 'Introduction section title',
                'order' => 1,
                'active' => true,
            ],
            [
                'page' => 'home',
                'section' => 'intro',
                'identifier' => 'intro_text',
                'type' => 'wysiwyg',
                'title' => 'Texto de introducción',
                'title_en' => 'Introduction text',
                'content' => '<p>Somos una empresa dedicada a...</p>',
                'content_en' => '<p>We are a company dedicated to...</p>',
                'order' => 2,
                'active' => true,
            ],
            
            // Features section
            [
                'page' => 'home',
                'section' => 'features',
                'identifier' => 'feature_1_title',
                'type' => 'text',
                'title' => 'Característica 1',
                'title_en' => 'Feature 1',
                'content' => 'Calidad',
                'content_en' => 'Quality',
                'order' => 1,
                'active' => true,
            ],
            [
                'page' => 'home',
                'section' => 'features',
                'identifier' => 'feature_1_text',
                'type' => 'textarea',
                'title' => 'Descripción característica 1',
                'title_en' => 'Feature 1 description',
                'content' => 'Ofrecemos productos de la más alta calidad',
                'content_en' => 'We offer the highest quality products',
                'order' => 2,
                'active' => true,
            ],
        ];

        foreach ($blocks as $blockData) {
            ContentBlock::create($blockData);
        }
    }
}

// ============================================================================
// 5. CONTROLADOR: app/Http/Controllers/Admin/PageController.php
// ============================================================================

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

    /**
     * Deshabilitar el método create si creatable = false
     */
    public function create()
    {
        if (!($this->resourceConfig['creatable'] ?? true)) {
            abort(404);
        }

        return parent::create();
    }

    /**
     * Deshabilitar el método store si creatable = false
     */
    public function store(Request $request)
    {
        if (!($this->resourceConfig['creatable'] ?? true)) {
            abort(404);
        }

        return parent::store($request);
    }
}

// ============================================================================
// 6. VISTA: resources/views/admin/pages/edit.blade.php
// ============================================================================

@extends('admin-theme::crud.edit-tabs')

@section('extra-content')
    {{-- Cualquier contenido adicional que quieras mostrar --}}
@endsection

// ============================================================================
// 7. VISTA: resources/views/admin/pages/index.blade.php
// ============================================================================

@extends('admin-theme::layouts.master')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">{{ $title }}</h4>
                    {{-- Solo muestra el botón crear si creatable es true --}}
                    @if($creatable ?? true)
                    <a href="{{ route($routeName . '.create') }}" class="btn btn-primary">
                        <i class="ri-add-line me-1"></i> Crear Nueva
                    </a>
                    @endif
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Slug</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->title }}</td>
                                <td>{{ $item->slug }}</td>
                                <td>
                                    <span class="badge bg-{{ $item->is_active ? 'success' : 'danger' }}">
                                        {{ $item->is_active ? 'Activa' : 'Inactiva' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route($routeName . '.edit', $item) }}" class="btn btn-sm btn-primary">
                                        <i class="ri-edit-line"></i> Editar
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    {{ $items->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

// ============================================================================
// 8. USO EN FRONTEND: Mostrar content blocks en la vista
// ============================================================================

// En tu controlador frontend:
public function home()
{
    $page = Page::where('slug', 'home')->where('is_active', true)->firstOrFail();
    $contentBlocks = $page->getContentBlocksBySection();
    
    return view('frontend.home', compact('page', 'contentBlocks'));
}

// En tu vista frontend (resources/views/frontend/home.blade.php):
<section class="hero">
    @if(isset($contentBlocks['hero']))
        @foreach($contentBlocks['hero'] as $block)
            @if($block->identifier === 'main_title')
                <h1>{{ $block->getTranslated('title') }}</h1>
                <p>{{ $block->getTranslated('content') }}</p>
            @endif
            
            @if($block->identifier === 'main_image' && $block->image)
                <img src="{{ asset('storage/' . $block->image) }}" alt="{{ $block->getTranslated('title') }}">
            @endif
        @endforeach
    @endif
</section>

<section class="intro">
    @if(isset($contentBlocks['intro']))
        @foreach($contentBlocks['intro'] as $block)
            @if($block->identifier === 'intro_title')
                <h2>{{ $block->getTranslated('content') }}</h2>
            @endif
            
            @if($block->identifier === 'intro_text')
                <div class="content">
                    {!! $block->getTranslated('content') !!}
                </div>
            @endif
        @endforeach
    @endif
</section>

// ============================================================================
// 9. COMANDOS ARTISAN ÚTILES
// ============================================================================

// Crear usuario admin
php artisan admin-theme:make-user --name="Admin" --email="admin@example.com" --password="password123"

// Ejecutar migraciones
php artisan migrate

// Ejecutar seeders
php artisan db:seed --class=PageSeeder

// Publicar assets
php artisan vendor:publish --tag=admin-theme-assets --force
