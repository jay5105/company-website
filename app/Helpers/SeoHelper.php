<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

class SeoHelper
{
    public static function getCanonicalUrl()
    {
        $currentUrl = URL::current();
        
        // Remove query parameters for canonical URL
        $canonicalUrl = parse_url($currentUrl, PHP_URL_SCHEME) . '://' . 
                       parse_url($currentUrl, PHP_URL_HOST) . 
                       parse_url($currentUrl, PHP_URL_PATH);
        
        return $canonicalUrl;
    }
    
    public static function getStructuredData()
    {
        $routeName = Route::currentRouteName();
        $baseUrl = URL::to('/');
        
        // Organization Schema (for all pages)
        $organizationSchema = [
            "@context" => "https://schema.org",
            "@type" => "Organization",
            "name" => "Prince IT Solution",
            "url" => $baseUrl,
            "logo" => $baseUrl . "/assets/images/logo.webp",
            "description" => "Leading IT solutions company providing web development, mobile apps, UI/UX design, and digital marketing services.",
            "address" => [
                "@type" => "PostalAddress",
                "addressCountry" => "IN"
            ],
            "contactPoint" => [
                "@type" => "ContactPoint",
                "contactType" => "customer service",
                "availableLanguage" => "English"
            ],
            "sameAs" => [
                "https://www.linkedin.com/company/prince-it-solution",
                "https://www.facebook.com/princeitsolution"
            ]
        ];
        
        // Service Schema (for service pages)
        $serviceSchemas = [
            'services.web' => [
                "@context" => "https://schema.org",
                "@type" => "Service",
                "name" => "Web Development Services",
                "description" => "Professional web development services including custom websites, e-commerce solutions, and web applications.",
                "provider" => [
                    "@type" => "Organization",
                    "name" => "Prince IT Solution"
                ],
                "serviceType" => "Web Development",
                "areaServed" => "Worldwide"
            ],
            'services.app' => [
                "@context" => "https://schema.org",
                "@type" => "Service",
                "name" => "Mobile App Development",
                "description" => "Professional mobile app development services for iOS and Android platforms.",
                "provider" => [
                    "@type" => "Organization",
                    "name" => "Prince IT Solution"
                ],
                "serviceType" => "Mobile App Development",
                "areaServed" => "Worldwide"
            ],
            'services.uiux' => [
                "@context" => "https://schema.org",
                "@type" => "Service",
                "name" => "UI/UX Design Services",
                "description" => "Expert UI/UX design services creating intuitive and user-friendly interfaces.",
                "provider" => [
                    "@type" => "Organization",
                    "name" => "Prince IT Solution"
                ],
                "serviceType" => "UI/UX Design",
                "areaServed" => "Worldwide"
            ],
            'marketing' => [
                "@context" => "https://schema.org",
                "@type" => "Service",
                "name" => "Digital Marketing Services",
                "description" => "Comprehensive digital marketing services including SEO, SEM, and social media marketing.",
                "provider" => [
                    "@type" => "Organization",
                    "name" => "Prince IT Solution"
                ],
                "serviceType" => "Digital Marketing",
                "areaServed" => "Worldwide"
            ]
        ];
        
        // Blog Schema (for blog pages)
        $blogSchemas = [
            'blog' => [
                "@context" => "https://schema.org",
                "@type" => "Blog",
                "name" => "Prince IT Solution Blog",
                "description" => "Latest insights and news about IT solutions, software development, and technology trends.",
                "url" => $baseUrl . "/blogs",
                "publisher" => [
                    "@type" => "Organization",
                    "name" => "Prince IT Solution"
                ]
            ]
        ];
        
        // Contact Schema (for contact page)
        $contactSchema = [
            "@context" => "https://schema.org",
            "@type" => "ContactPage",
            "name" => "Contact Prince IT Solution",
            "description" => "Get in touch with Prince IT Solution for your IT consulting and software development needs.",
            "url" => $baseUrl . "/contact"
        ];
        
        // Breadcrumb Schema
        $breadcrumbSchema = self::getBreadcrumbSchema();
        
        $schemas = [$organizationSchema];
        
        // Add service schema if on service page
        if (isset($serviceSchemas[$routeName])) {
            $schemas[] = $serviceSchemas[$routeName];
        }
        
        // Add blog schema if on blog page
        if (isset($blogSchemas[$routeName])) {
            $schemas[] = $blogSchemas[$routeName];
        }
        
        // Add contact schema if on contact page
        if ($routeName === 'contact') {
            $schemas[] = $contactSchema;
        }
        
        // Add breadcrumb schema
        if ($breadcrumbSchema) {
            $schemas[] = $breadcrumbSchema;
        }
        
        return $schemas;
    }
    
