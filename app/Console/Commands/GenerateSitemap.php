<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Blog;
use Illuminate\Support\Facades\File;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';
    protected $description = 'Generate XML sitemap for the website';

    public function handle()
    {
        $this->info('Generating sitemap...');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

        // Static pages with high priority
        $staticPages = [
            [
                'url' => 'https://princeitsolution.com',
                'priority' => '1.0',
                'changefreq' => 'weekly',
                'lastmod' => now()->toISOString(),
                'image' => 'https://princeitsolution.com/assets/images/prince_it_solution.png'
            ],
            [
                'url' => 'https://princeitsolution.com/about',
                'priority' => '0.8',
                'changefreq' => 'monthly',
                'lastmod' => now()->toISOString(),
                'image' => 'https://princeitsolution.com/assets/images/about_prince_it_solutions.webp'
            ],
            [
                'url' => 'https://princeitsolution.com/web/web-development',
                'priority' => '0.9',
                'changefreq' => 'weekly',
                'lastmod' => now()->toISOString(),
                'image' => 'https://princeitsolution.com/assets/images/services/service-web-development.webp'
            ],
            [
                'url' => 'https://princeitsolution.com/app/mobile-app',
                'priority' => '0.9',
                'changefreq' => 'weekly',
                'lastmod' => now()->toISOString(),
                'image' => 'https://princeitsolution.com/assets/images/services/service-mobile-app.webp'
            ],
            [
                'url' => 'https://princeitsolution.com/services/uiux-design',
                'priority' => '0.8',
                'changefreq' => 'weekly',
                'lastmod' => now()->toISOString(),
                'image' => 'https://princeitsolution.com/assets/images/services/service-ui-ux-design.webp'
            ],
            [
                'url' => 'https://princeitsolution.com/digital-marketing',
                'priority' => '0.8',
                'changefreq' => 'weekly',
                'lastmod' => now()->toISOString(),
                'image' => 'https://princeitsolution.com/assets/images/services/service-digital-marketing.webp'
            ],
            [
                'url' => 'https://princeitsolution.com/cloud-devops',
                'priority' => '0.8',
                'changefreq' => 'weekly',
                'lastmod' => now()->toISOString(),
                'image' => 'https://princeitsolution.com/assets/images/cloud_devops/DevOps.png'
            ],
            [
                'url' => 'https://princeitsolution.com/testing-services',
                'priority' => '0.8',
                'changefreq' => 'weekly',
                'lastmod' => now()->toISOString(),
                'image' => 'https://princeitsolution.com/assets/images/qa_testing/QA & Testing.png'
            ],
            [
                'url' => 'https://princeitsolution.com/services/support-maintenance',
                'priority' => '0.7',
                'changefreq' => 'monthly',
                'lastmod' => now()->toISOString(),
                'image' => 'https://princeitsolution.com/assets/images/support_maintenance/maintenance_support.png'
            ],
            [
                'url' => 'https://princeitsolution.com/web/agile-method',
                'priority' => '0.7',
                'changefreq' => 'monthly',
                'lastmod' => now()->toISOString(),
                'image' => 'https://princeitsolution.com/assets/images/agile-method-1.jpg'
            ],
            [
                'url' => 'https://princeitsolution.com/web/case-study',
                'priority' => '0.7',
                'changefreq' => 'monthly',
                'lastmod' => now()->toISOString(),
                'image' => 'https://princeitsolution.com/assets/images/case_study/case-study-1.webp'
            ],
            [
                'url' => 'https://princeitsolution.com/app/case-study',
                'priority' => '0.7',
                'changefreq' => 'monthly',
                'lastmod' => now()->toISOString(),
                'image' => 'https://princeitsolution.com/assets/images/case-study-app-1.webp'
            ],
            [
                'url' => 'https://princeitsolution.com/app/agile-method',
                'priority' => '0.7',
                'changefreq' => 'monthly',
                'lastmod' => now()->toISOString(),
                'image' => 'https://princeitsolution.com/assets/images/app-agile.webp'
            ],
            [
                'url' => 'https://princeitsolution.com/blogs',
                'priority' => '0.9',
                'changefreq' => 'daily',
                'lastmod' => now()->toISOString(),
                'image' => 'https://princeitsolution.com/assets/images/prince_it_solution.png'
            ],
            [
                'url' => 'https://princeitsolution.com/contact',
                'priority' => '0.6',
                'changefreq' => 'monthly',
                'lastmod' => now()->toISOString(),
                'image' => 'https://princeitsolution.com/assets/images/contact/Contact.png'
            ]
        ];

        // Add static pages
        foreach ($staticPages as $page) {
            $xml .= $this->generateUrlEntry($page);
        }

        // Add blog posts
        $blogs = Blog::where('status', 'published')
                    ->orderBy('published_at', 'desc')
                    ->get();

        foreach ($blogs as $blog) {
            $imageUrl = $blog->featured_image 
                ? 'https://princeitsolution.com/uploads/blogs/' . $blog->featured_image
                : 'https://princeitsolution.com/assets/images/prince_it_solution.png';

            $page = [
                'url' => 'https://princeitsolution.com/blog/' . $blog->slug,
                'priority' => '0.7',
                'changefreq' => 'weekly',
                'lastmod' => $blog->updated_at->toISOString(),
                'image' => $imageUrl,
                'title' => $blog->title
            ];

            $xml .= $this->generateUrlEntry($page);
        }

        $xml .= '</urlset>';

        // Write to file
        File::put(public_path('sitemap.xml'), $xml);

        $this->info('Sitemap generated successfully!');
        $this->info('Total URLs: ' . (count($staticPages) + $blogs->count()));
    }

    private function generateUrlEntry($page)
    {
        $xml = '  <url>' . "\n";
        $xml .= '    <loc>' . $page['url'] . '</loc>' . "\n";
        $xml .= '    <lastmod>' . $page['lastmod'] . '</lastmod>' . "\n";
        $xml .= '    <changefreq>' . $page['changefreq'] . '</changefreq>' . "\n";
        $xml .= '    <priority>' . $page['priority'] . '</priority>' . "\n";
        
        // Add image if available
        if (isset($page['image'])) {
            $xml .= '    <image:image>' . "\n";
            $xml .= '      <image:loc>' . $page['image'] . '</image:loc>' . "\n";
            if (isset($page['title'])) {
                $xml .= '      <image:title>' . htmlspecialchars($page['title']) . '</image:title>' . "\n";
            }
            $xml .= '    </image:image>' . "\n";
        }
        
        $xml .= '  </url>' . "\n";
        
        return $xml;
    }
}
