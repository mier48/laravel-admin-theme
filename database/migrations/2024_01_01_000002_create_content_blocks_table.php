<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('content_blocks', function (Blueprint $table) {
            $table->id();
            
            // Page and section identification
            $table->string('page', 50)->index();
            $table->string('section', 50)->index();
            $table->string('identifier', 100);
            
            // Block type
            $table->enum('type', ['text', 'textarea', 'wysiwyg', 'image', 'html', 'video'])->default('text');
            
            // Content in default language
            $table->string('title')->nullable();
            $table->text('content')->nullable();
            
            // Additional languages (add more as needed)
            $table->string('title_en')->nullable();
            $table->text('content_en')->nullable();
            
            // Media
            $table->string('image')->nullable();
            $table->string('thumbnail')->nullable();
            
            // Order and status
            $table->integer('order')->default(0);
            $table->boolean('active')->default(true);
            
            // Additional metadata (JSON)
            $table->json('meta')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Unique constraint
            $table->unique(['page', 'section', 'identifier'], 'unique_block');
            
            // Indexes for performance
            $table->index(['page', 'section', 'active']);
            $table->index(['page', 'active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_blocks');
    }
};
