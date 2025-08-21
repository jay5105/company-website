@php
    $currentRoute = Route::currentRouteName();
    $breadcrumbs = [];
    
    // Define breadcrumbs for each route
    $breadcrumbMap = [
        'home' => [],
        'about' => [
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'About Us', 'url' => route('about')]
        ],
        'services.web' => [
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Services', 'url' => '#'],
            ['name' => 'Web Development', 'url' => route('services.web')]
        ],
        'services.app' => [
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Services', 'url' => '#'],
            ['name' => 'Mobile App Development', 'url' => route('services.app')]
        ],
        'services.uiux' => [
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Services', 'url' => '#'],
            ['name' => 'UI/UX Design', 'url' => route('services.uiux')]
        ],
        'services.support' => [
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Services', 'url' => '#'],
            ['name' => 'IT Support & Maintenance', 'url' => route('services.support')]
        ],
        'marketing' => [
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Services', 'url' => '#'],
            ['name' => 'Digital Marketing', 'url' => route('marketing')]
        ],
        'cloud' => [
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Services', 'url' => '#'],
            ['name' => 'Cloud & DevOps', 'url' => route('cloud')]
        ],
        'qa_testing' => [
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Services', 'url' => '#'],
            ['name' => 'QA Testing', 'url' => route('qa_testing')]
        ],
        'blog' => [
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Blog', 'url' => route('blog')]
        ],
        'blog.details' => [
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Blog', 'url' => route('blog')],
            ['name' => isset($blog) ? $blog->title : 'Blog Post', 'url' => '#']
        ],
        'contact' => [
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Contact Us', 'url' => route('contact')]
        ]
    ];
    
    $breadcrumbs = $breadcrumbMap[$currentRoute] ?? [];
@endphp

@if(count($breadcrumbs) > 0)
<nav class="bg-gray-50 border-b border-gray-200 py-3" aria-label="Breadcrumb">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <ol class="flex items-center space-x-2 text-sm">
            @foreach($breadcrumbs as $index => $breadcrumb)
                <li class="flex items-center">
                    @if($index > 0)
                        <svg class="w-4 h-4 text-gray-400 mx-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                    @endif
                    
                    @if($index === count($breadcrumbs) - 1)
                        <span class="text-gray-600 font-medium">{{ $breadcrumb['name'] }}</span>
                    @else
                        <a href="{{ $breadcrumb['url'] }}" class="text-blue-600 hover:text-blue-800 transition-colors duration-200">
                            {{ $breadcrumb['name'] }}
                        </a>
                    @endif
                </li>
            @endforeach
        </ol>
    </div>
</nav>

@if(count($breadcrumbs) > 0)
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        @foreach($breadcrumbs as $index => $breadcrumb)
        {
            "@type": "ListItem",
            "position": {{ $index + 1 }},
            "name": "{{ $breadcrumb['name'] }}",
            "item": "{{ $breadcrumb['url'] }}"
        }@if(!$loop->last),@endif
        @endforeach
    ]
}
</script>
@endif
@endif
