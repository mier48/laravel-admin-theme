<?php

namespace Mier48\LaravelAdminTheme\Traits;

use Illuminate\Support\Str;

trait HasTranslations
{
    /**
     * Campos traducibles del modelo.
     * Debe ser definido en el modelo que use este trait.
     */
    protected array $translatable = [];

    /**
     * Obtener valor traducido de un campo según el idioma actual.
     */
    public function getTranslated(string $field): mixed
    {
        $locale = app()->getLocale();
        $defaultLocale = admin_default_language();
        
        // Si no es traducible, devolver el campo directamente
        if (!$this->isTranslatable($field)) {
            return $this->{$field} ?? null;
        }
        
        // Si es el idioma por defecto, devolver el campo sin sufijo
        if ($locale === $defaultLocale) {
            return $this->{$field} ?? null;
        }
        
        // Intentar obtener el campo traducido
        $translatedField = "{$field}_{$locale}";
        
        if (isset($this->{$translatedField}) && !empty($this->{$translatedField})) {
            return $this->{$translatedField};
        }
        
        // Fallback al campo por defecto
        return $this->{$field} ?? null;
    }

    /**
     * Verificar si un campo es traducible.
     */
    public function isTranslatable(string $field): bool
    {
        return in_array($field, $this->getTranslatableFields());
    }

    /**
     * Obtener todos los campos traducibles.
     */
    public function getTranslatableFields(): array
    {
        return $this->translatable ?? [];
    }

    /**
     * Obtener todos los valores traducidos para un campo en todos los idiomas.
     */
    public function getAllTranslations(string $field): array
    {
        $translations = [];
        $languages = admin_languages();
        
        foreach ($languages as $code => $config) {
            $translations[$code] = $this->getTranslatedFor($field, $code);
        }
        
        return $translations;
    }

    /**
     * Obtener valor traducido para un idioma específico.
     */
    public function getTranslatedFor(string $field, string $locale): mixed
    {
        $defaultLocale = admin_default_language();
        
        if (!$this->isTranslatable($field)) {
            return $this->{$field} ?? null;
        }
        
        if ($locale === $defaultLocale) {
            return $this->{$field} ?? null;
        }
        
        $translatedField = "{$field}_{$locale}";
        
        return $this->{$translatedField} ?? $this->{$field} ?? null;
    }

    /**
     * Establecer valor traducido para un campo en un idioma específico.
     */
    public function setTranslation(string $field, string $locale, mixed $value): self
    {
        $defaultLocale = admin_default_language();
        
        if (!$this->isTranslatable($field)) {
            $this->{$field} = $value;
            return $this;
        }
        
        if ($locale === $defaultLocale) {
            $this->{$field} = $value;
        } else {
            $translatedField = "{$field}_{$locale}";
            $this->{$translatedField} = $value;
        }
        
        return $this;
    }

    /**
     * Llenar campos traducibles desde un array de datos.
     */
    public function fillTranslations(array $data): self
    {
        $languages = admin_languages();
        
        foreach ($this->getTranslatableFields() as $field) {
            foreach ($languages as $code => $config) {
                $fieldName = $code === admin_default_language() 
                    ? $field 
                    : "{$field}_{$code}";
                
                if (isset($data[$fieldName])) {
                    $this->{$fieldName} = $data[$fieldName];
                }
            }
        }
        
        return $this;
    }

    /**
     * Accessor dinámico para campos traducidos.
     * Ejemplo: $model->translated_title devolverá el título en el idioma actual
     */
    public function __get($key)
    {
        if (Str::startsWith($key, 'translated_')) {
            $field = Str::after($key, 'translated_');
            return $this->getTranslated($field);
        }
        
        return parent::__get($key);
    }

    /**
     * Obtener el slug traducido según el idioma actual.
     */
    public function getTranslatedSlugAttribute(): ?string
    {
        return $this->getTranslated('slug');
    }

    /**
     * Obtener la URL del modelo en el idioma actual.
     */
    public function getLocalizedUrl(): ?string
    {
        $locale = app()->getLocale();
        $defaultLocale = admin_default_language();
        
        $slug = $this->getTranslatedFor('slug', $locale);
        
        if (!$slug) {
            return null;
        }
        
        // Si es el idioma por defecto, no agregar prefijo
        if ($locale === $defaultLocale) {
            return url($slug);
        }
        
        return url("{$locale}/{$slug}");
    }
}
