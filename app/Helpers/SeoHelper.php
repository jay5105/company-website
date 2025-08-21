<?php

namespace App\Helpers;

class SeoHelper
{
    /**
     * Generate comprehensive SEO data for pages
     */
    public static function generateSeoData($page = 'home', $data = [])
    {
        $seoData = [
            'pageTitle' => self::getPageTitle($page, $data),
            'pageDescription' => self::getPageDescription($page, $data),
            'keywords' => self::getKeywords($page, $data),
            'canonicalUrl' => self::getCanonicalUrl($page, $data),
            'structuredData' => self::getStructuredData($page, $data),
            'ogImage' => self::getOgImage($page, $data),
            'twitterImage' => self::getTwitterImage($page, $data),
        ];

        return $seoData;
    }

    /**
     * Get optimized page titles
     */
    private static function getPageTitle($page, $data = [])
    {
        $titles = [
            'home' => 'Prince IT Solution - Leading Web & Mobile App Development Company | Custom Software Solutions',
            'about' => 'About Prince IT Solution - Expert IT Services & Digital Transformation Company',
            'services.web' => 'Web Development Services - Custom Website & Web Application Development',
            'services.app' => 'Mobile App Development - iOS & Android App Development Services',
            'services.uiux' => 'UI/UX Design Services - User Experience & Interface Design Solutions',
            'services.support' => 'IT Support & Maintenance Services - 24/7 Technical Support',
            'marketing' => 'Digital Marketing Services - SEO, PPC, Social Media Marketing',
            'cloud' => 'Cloud & DevOps Services - AWS, Azure, Google Cloud Solutions',
            'qa_testing' => 'QA Testing Services - Software Testing & Quality Assurance',
            'contact' => 'Contact Prince IT Solution - Get Free Consultation for IT Projects',
            'blog' => 'IT Blog - Latest Technology Trends & Development Insights',
            'blog.details' => isset($data['blog']) ? $data['blog']->title . ' - Prince IT Solution Blog' : 'Blog - Prince IT Solution',
        ];

        return $titles[$page] ?? 'Prince IT Solution - Professional IT Services & Solutions';
    }

    /**
     * Get optimized page descriptions
     */
    private static function getPageDescription($page, $data = [])
    {
        $descriptions = [
            'home' => 'Prince IT Solution offers comprehensive IT services including web development, mobile app development, UI/UX design, digital marketing, cloud solutions, and software testing. Get custom software solutions for your business.',
            'about' => 'Prince IT Solution is a leading IT company specializing in web development, mobile apps, digital marketing, and custom software solutions. Transform your business with our expert IT services.',
            'services.web' => 'Professional web development services including custom websites, e-commerce solutions, web applications, and CMS development. Expert Laravel, React, and Node.js development.',
            'services.app' => 'Mobile app development for iOS and Android platforms. Custom mobile applications, cross-platform development, and app maintenance services.',
            'services.uiux' => 'Professional UI/UX design services for websites and mobile apps. User-centered design, wireframing, prototyping, and usability testing.',
            'services.support' => 'Comprehensive IT support and maintenance services. 24/7 technical support, system monitoring, updates, and performance optimization.',
            'marketing' => 'Complete digital marketing services including SEO, PPC, social media marketing, content marketing, and email campaigns to grow your business.',
            'cloud' => 'Cloud computing and DevOps services. AWS, Azure, Google Cloud solutions, CI/CD pipelines, and infrastructure management.',
            'qa_testing' => 'Professional software testing and quality assurance services. Manual testing, automated testing, performance testing, and security testing.',
            'contact' => 'Contact Prince IT Solution for free consultation on your IT projects. Get expert advice on web development, mobile apps, and digital solutions.',
            'blog' => 'Stay updated with the latest technology trends, development insights, and IT industry news from Prince IT Solution experts.',
            'blog.details' => isset($data['blog']) ? substr(strip_tags($data['blog']->content), 0, 160) . '...' : 'Read our latest blog posts about technology and development.',
        ];

        return $descriptions[$page] ?? 'Prince IT Solution provides professional IT services including web development, mobile apps, digital marketing, and custom software solutions.';
    }