    public static function getBreadcrumbSchema()
    {
        $routeName = Route::currentRouteName();
        $baseUrl = URL::to('/');
        
        $breadcrumbs = [
            'home' => [
                ["name" => "Home", "url" => $baseUrl]
            ],
            'about' => [
                ["name" => "Home", "url" => $baseUrl],
                ["name" => "About Us", "url" => $baseUrl . "/about"]
            ],
            'services.web' => [
                ["name" => "Home", "url" => $baseUrl],
                ["name" => "Web Development", "url" => $baseUrl . "/web/web-development"]
            ],
            'services.app' => [
                ["name" => "Home", "url" => $baseUrl],
                ["name" => "Mobile App Development", "url" => $baseUrl . "/app/mobile-app"]
            ],
            'services.uiux' => [
                ["name" => "Home", "url" => $baseUrl],
                ["name" => "UI/UX Design", "url" => $baseUrl . "/services/uiux-design"]
            ],
            'marketing' => [
                ["name" => "Home", "url" => $baseUrl],
                ["name" => "Digital Marketing", "url" => $baseUrl . "/digital-marketing"]
            ],
            'blog' => [
                ["name" => "Home", "url" => $baseUrl],
                ["name" => "Blog", "url" => $baseUrl . "/blogs"]
            ],
            'contact' => [
                ["name" => "Home", "url" => $baseUrl],
                ["name" => "Contact", "url" => $baseUrl . "/contact"]
            ]
        ];
        
        if (!isset($breadcrumbs[$routeName])) {
            return null;
        }
        
        $breadcrumbList = [
            "@context" => "https://schema.org",
            "@type" => "BreadcrumbList",
            "itemListElement" => []
        ];
        
        foreach ($breadcrumbs[$routeName] as $index => $item) {
            $breadcrumbList["itemListElement"][] = [
                "@type" => "ListItem",
                "position" => $index + 1,
                "name" => $item["name"],
                "item" => $item["url"]
            ];
        }
        
        return $breadcrumbList;
    }
    
    public static function getBlogStructuredData($blog)
    {
        $baseUrl = URL::to('/');
        
        return [
            "@context" => "https://schema.org",
            "@type" => "Article",
            "headline" => $blog->title,
            "description" => $blog->excerpt ?? substr(strip_tags($blog->content), 0, 160),
            "image" => $blog->featured_image ? URL::to($blog->featured_image) : $baseUrl . "/assets/images/logo.webp",
            "author" => [
                "@type" => "Organization",
                "name" => "Prince IT Solution"
            ],
            "publisher" => [
                "@type" => "Organization",
                "name" => "Prince IT Solution",
                "logo" => [
                    "@type" => "ImageObject",
                    "url" => $baseUrl . "/assets/images/logo.webp"
                ]
            ],
            "datePublished" => $blog->published_at,
            "dateModified" => $blog->updated_at,
            "mainEntityOfPage" => [
                "@type" => "WebPage",
                "@id" => URL::to("/blog/{$blog->slug}")
            ]
        ];
    }
}
