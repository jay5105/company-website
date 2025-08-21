<?php

// Simple SEO Test Script
echo "🔍 SEO Implementation Test\n";
echo "========================\n\n";

// Test 1: Check if SeoHelper class exists
if (class_exists('App\Helpers\SeoHelper')) {
    echo "✅ SeoHelper class found\n";
} else {
    echo "❌ SeoHelper class not found\n";
}

// Test 2: Check if TitleHelper class exists
if (class_exists('App\Helpers\TitleHelper')) {
    echo "✅ TitleHelper class found\n";
} else {
    echo "❌ TitleHelper class not found\n";
}

// Test 3: Check if sitemap exists
if (file_exists('public/sitemap.xml')) {
    echo "✅ Sitemap.xml exists\n";
} else {
    echo "❌ Sitemap.xml not found\n";
}

// Test 4: Check if robots.txt exists
if (file_exists('public/robots.txt')) {
    echo "✅ Robots.txt exists\n";
    $robotsContent = file_get_contents('public/robots.txt');
    if (strpos($robotsContent, 'Sitemap:') !== false) {
        echo "✅ Robots.txt contains sitemap reference\n";
    } else {
        echo "❌ Robots.txt missing sitemap reference\n";
    }
} else {
    echo "❌ Robots.txt not found\n";
}

// Test 5: Check layout file for SEO elements
if (file_exists('resources/views/layouts/app.blade.php')) {
    $layoutContent = file_get_contents('resources/views/layouts/app.blade.php');
    
    $seoChecks = [
        'title' => strpos($layoutContent, '{{ $pageTitle') !== false,
        'description' => strpos($layoutContent, '{{ $pageDescription') !== false,
        'canonical' => strpos($layoutContent, 'rel="canonical"') !== false,
        'og_tags' => strpos($layoutContent, 'og:title') !== false,
        'twitter_cards' => strpos($layoutContent, 'twitter:card') !== false,
        'structured_data' => strpos($layoutContent, 'application/ld+json') !== false,
        'favicon' => strpos($layoutContent, 'favicon') !== false,
        'viewport' => strpos($layoutContent, 'viewport') !== false,
    ];
    
    foreach ($seoChecks as $element => $exists) {
        if ($exists) {
            echo "✅ {$element} found in layout\n";
        } else {
            echo "❌ {$element} missing from layout\n";
        }
    }
} else {
    echo "❌ Layout file not found\n";
}

echo "\n🎯 SEO Implementation Status:\n";
echo "============================\n";
echo "To verify SEO is working:\n";
echo "1. Visit: http://127.0.0.1:8000\n";
echo "2. Right-click → View Page Source\n";
echo "3. Look for the SEO elements listed above\n";
echo "4. Check different pages for dynamic titles\n";
echo "5. Use browser dev tools to inspect meta tags\n";
