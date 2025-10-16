<?php

namespace Mier48\LaravelAdminTheme\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mier48\LaravelAdminTheme\Traits\HasTranslations;

class ContentBlock extends Model
{
    use SoftDeletes, HasTranslations;

    protected $fillable = [
        'page',
        'section',
        'identifier',
        'type',
        'title',
        'content',
        'image',
        'thumbnail',
        'order',
        'active',
        'meta',
    ];

    protected $casts = [
        'active' => 'boolean',
        'order' => 'integer',
        'meta' => 'array',
    ];

    protected $translatable = [
        'title',
        'content',
    ];

    /**
     * Get content blocks by page
     */
    public static function getByPage(string $page, bool $activeOnly = true)
    {
        $query = static::where('page', $page);
        
        if ($activeOnly) {
            $query->where('active', true);
        }
        
        return $query->orderBy('section')
                    ->orderBy('order')
                    ->get();
    }

    /**
     * Get content blocks by page and section
     */
    public static function getBySection(string $page, string $section, bool $activeOnly = true)
    {
        $query = static::where('page', $page)
                    ->where('section', $section);
        
        if ($activeOnly) {
            $query->where('active', true);
        }
        
        return $query->orderBy('order')->get();
    }

    /**
     * Get a specific content block
     */
    public static function getBlock(string $page, string $section, string $identifier, bool $activeOnly = true)
    {
        $query = static::where('page', $page)
                    ->where('section', $section)
                    ->where('identifier', $identifier);
        
        if ($activeOnly) {
            $query->where('active', true);
        }
        
        return $query->first();
    }

    /**
     * Get content blocks grouped by section
     */
    public static function getGroupedBySection(string $page, bool $activeOnly = true)
    {
        $blocks = static::getByPage($page, $activeOnly);
        
        return $blocks->groupBy('section');
    }

    /**
     * Get available block types
     */
    public static function getAvailableTypes(): array
    {
        return [
            'text' => 'Text',
            'textarea' => 'Text Area',
            'wysiwyg' => 'WYSIWYG Editor',
            'image' => 'Image',
            'html' => 'HTML',
            'video' => 'Video URL',
        ];
    }

    /**
     * Scope to filter by page
     */
    public function scopeForPage($query, string $page)
    {
        return $query->where('page', $page);
    }

    /**
     * Scope to filter active blocks
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope to order by section and order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('section')->orderBy('order');
    }
}
