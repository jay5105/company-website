<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Helpers\TitleHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TitleHelperTest extends TestCase
{
    public function test_home_page_title()
    {
        $this->get('/');
        $title = TitleHelper::getPageTitle();
        $this->assertEquals('Your Trusted Partner for Indian IT Excellence | Prince IT Solution', $title);
    }

    public function test_about_page_title()
    {
        $this->get('/about');
        $title = TitleHelper::getPageTitle();
        $this->assertEquals('About Us - Leading IT Solutions Company | Prince IT Solution', $title);
    }

    public function test_web_development_page_title()
    {
        $this->get('/web/web-development');
        $title = TitleHelper::getPageTitle();
        $this->assertEquals('Web Development Services - Custom Website Solutions | Prince IT Solution', $title);
    }

    public function test_contact_page_title()
    {
        $this->get('/contact');
        $title = TitleHelper::getPageTitle();
        $this->assertEquals('Contact Us - Get in Touch | Prince IT Solution', $title);
    }

    public function test_blog_page_title()
    {
        $this->get('/blogs');
        $title = TitleHelper::getPageTitle();
        $this->assertEquals('Blog - Latest IT Insights & News | Prince IT Solution', $title);
    }

    public function test_default_title_for_unknown_route()
    {
        $this->get('/unknown-route');
        $title = TitleHelper::getPageTitle();
        $this->assertEquals('Your Trusted Partner for Indian IT Excellence | Prince IT Solution', $title);
    }
}
