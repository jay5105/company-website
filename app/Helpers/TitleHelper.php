<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Route;

class TitleHelper
{
    public static function getPageTitle()
    {
        $routeName = Route::currentRouteName();
        $baseTitle = 'Prince IT Solution';
        
        // Check if we're on a blog details page and have the blog data
        if ($routeName === 'blog.details' && request()->route('slug')) {
            $blog = \App\Models\Blog::where('slug', request()->route('slug'))->first();
            if ($blog) {
                return $blog->title . ' | ' . $baseTitle;
            }
        }
        
        $titles = [
            'home' => "Your Trusted Partner for Indian IT Excellence | {$baseTitle}",
            'about' => "About Us - Leading IT Solutions Company | {$baseTitle}",
            'services.web' => "Web Development Services - Custom Website Solutions | {$baseTitle}",
            'services.agile' => "Agile Development Methodology - Web Solutions | {$baseTitle}",
            'services.case' => "Case Studies - Web Development Success Stories | {$baseTitle}",
            'app.case' => "Mobile App Case Studies - Success Stories | {$baseTitle}",
            'app.app_agile' => "Agile Mobile App Development Methodology | {$baseTitle}",
            'services.app' => "Mobile App Development Services | {$baseTitle}",
            'services.uiux' => "UI/UX Design Services - User Experience Design | {$baseTitle}",
            'services.support' => "IT Support & Maintenance Services | {$baseTitle}",
            'qa_testing' => "QA Testing Services - Quality Assurance | {$baseTitle}",
            'marketing' => "Digital Marketing Services - Online Marketing Solutions | {$baseTitle}",
            'cloud' => "Cloud & DevOps Services - Cloud Solutions | {$baseTitle}",
            'blog' => "Blog - Latest IT Insights & News | {$baseTitle}",
            'blog.details' => "Blog Post | {$baseTitle}",
            'contact' => "Contact Us - Get in Touch | {$baseTitle}",
            '404' => "Page Not Found - 404 Error | {$baseTitle}",
            'admin.dashboard' => "Admin Dashboard | {$baseTitle}",
            'admin.blogs.index' => "Manage Blogs | Admin Dashboard | {$baseTitle}",
            'admin.blogs.create' => "Create New Blog | Admin Dashboard | {$baseTitle}",
            'admin.blogs.edit' => "Edit Blog | Admin Dashboard | {$baseTitle}",
            'admin.blogs.trash' => "Blog Trash | Admin Dashboard | {$baseTitle}",
            'admin.login' => "Admin Login | {$baseTitle}",
        ];
        
        return $titles[$routeName] ?? "Your Trusted Partner for Indian IT Excellence | {$baseTitle}";
    }
    
    public static function getPageDescription()
    {
        $routeName = Route::currentRouteName();
        
        // Check if we're on a blog details page and have the blog data
        if ($routeName === 'blog.details' && request()->route('slug')) {
            $blog = \App\Models\Blog::where('slug', request()->route('slug'))->first();
            if ($blog) {
                return $blog->excerpt ?? substr(strip_tags($blog->content), 0, 160) . '...';
            }
        }
        
        $descriptions = [
            'home' => "IT services from Prince IT Solution: CMS, LMS, ECommerce, Laravel, Node.js, React, accounting software, booking systems, UI/UX design, and consulting.",
            'about' => "Learn about Prince IT Solution - a leading IT company providing comprehensive software development, web development, and digital solutions.",
            'services.web' => "Professional web development services including custom websites, e-commerce solutions, CMS development, and web applications using modern technologies.",
            'services.agile' => "Agile development methodology for web projects ensuring faster delivery, better quality, and continuous improvement in software development.",
            'services.case' => "Explore our successful web development case studies and see how we've helped businesses achieve their digital transformation goals.",
            'app.case' => "Discover our mobile app development success stories and case studies showcasing innovative solutions for various industries.",
            'app.app_agile' => "Agile methodology for mobile app development ensuring rapid prototyping, iterative development, and continuous user feedback.",
            'services.app' => "Professional mobile app development services for iOS and Android platforms using React Native, Flutter, and native technologies.",
            'services.uiux' => "Expert UI/UX design services creating intuitive, user-friendly interfaces and exceptional user experiences for web and mobile applications.",
            'services.support' => "Comprehensive IT support and maintenance services ensuring your software systems run smoothly with 24/7 technical assistance.",
            'qa_testing' => "Professional QA testing services including functional testing, performance testing, security testing, and automated testing solutions.",
            'marketing' => "Comprehensive digital marketing services including SEO, SEM, social media marketing, content marketing, and lead generation.",
            'cloud' => "Cloud computing and DevOps services including cloud migration, infrastructure management, CI/CD pipelines, and cloud consulting.",
            'blog' => "Stay updated with the latest trends in IT, software development, digital marketing, and technology insights from our expert team.",
            'blog.details' => "Read our detailed blog posts about IT solutions, technology trends, and industry insights from Prince IT Solution experts.",
            'contact' => "Get in touch with Prince IT Solution for your IT consulting, software development, and digital transformation needs.",
            '404' => "The page you're looking for doesn't exist. Please navigate back to our homepage or contact us for assistance.",
        ];
        
        return $descriptions[$routeName] ?? "IT services from Prince IT Solution: CMS, LMS, ECommerce, Laravel, Node.js, React, accounting software, booking systems, UI/UX design, and consulting.";
    }
}
