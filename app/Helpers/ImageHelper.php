<?php

namespace App\Helpers;

class ImageHelper
{
    /**
     * Generate an optimized image tag with lazy loading and caching
     */
    public static function optimized($src, $alt = '', $classes = '', $attributes = [])
    {
        // Generate cache buster
        $cacheBuster = self::getCacheBuster($src);
        
        // Build attributes
        $attr = [];
        $attr[] = 'src="' . $src . '?' . $cacheBuster . '"';
        $attr[] = 'alt="' . htmlspecialchars($alt) . '"';
        
        if ($classes) {
            $attr[] = 'class="' . $classes . '"';
        }
        
        // Add lazy loading by default
        if (!isset($attributes['loading'])) {
            $attr[] = 'loading="lazy"';
        }
        
        // Add decoding attribute
        if (!isset($attributes['decoding'])) {
            $attr[] = 'decoding="async"';
        }
        
        // Add custom attributes
        foreach ($attributes as $key => $value) {
            $attr[] = $key . '="' . htmlspecialchars($value) . '"';
        }
        
        return '<img ' . implode(' ', $attr) . '>';
    }
    
    /**
     * Generate cache buster based on file modification time
     */
    private static function getCacheBuster($src)
    {
        // Remove asset() wrapper if present
        $src = str_replace(['{{ asset(\'', '\') }}'], '', $src);
        $src = str_replace(['{{ asset("', '") }}'], '', $src);
        
        // Get the full path to the file
        $filePath = public_path($src);
        
        // If file exists, use its modification time as cache buster
        if (file_exists($filePath)) {
            return 'v=' . filemtime($filePath);
        }
        
        // Fallback to a timestamp
        return 'v=' . time();
    }
    
    /**
     * Generate a responsive image with srcset
     */
    public static function responsive($src, $alt = '', $classes = '', $sizes = [])
    {
        $cacheBuster = self::getCacheBuster($src);
        
        $attr = [];
        $attr[] = 'src="' . $src . '?' . $cacheBuster . '"';
        $attr[] = 'alt="' . htmlspecialchars($alt) . '"';
        $attr[] = 'loading="lazy"';
        $attr[] = 'decoding="async"';
        
        if ($classes) {
            $attr[] = 'class="' . $classes . '"';
        }
        
        // Add srcset if sizes provided
        if (!empty($sizes)) {
            $srcset = [];
            foreach ($sizes as $width => $multiplier) {
                $srcset[] = $src . '?' . $cacheBuster . ' ' . $multiplier . 'x';
            }
            $attr[] = 'srcset="' . implode(', ', $srcset) . '"';
        }
        
        return '<img ' . implode(' ', $attr) . '>';
    }
}
