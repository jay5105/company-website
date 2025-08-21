<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::orderBy('published_at', 'desc')->get();
        return view('blog', compact('blogs'));
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
        
        // Get related articles with improved logic
        $relatedBlogs = $this->getRelatedBlogs($blog);
        
        // Set dynamic title and description for SEO
        $pageTitle = $blog->title . ' | Prince IT Solution';
        $pageDescription = $blog->excerpt ?? substr(strip_tags($blog->content), 0, 160) . '...';
        
        // Add structured data for blog post
        $structuredData = \App\Helpers\SeoHelper::getBlogStructuredData($blog);
        
        return view('blogs.show', compact('blog', 'relatedBlogs', 'pageTitle', 'pageDescription', 'structuredData'));
    }

    private function getRelatedBlogs($currentBlog)
    {
        // First, try to find articles with similar titles (same keywords)
        $titleWords = explode(' ', strtolower($currentBlog->title));
        $titleWords = array_filter($titleWords, function($word) {
            return strlen($word) > 3; // Filter out short words
        });

        $relatedBlogs = Blog::where('id', '!=', $currentBlog->id)
            ->where('status', 'published')
            ->where(function($query) use ($titleWords) {
                foreach ($titleWords as $word) {
                    $query->orWhere('title', 'like', '%' . $word . '%');
                }
            })
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();

        // If we don't have enough related articles, get recent ones
        if ($relatedBlogs->count() < 3) {
            $remainingCount = 3 - $relatedBlogs->count();
            $recentBlogs = Blog::where('id', '!=', $currentBlog->id)
                ->where('status', 'published')
                ->whereNotIn('id', $relatedBlogs->pluck('id'))
                ->orderBy('published_at', 'desc')
                ->limit($remainingCount)
                ->get();

            $relatedBlogs = $relatedBlogs->merge($recentBlogs);
        }

        return $relatedBlogs;
    }
}
