<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-WQ6PLMGV');</script>
    <!-- End Google Tag Manager -->
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? 'Prince IT Solution - Leading Web & Mobile App Development Company | Custom Software Solutions' }}</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="{{ $pageDescription ?? 'Prince IT Solution offers comprehensive IT services including web development, mobile app development, UI/UX design, digital marketing, cloud solutions, and software testing. Get custom software solutions for your business.' }}" />
    <meta name="keywords" content="{{ $keywords ?? 'IT company, software development, web development, mobile app development, digital marketing, IT services, custom software, technology solutions' }}" />
    <meta name="author" content="Prince IT Solution" />
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
    <meta name="revisit-after" content="7 days" />
    <meta name="language" content="English" />
    <meta name="geo.region" content="IN" />
    <meta name="geo.placename" content="India" />
    
    <!-- Canonical URL -->
    <link rel="canonical" href="{{ $canonicalUrl ?? URL::current() }}" />
    
    <!-- Open Graph meta tags for social media -->
    <meta property="og:title" content="{{ $pageTitle ?? 'Prince IT Solution - Leading Web & Mobile App Development Company | Custom Software Solutions' }}" />
    <meta property="og:description" content="{{ $pageDescription ?? 'Prince IT Solution offers comprehensive IT services including web development, mobile app development, UI/UX design, digital marketing, cloud solutions, and software testing. Get custom software solutions for your business.' }}" />
    <meta property="og:image" content="{{ $ogImage ?? 'https://princeitsolution.com/assets/images/prince_it_solution.png' }}" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:url" content="{{ $canonicalUrl ?? URL::current() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Prince IT Solution" />
    <meta property="og:locale" content="en_US" />
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $pageTitle ?? 'Prince IT Solution - Leading Web & Mobile App Development Company | Custom Software Solutions' }}" />
    <meta name="twitter:description" content="{{ $pageDescription ?? 'Prince IT Solution offers comprehensive IT services including web development, mobile app development, UI/UX design, digital marketing, cloud solutions, and software testing. Get custom software solutions for your business.' }}" />
    <meta name="twitter:image" content="{{ $twitterImage ?? 'https://princeitsolution.com/assets/images/prince_it_solution.png' }}" />
    <meta name="twitter:site" content="@princeitsolution" />
    <meta name="twitter:creator" content="@princeitsolution" />
    
    @yield('meta')
    
    <!-- Favicon Links -->
    <link rel="apple-touch-icon" sizes="57x57" href="/assets/images/favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="/assets/images/favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="/assets/images/favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="/assets/images/favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="/assets/images/favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="/assets/images/favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="/assets/images/favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="/assets/images/favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/images/favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/assets/images/favicon/android-chrome-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/images/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="/assets/images/favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/images/favicon/favicon-16x16.png">
    <link rel="manifest" href="/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/assets/images/favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    
    <!-- Google Analytics 4 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-JGT1LM7YJ8"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-JGT1LM7YJ8');
    </script>
    <!-- End Google Analytics 4 -->
    
    <!-- Preload critical resources -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></noscript>
    
    <!-- DNS prefetch for external domains -->
    <link rel="dns-prefetch" href="//cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="//unpkg.com">
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//www.googletagmanager.com">
    <link rel="dns-prefetch" href="//www.google-analytics.com">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/swiper@10/swiper-bundle.min.css" />
    <script src="https://unpkg.com/swiper@10/swiper-bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}?v={{ filemtime(public_path('assets/css/custom.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/css/image-optimization.css') }}?v={{ filemtime(public_path('assets/css/image-optimization.css')) }}">
    
    <!-- Structured Data (JSON-LD) -->
    @if(isset($structuredData))
        @foreach($structuredData as $schema)
            <script type="application/ld+json">
                {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
            </script>
        @endforeach
    @endif

</head>
<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WQ6PLMGV"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    @include('partials.header')

    @include('partials.breadcrumbs')

    <main>
        
        @yield('content')
    </main>

    @include('partials.footer')


    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>
    <script src="{{ asset('assets/js/image-optimizer.js') }}"></script>
    <script src="{{ asset('assets/js/seo-optimizer.js') }}"></script>
    
    <!-- Image Lazy Loading and Optimization Script -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Lazy loading for images
        const images = document.querySelectorAll('img[data-src]');
        
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        images.forEach(img => imageObserver.observe(img));
        
        // Add loading="lazy" to all images that don't have it
        const allImages = document.querySelectorAll('img:not([loading])');
        allImages.forEach(img => {
            if (!img.hasAttribute('loading')) {
                img.setAttribute('loading', 'lazy');
            }
            if (!img.hasAttribute('decoding')) {
                img.setAttribute('decoding', 'async');
            }
        });
        
        // Preload critical images
        const criticalImages = [
            '{{ asset("assets/images/logo.webp") }}',
            '{{ asset("assets/images/1/mockup.png") }}'
        ];
        
        criticalImages.forEach(src => {
            const link = document.createElement('link');
            link.rel = 'preload';
            link.as = 'image';
            link.href = src;
            document.head.appendChild(link);
        });
    });
    </script>
    
    @stack('scripts')
</body>
</html>
