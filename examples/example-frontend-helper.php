<?php

/**
 * Helper para acceder fácilmente a content blocks desde el frontend
 * 
 * Coloca este archivo en app/Helpers/ContentBlockHelper.php
 * y registra en composer.json:
 * 
 * "autoload": {
 *     "files": [
 *         "app/Helpers/ContentBlockHelper.php"
 *     ]
 * }
 */

use Mier48\LaravelAdminTheme\Models\ContentBlock;

if (!function_exists('content_block')) {
    /**
     * Get a specific content block
     *
     * @param string $page Page identifier (slug)
     * @param string $section Section name
     * @param string $identifier Block identifier
     * @param string|null $locale Language code (null for current locale)
     * @param mixed $default Default value if block not found
     * @return mixed
     */
    function content_block(string $page, string $section, string $identifier, ?string $locale = null, $default = '')
    {
        $locale = $locale ?? app()->getLocale();
        
        $block = ContentBlock::getBlock($page, $section, $identifier);
        
        if (!$block) {
            return $default;
        }
        
        return $block->getTranslated('content', $locale);
    }
}

if (!function_exists('content_block_title')) {
    /**
     * Get the title of a content block
     *
     * @param string $page
     * @param string $section
     * @param string $identifier
     * @param string|null $locale
     * @param mixed $default
     * @return mixed
     */
    function content_block_title(string $page, string $section, string $identifier, ?string $locale = null, $default = '')
    {
        $locale = $locale ?? app()->getLocale();
        
        $block = ContentBlock::getBlock($page, $section, $identifier);
        
        if (!$block) {
            return $default;
        }
        
        return $block->getTranslated('title', $locale);
    }
}

if (!function_exists('content_block_image')) {
    /**
     * Get the image URL of a content block
     *
     * @param string $page
     * @param string $section
     * @param string $identifier
     * @param bool $thumbnail Return thumbnail instead of full image
     * @param mixed $default
     * @return mixed
     */
    function content_block_image(string $page, string $section, string $identifier, bool $thumbnail = false, $default = '')
    {
        $block = ContentBlock::getBlock($page, $section, $identifier);
        
        if (!$block || !$block->image) {
            return $default;
        }
        
        $imagePath = $thumbnail && $block->thumbnail ? $block->thumbnail : $block->image;
        
        return asset('storage/' . $imagePath);
    }
}

if (!function_exists('content_blocks_section')) {
    /**
     * Get all content blocks from a section
     *
     * @param string $page
     * @param string $section
     * @return \Illuminate\Support\Collection
     */
    function content_blocks_section(string $page, string $section)
    {
        return ContentBlock::getBySection($page, $section);
    }
}

if (!function_exists('content_blocks_page')) {
    /**
     * Get all content blocks from a page grouped by section
     *
     * @param string $page
     * @return \Illuminate\Support\Collection
     */
    function content_blocks_page(string $page)
    {
        return ContentBlock::getGroupedBySection($page);
    }
}

// ============================================================================
// EJEMPLOS DE USO EN VISTAS BLADE
// ============================================================================

/*
// Ejemplo 1: Obtener un texto simple
<h1>{{ content_block('home', 'hero', 'main_title') }}</h1>

// Ejemplo 2: Obtener HTML (wysiwyg)
<div class="intro-content">
    {!! content_block('home', 'intro', 'description') !!}
</div>

// Ejemplo 3: Obtener una imagen
<img src="{{ content_block_image('home', 'hero', 'banner_image') }}" alt="Banner">

// Ejemplo 4: Obtener una imagen miniatura
<img src="{{ content_block_image('home', 'intro', 'team_photo', true) }}" alt="Team">

// Ejemplo 5: Obtener título y contenido
<div class="feature">
    <h3>{{ content_block_title('home', 'features', 'feature_1_title') }}</h3>
    <p>{{ content_block('home', 'features', 'feature_1_text') }}</p>
</div>

// Ejemplo 6: Iterar sobre todos los bloques de una sección
@foreach(content_blocks_section('home', 'features') as $block)
    <div class="feature-item">
        <h4>{{ $block->getTranslated('title') }}</h4>
        <p>{{ $block->getTranslated('content') }}</p>
    </div>
@endforeach

// Ejemplo 7: Trabajar con todas las secciones de una página
@php
    $contentBlocks = content_blocks_page('home');
@endphp

@if(isset($contentBlocks['hero']))
    <section class="hero">
        @foreach($contentBlocks['hero'] as $block)
            {{-- Renderizar bloques --}}
        @endforeach
    </section>
@endif

// Ejemplo 8: Con idioma específico
<h1>{{ content_block('home', 'hero', 'main_title', 'en') }}</h1>

// Ejemplo 9: Con valor por defecto
<p>{{ content_block('home', 'intro', 'optional_text', null, 'Texto por defecto') }}</p>

// Ejemplo 10: Verificar si existe antes de mostrar
@if(content_block('home', 'video', 'youtube_url'))
    <iframe src="{{ content_block('home', 'video', 'youtube_url') }}"></iframe>
@endif
*/

// ============================================================================
// COMPONENTE BLADE REUTILIZABLE
// ============================================================================

/*
// Crear: resources/views/components/content-block.blade.php

@props([
    'page',
    'section',
    'identifier',
    'type' => 'text',
    'class' => '',
    'tag' => 'div',
    'thumbnail' => false,
])

@php
    $block = \Mier48\LaravelAdminTheme\Models\ContentBlock::getBlock($page, $section, $identifier);
    if (!$block) return;
@endphp

@if($type === 'image' && $block->image)
    <img src="{{ asset('storage/' . ($thumbnail && $block->thumbnail ? $block->thumbnail : $block->image)) }}" 
         alt="{{ $block->getTranslated('title') }}"
         class="{{ $class }}"
         {{ $attributes }}>
@elseif($type === 'wysiwyg')
    <{!! $tag !!} class="{{ $class }}" {{ $attributes }}>
        {!! $block->getTranslated('content') !!}
    </{!! $tag !!}>
@else
    <{!! $tag !!} class="{{ $class }}" {{ $attributes }}>
        {{ $block->getTranslated('content') }}
    </{!! $tag !!}>
@endif

// USO DEL COMPONENTE:
<x-content-block page="home" section="hero" identifier="main_title" tag="h1" class="hero-title" />
<x-content-block page="home" section="intro" identifier="description" type="wysiwyg" class="intro-text" />
<x-content-block page="home" section="hero" identifier="banner" type="image" class="img-fluid" />
*/