    /**
     * Get optimized keywords
     */
    private static function getKeywords($page, $data = [])
    {
        $baseKeywords = 'IT company, software development, web development, mobile app development, digital marketing, IT services, custom software, technology solutions';
        
        $pageKeywords = [
            'home' => 'IT company, software development company, web development services, mobile app development, digital marketing agency, custom software development, IT solutions provider, technology consulting',
            'about' => 'about IT company, software development company, web development agency, mobile app developers, IT services provider, technology solutions, digital transformation',
            'services.web' => 'web development, website development, web application development, e-commerce development, CMS development, Laravel development, React development, Node.js development',
            'services.app' => 'mobile app development, iOS app development, Android app development, cross-platform development, mobile application development, app development services',
            'services.uiux' => 'UI design, UX design, user interface design, user experience design, wireframing, prototyping, design services, web design',
            'services.support' => 'IT support, technical support, system maintenance, IT maintenance, 24/7 support, managed IT services, IT consulting',
            'marketing' => 'digital marketing, SEO services, PPC advertising, social media marketing, content marketing, email marketing, online marketing',
            'cloud' => 'cloud computing, DevOps services, AWS services, Azure services, Google Cloud, infrastructure management, CI/CD',
            'qa_testing' => 'software testing, QA testing, quality assurance, automated testing, manual testing, performance testing, security testing',
            'contact' => 'contact IT company, IT consultation, software development quote, web development services, mobile app development services',
            'blog' => 'IT blog, technology blog, software development blog, web development blog, tech insights, development tips',
        ];

        return $pageKeywords[$page] ?? $baseKeywords;
    }

    /**
     * Get canonical URL
     */
    private static function getCanonicalUrl($page, $data = [])
    {
        $baseUrl = 'https://princeitsolution.com';
        
        $urls = [
            'home' => $baseUrl,
            'about' => $baseUrl . '/about',
            'services.web' => $baseUrl . '/web/web-development',
            'services.app' => $baseUrl . '/app/mobile-app',
            'services.uiux' => $baseUrl . '/services/uiux-design',
            'services.support' => $baseUrl . '/services/support-maintenance',
            'marketing' => $baseUrl . '/digital-marketing',
            'cloud' => $baseUrl . '/cloud-devops',
            'qa_testing' => $baseUrl . '/testing-services',
            'contact' => $baseUrl . '/contact',
            'blog' => $baseUrl . '/blogs',
            'blog.details' => isset($data['blog']) ? $baseUrl . '/blog/' . $data['blog']->slug : $baseUrl . '/blogs',
        ];

        return $urls[$page] ?? $baseUrl;
    }

    /**
     * Get Open Graph image
     */
    private static function getOgImage($page, $data = [])
    {
        $baseImage = 'https://princeitsolution.com/assets/images/prince_it_solution.png';
        
        $images = [
            'home' => $baseImage,
            'about' => 'https://princeitsolution.com/assets/images/about_prince_it_solutions.webp',
            'services.web' => 'https://princeitsolution.com/assets/images/services/service-web-development.webp',
            'services.app' => 'https://princeitsolution.com/assets/images/services/service-mobile-app.webp',
            'services.uiux' => 'https://princeitsolution.com/assets/images/services/service-ui-ux-design.webp',
            'marketing' => 'https://princeitsolution.com/assets/images/services/service-digital-marketing.webp',
            'blog.details' => isset($data['blog']) && $data['blog']->featured_image 
                ? 'https://princeitsolution.com/uploads/blogs/' . $data['blog']->featured_image 
                : $baseImage,
        ];

        return $images[$page] ?? $baseImage;
    }

    /**
     * Get Twitter image
     */
    private static function getTwitterImage($page, $data = [])
    {
        return self::getOgImage($page, $data);
    }

    /**
     * Get structured data for pages
     */
    private static function getStructuredData($page, $data = [])
    {
        $structuredData = [];

        // Organization Schema
        $structuredData[] = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'Prince IT Solution',
            'url' => 'https://princeitsolution.com',
            'logo' => 'https://princeitsolution.com/assets/images/logo.webp',
            'description' => 'Professional IT services including web development, mobile app development, digital marketing, and custom software solutions.',
            'address' => [
                '@type' => 'PostalAddress',
                'addressCountry' => 'India'
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'customer service',
                'availableLanguage' => 'English'
            ],
            'sameAs' => [
                'https://www.linkedin.com/company/prince-it-solution',
                'https://www.facebook.com/princeitsolution',
                'https://twitter.com/princeitsolution'
            ]
        ];

        // Service Schema for service pages
        if (strpos($page, 'services.') === 0) {
            $serviceData = self::getServiceSchema($page);
            if ($serviceData) {
                $structuredData[] = $serviceData;
            }
        }

