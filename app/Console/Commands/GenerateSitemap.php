<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Blog;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\File;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';
    protected $description = 'Generate XML sitemap for the website';

    public function handle()
    {
        $this->info('Generating sitemap...');

        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // Static pages
        $staticPages = [
            '' => '1.0',
            'about' => '0.8',
            'web/web-development' => '0.8',
            'web/agile-method' => '0.7',
            'web/case-study' => '0.7',
            'app/case-study' => '0.7',
            'app/agile-method' => '0.7',
            'app/mobile-app' => '0.8',
            'services/uiux-design' => '0.8',
            'services/support-maintenance' => '0.7',
            'testing-services' => '0.8',
            'digital-marketing' => '0.8',
            'cloud-devops' => '0.8',
            'blogs' => '0.9',
            'contact' => '0.6'
        ];

        foreach ($staticPages as $page => $priority) {
            $sitemap .= $this->generateUrlElement(URL::to($page), $priority);
        }

        // Blog posts
        $blogs = Blog::where('status', 'published')->get();
        foreach ($blogs as $blog) {
            $sitemap .= $this->generateUrlElement(
                URL::to("blog/{$blog->slug}"),
                '0.7',
                $blog->updated_at
            );
        }

        $sitemap .= '</urlset>';

        // Save sitemap
        File::put(public_path('sitemap.xml'), $sitemap);

        $this->info('Sitemap generated successfully at: ' . public_path('sitemap.xml'));
    }

    private function generateUrlElement($url, $priority = '0.5', $lastmod = null)
    {
        $element = "  <url>\n";
        $element .= "    <loc>{$url}</loc>\n";
        
        if ($lastmod) {
            $element .= "    <lastmod>{$lastmod->toISOString()}</lastmod>\n";
        } else {
            $element .= "    <lastmod>" . now()->toISOString() . "</lastmod>\n";
        }
        
        $element .= "    <changefreq>weekly</changefreq>\n";
        $element .= "    <priority>{$priority}</priority>\n";
        $element .= "  </url>\n";
        
        return $element;
    }
}
