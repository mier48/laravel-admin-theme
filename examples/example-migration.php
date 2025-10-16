<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ejemplo de migración para un recurso con múltiples idiomas
 * Este ejemplo muestra cómo crear una tabla con soporte para español e inglés
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            
            // Campos básicos en idioma por defecto (español)
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content')->nullable();
            
            // Campos traducidos al inglés
            $table->string('title_en')->nullable();
            $table->string('slug_en')->unique()->nullable();
            $table->text('excerpt_en')->nullable();
            $table->longText('content_en')->nullable();
            
            // Si tienes más idiomas, añade más columnas:
            // $table->string('title_fr')->nullable();
            // $table->string('slug_fr')->unique()->nullable();
            
            // Imágenes y archivos
            $table->string('featured_image')->nullable();
            
            // Relaciones
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            
            // Campos numéricos
            $table->integer('views')->default(0);
            $table->integer('order')->default(0);
            
            // Estados y flags
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('published_at')->nullable();
            
            // Campos SEO en español
            $table->string('meta_title', 60)->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            
            // Campos SEO en inglés
            $table->string('meta_title_en', 60)->nullable();
            $table->text('meta_description_en')->nullable();
            $table->string('meta_keywords_en')->nullable();
            
            // Timestamps estándar de Laravel
            $table->timestamps();
            $table->softDeletes();
            
            // Índices para mejorar el rendimiento
            $table->index('is_active');
            $table->index('is_featured');
            $table->index('published_at');
            $table->index('created_at');
            $table->index(['category_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
