<?php

namespace App\Http\Controllers;

use App\Helpers\SeoHelper;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    /**
     * Get SEO data for a specific page
     */
    public static function getSeoData($page = 'home', $data = [])
    {
        return SeoHelper::generateSeoData($page, $data);
    }

    /**
     * Share SEO data with all views
     */
    public static function shareSeoData($page = 'home', $data = [])
    {
        $seoData = self::getSeoData($page, $data);
        
        view()->share([
            'pageTitle' => $seoData['pageTitle'],
            'pageDescription' => $seoData['pageDescription'],
            'keywords' => $seoData['keywords'],
            'canonicalUrl' => $seoData['canonicalUrl'],
            'structuredData' => $seoData['structuredData'],
            'ogImage' => $seoData['ogImage'],
            'twitterImage' => $seoData['twitterImage'],
        ]);
    }
}
