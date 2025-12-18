<?php

namespace App\Traits;

use Illuminate\Support\Facades\App;

trait HasTranslations
{
    /**
     * Get translated attribute value
     *
     * @param string $attribute
     * @param string|null $locale
     * @return mixed
     */
    public function getTranslated(string $attribute, ?string $locale = null): mixed
    {
        $locale = $locale ?? App::getLocale();
        $translationColumn = $attribute . '_translations';
        
        // Check if translation column exists
        if (!isset($this->attributes[$translationColumn])) {
            // Fallback to original attribute if translation column not defined
            return $this->getAttribute($attribute);
        }
        
        $translations = $this->getAttribute($translationColumn);
        
        // If translations is null or empty, return original attribute
        if (empty($translations)) {
            return $this->getAttribute($attribute);
        }
        
        // If translations is a string (JSON), decode it
        if (is_string($translations)) {
            $translations = json_decode($translations, true);
        }
        
        // Return translated value or fallback to default locale (ms) or original attribute
        return $translations[$locale] ?? $translations[config('app.locale')] ?? $this->getAttribute($attribute);
    }
    
    /**
     * Get attribute with automatic translation
     *
     * @param string $key
     * @return mixed
     */
    public function getAttribute($key)
    {
        $translatableAttributes = $this->getTranslatableAttributes();
        
        if (in_array($key, $translatableAttributes)) {
            $translationColumn = $key . '_translations';
            
            // If translation column exists and has data
            if (isset($this->attributes[$translationColumn])) {
                $locale = App::getLocale();
                $translations = parent::getAttribute($translationColumn);
                
                if (!empty($translations)) {
                    if (is_string($translations)) {
                        $translations = json_decode($translations, true);
                    }
                    
                    if (is_array($translations) && isset($translations[$locale])) {
                        return $translations[$locale];
                    }
                    
                    // Fallback to default locale (ms) if current locale not available
                    if (is_array($translations) && isset($translations[config('app.locale')])) {
                        return $translations[config('app.locale')];
                    }
                }
            }
        }
        
        return parent::getAttribute($key);
    }
    
    /**
     * Get list of translatable attributes
     * Override this method in your model
     *
     * @return array
     */
    protected function getTranslatableAttributes(): array
    {
        return [];
    }
}

