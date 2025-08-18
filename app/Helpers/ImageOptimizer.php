<?php

namespace App\Helpers;

class ImageOptimizer
{
    /**
     * Render an optimized image with lazy loading and caching
     */
    public static function render($src, $alt = '', $classes = '', $width = null, $height = null, $priority = false)
    {
        // Parse the expression
        $params = self::parseExpression(func_get_args());
        
        $src = $params['src'] ?? '';
        $alt = $params['alt'] ?? '';
        $classes = $params['classes'] ?? '';
        $width = $params['width'] ?? null;
        $height = $params['height'] ?? null;
        $priority = $params['priority'] ?? false;
        
        // Generate cache-busting parameter
        $cacheBuster = self::getCacheBuster($src);
        
        // Build the optimized image HTML
        $html = '<img ';
        
        // Add src with cache buster
        $html .= 'src="' . $src . '?' . $cacheBuster . '" ';
        
        // Add lazy loading (unless priority is true)
        if (!$priority) {
            $html .= 'loading="lazy" ';
        }
        
        // Add decoding for better performance
        $html .= 'decoding="async" ';
        
        // Add fetchpriority for critical images
        if ($priority) {
            $html .= 'fetchpriority="high" ';
        }
        
        // Add alt text
        if ($alt) {
            $html .= 'alt="' . htmlspecialchars($alt) . '" ';
        }
        
        // Add classes
        if ($classes) {
            $html .= 'class="' . $classes . '" ';
        }
        
        // Add width and height if provided
        if ($width) {
            $html .= 'width="' . $width . '" ';
        }
        if ($height) {
            $html .= 'height="' . $height . '" ';
        }
        
        // Add data attributes for progressive loading
        $html .= 'data-src="' . $src . '?' . $cacheBuster . '" ';
        $html .= 'data-srcset="' . $src . '?' . $cacheBuster . ' 1x" ';
        
        $html .= '/>';
        
        return $html;
    }
    
    /**
     * Parse the expression passed to the directive
     */
    private static function parseExpression($args)
    {
        $params = [];
        
        if (isset($args[0])) {
            $params['src'] = trim($args[0], '"\'');
        }
        if (isset($args[1])) {
            $params['alt'] = trim($args[1], '"\'');
        }
        if (isset($args[2])) {
            $params['classes'] = trim($args[2], '"\'');
        }
        if (isset($args[3])) {
            $params['width'] = $args[3];
        }
        if (isset($args[4])) {
            $params['height'] = $args[4];
        }
        if (isset($args[5])) {
            $params['priority'] = $args[5];
        }
        
        return $params;
    }
    
    /**
     * Generate a cache buster based on file modification time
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
     * Generate responsive image srcset
     */
    public static function generateSrcSet($src, $sizes = [])
    {
        $srcset = [];
        
        foreach ($sizes as $width => $multiplier) {
            $srcset[] = $src . ' ' . $multiplier . 'x';
        }
        
        return implode(', ', $srcset);
    }
}