        // Article Schema for blog posts
        if ($page === 'blog.details' && isset($data['blog'])) {
            $structuredData[] = self::getArticleSchema($data['blog']);
        }

        // WebSite Schema
        $structuredData[] = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'Prince IT Solution',
            'url' => 'https://princeitsolution.com',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => 'https://princeitsolution.com/blogs?search={search_term_string}',
                'query-input' => 'required name=search_term_string'
            ]
        ];

        return $structuredData;
    }

    /**
     * Get service schema for specific services
     */
    private static function getServiceSchema($page)
    {
        $services = [
            'services.web' => [
                'name' => 'Web Development Services',
                'description' => 'Professional web development services including custom websites, e-commerce solutions, and web applications.',
                'provider' => 'Prince IT Solution',
                'areaServed' => 'Worldwide',
                'serviceType' => 'Web Development'
            ],
            'services.app' => [
                'name' => 'Mobile App Development Services',
                'description' => 'Mobile app development for iOS and Android platforms with custom solutions.',
                'provider' => 'Prince IT Solution',
                'areaServed' => 'Worldwide',
                'serviceType' => 'Mobile App Development'
            ],
            'services.uiux' => [
                'name' => 'UI/UX Design Services',
                'description' => 'Professional UI/UX design services for websites and mobile applications.',
                'provider' => 'Prince IT Solution',
                'areaServed' => 'Worldwide',
                'serviceType' => 'UI/UX Design'
            ],
            'services.support' => [
                'name' => 'IT Support & Maintenance Services',
                'description' => 'Comprehensive IT support and maintenance services with 24/7 availability.',
                'provider' => 'Prince IT Solution',
                'areaServed' => 'Worldwide',
                'serviceType' => 'IT Support'
            ],
            'marketing' => [
                'name' => 'Digital Marketing Services',
                'description' => 'Complete digital marketing services including SEO, PPC, and social media marketing.',
                'provider' => 'Prince IT Solution',
                'areaServed' => 'Worldwide',
                'serviceType' => 'Digital Marketing'
            ],
            'cloud' => [
                'name' => 'Cloud & DevOps Services',
                'description' => 'Cloud computing and DevOps services for modern application deployment.',
                'provider' => 'Prince IT Solution',
                'areaServed' => 'Worldwide',
                'serviceType' => 'Cloud & DevOps'
            ],
            'qa_testing' => [
                'name' => 'QA Testing Services',
                'description' => 'Professional software testing and quality assurance services.',
                'provider' => 'Prince IT Solution',
                'areaServed' => 'Worldwide',
                'serviceType' => 'QA Testing'
            ]
        ];

        if (isset($services[$page])) {
            return [
                '@context' => 'https://schema.org',
                '@type' => 'Service',
                'name' => $services[$page]['name'],
                'description' => $services[$page]['description'],
                'provider' => [
                    '@type' => 'Organization',
                    'name' => $services[$page]['provider']
                ],
                'areaServed' => $services[$page]['areaServed'],
                'serviceType' => $services[$page]['serviceType']
            ];
        }

        return null;
    }

    /**
     * Get article schema for blog posts
     */
    private static function getArticleSchema($blog)
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $blog->title,
            'description' => substr(strip_tags($blog->content), 0, 200),
            'image' => $blog->featured_image ? 'https://princeitsolution.com/uploads/blogs/' . $blog->featured_image : 'https://princeitsolution.com/assets/images/prince_it_solution.png',
            'author' => [
                '@type' => 'Organization',
                'name' => 'Prince IT Solution'
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Prince IT Solution',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => 'https://princeitsolution.com/assets/images/logo.webp'
                ]
            ],
            'datePublished' => $blog->created_at->toISOString(),
            'dateModified' => $blog->updated_at->toISOString(),
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => 'https://princeitsolution.com/blog/' . $blog->slug
            ]
        ];
    }

    /**
     * Generate breadcrumb structured data
     */
    public static function generateBreadcrumbData($breadcrumbs)
    {
        $items = [];
        $position = 1;

        foreach ($breadcrumbs as $breadcrumb) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $position,
                'name' => $breadcrumb['name'],
                'item' => $breadcrumb['url']
            ];
            $position++;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items
        ];
    }

    /**
     * Generate FAQ structured data
     */
    public static function generateFaqData($faqs)
    {
        $mainEntity = [];

        foreach ($faqs as $faq) {
            $mainEntity[] = [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer']
                ]
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $mainEntity
        ];
    }
}
