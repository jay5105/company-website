/**
 * SEO Optimizer for Prince IT Solution
 * Comprehensive SEO and performance optimization
 */

class SEOOptimizer {
    constructor() {
        this.init();
    }

    init() {
        this.setupLazyLoading();
        this.setupImageOptimization();
        this.setupPerformanceMonitoring();
        this.setupUserEngagement();
        this.setupSchemaMarkup();
        this.setupAnalytics();
    }

    /**
     * Setup lazy loading for images and iframes
     */
    setupLazyLoading() {
        // Intersection Observer for lazy loading
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.classList.remove('lazy');
                            imageObserver.unobserve(img);
                        }
                    }
                });
            });

            // Observe all lazy images
            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }

        // Add loading="lazy" to images that don't have it
        document.querySelectorAll('img:not([loading])').forEach(img => {
            if (!img.hasAttribute('loading')) {
                img.setAttribute('loading', 'lazy');
            }
            if (!img.hasAttribute('decoding')) {
                img.setAttribute('decoding', 'async');
            }
        });
    }

    /**
     * Setup image optimization
     */
    setupImageOptimization() {
        // Add alt text to images that don't have it
        document.querySelectorAll('img:not([alt])').forEach(img => {
            if (!img.alt) {
                const fileName = img.src.split('/').pop().split('.')[0];
                img.alt = fileName.replace(/[-_]/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
            }
        });

        // Optimize image loading
        document.querySelectorAll('img').forEach(img => {
            // Add error handling
            img.addEventListener('error', function() {
                this.style.display = 'none';
                console.warn('Image failed to load:', this.src);
            });

            // Add loading animation
            if (img.complete) {
                img.classList.add('loaded');
            } else {
                img.addEventListener('load', function() {
                    this.classList.add('loaded');
                });
            }
        });
    }

    /**
     * Setup performance monitoring
     */
    setupPerformanceMonitoring() {
        // Monitor Core Web Vitals
        if ('PerformanceObserver' in window) {
            try {
                // LCP (Largest Contentful Paint)
                const lcpObserver = new PerformanceObserver((list) => {
                    const entries = list.getEntries();
                    const lastEntry = entries[entries.length - 1];
                    console.log('LCP:', lastEntry.startTime);
                    
                    // Send to analytics if LCP is poor
                    if (lastEntry.startTime > 2500) {
                        this.sendPerformanceMetric('LCP', lastEntry.startTime);
                    }
                });
                lcpObserver.observe({ entryTypes: ['largest-contentful-paint'] });

                // FID (First Input Delay)
                const fidObserver = new PerformanceObserver((list) => {
                    const entries = list.getEntries();
                    entries.forEach(entry => {
                        console.log('FID:', entry.processingStart - entry.startTime);
                        
                        if (entry.processingStart - entry.startTime > 100) {
                            this.sendPerformanceMetric('FID', entry.processingStart - entry.startTime);
                        }
                    });
                });
                fidObserver.observe({ entryTypes: ['first-input'] });

                // CLS (Cumulative Layout Shift)
                const clsObserver = new PerformanceObserver((list) => {
                    let clsValue = 0;
                    const entries = list.getEntries();
                    entries.forEach(entry => {
                        if (!entry.hadRecentInput) {
                            clsValue += entry.value;
                        }
                    });
                    console.log('CLS:', clsValue);
                    
                    if (clsValue > 0.1) {
                        this.sendPerformanceMetric('CLS', clsValue);
                    }
                });
                clsObserver.observe({ entryTypes: ['layout-shift'] });
            } catch (e) {
                console.warn('Performance monitoring not supported:', e);
            }
        }
    }

    /**
     * Setup user engagement tracking
     */
    setupUserEngagement() {
        let startTime = Date.now();
        let maxScrollDepth = 0;
        let timeOnPage = 0;

        // Track scroll depth
        window.addEventListener('scroll', () => {
            const scrollDepth = Math.round((window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100);
            if (scrollDepth > maxScrollDepth) {
                maxScrollDepth = scrollDepth;
            }
        });

        // Track time on page
        setInterval(() => {
            timeOnPage = Math.round((Date.now() - startTime) / 1000);
        }, 1000);

        // Send engagement data when user leaves
        window.addEventListener('beforeunload', () => {
            this.sendEngagementData({
                timeOnPage,
                maxScrollDepth,
                url: window.location.href
            });
        });

        // Track clicks on important elements
        document.addEventListener('click', (e) => {
            const target = e.target.closest('a, button');
            if (target) {
                this.trackClick(target);
            }
        });
    }

    /**
     * Setup schema markup
     */
    setupSchemaMarkup() {
        // Add LocalBusiness schema if not present
        if (!document.querySelector('script[type="application/ld+json"]')) {
            const localBusinessSchema = {
                "@context": "https://schema.org",
                "@type": "LocalBusiness",
                "name": "Prince IT Solution",
                "description": "Professional IT services including web development, mobile app development, UI/UX design, digital marketing, and custom software solutions.",
                "url": "https://princeitsolution.com",
                "telephone": "+919023796107",
                "email": "support@princeitsolution.com",
                "address": {
                    "@type": "PostalAddress",
                    "addressCountry": "IN"
                },
                "geo": {
                    "@type": "GeoCoordinates",
                    "latitude": "19.0760",
                    "longitude": "72.8777"
                },
                "openingHours": "Mo-Fr 09:00-18:00",
                "priceRange": "$$",
                "sameAs": [
                    "https://www.linkedin.com/company/prince-it-solution",
                    "https://www.facebook.com/princeitsolution",
                    "https://twitter.com/princeitsolution"
                ]
            };

            this.addSchemaMarkup(localBusinessSchema);
        }
    }

    /**
     * Setup analytics
     */
    setupAnalytics() {
        // Track page views
        this.trackPageView();

        // Track form submissions
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', (e) => {
                this.trackFormSubmission(form);
            });
        });

        // Track external links
        document.querySelectorAll('a[href^="http"]').forEach(link => {
            if (!link.href.includes(window.location.hostname)) {
                link.addEventListener('click', (e) => {
                    this.trackExternalLink(link.href);
                });
            }
        });
    }

    /**
     * Add schema markup to page
     */
    addSchemaMarkup(schema) {
        const script = document.createElement('script');
        script.type = 'application/ld+json';
        script.textContent = JSON.stringify(schema);
        document.head.appendChild(script);
    }

    /**
     * Send performance metric to analytics
     */
    sendPerformanceMetric(metric, value) {
        if (typeof gtag !== 'undefined') {
            gtag('event', 'performance', {
                'metric_name': metric,
                'metric_value': value,
                'page_location': window.location.href
            });
        }
    }

    /**
     * Send engagement data to analytics
     */
    sendEngagementData(data) {
        if (typeof gtag !== 'undefined') {
            gtag('event', 'user_engagement', {
                'time_on_page': data.timeOnPage,
                'scroll_depth': data.maxScrollDepth,
                'page_location': data.url
            });
        }
    }

    /**
     * Track page view
     */
    trackPageView() {
        if (typeof gtag !== 'undefined') {
            gtag('config', 'G-JGT1LM7YJ8', {
                'page_title': document.title,
                'page_location': window.location.href
            });
        }
    }

    /**
     * Track click events
     */
    trackClick(element) {
        const eventData = {
            'event_category': 'engagement',
            'event_label': element.textContent.trim() || element.getAttribute('aria-label') || 'Unknown',
            'value': 1
        };

        if (element.tagName === 'A') {
            eventData.event_action = 'link_click';
            eventData.link_url = element.href;
        } else if (element.tagName === 'BUTTON') {
            eventData.event_action = 'button_click';
        }

        if (typeof gtag !== 'undefined') {
            gtag('event', 'click', eventData);
        }
    }

    /**
     * Track form submission
     */
    trackFormSubmission(form) {
        if (typeof gtag !== 'undefined') {
            gtag('event', 'form_submit', {
                'form_name': form.getAttribute('id') || form.getAttribute('class') || 'Unknown',
                'page_location': window.location.href
            });
        }
    }

    /**
     * Track external link clicks
     */
    trackExternalLink(url) {
        if (typeof gtag !== 'undefined') {
            gtag('event', 'external_link_click', {
                'link_url': url,
                'page_location': window.location.href
            });
        }
    }

    /**
     * Optimize meta tags
     */
    optimizeMetaTags() {
        // Ensure viewport meta tag exists
        if (!document.querySelector('meta[name="viewport"]')) {
            const viewport = document.createElement('meta');
            viewport.name = 'viewport';
            viewport.content = 'width=device-width, initial-scale=1.0';
            document.head.appendChild(viewport);
        }

        // Ensure charset meta tag exists
        if (!document.querySelector('meta[charset]')) {
            const charset = document.createElement('meta');
            charset.charset = 'UTF-8';
            document.head.appendChild(charset);
        }
    }

    /**
     * Preload critical resources
     */
    preloadCriticalResources() {
        const criticalResources = [
            '/assets/css/custom.css',
            '/assets/js/script.js',
            '/assets/images/logo.webp'
        ];

        criticalResources.forEach(resource => {
            const link = document.createElement('link');
            link.rel = 'preload';
            link.href = resource;
            link.as = resource.endsWith('.css') ? 'style' : 
                     resource.endsWith('.js') ? 'script' : 'image';
            document.head.appendChild(link);
        });
    }
}

// Initialize SEO Optimizer when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new SEOOptimizer();
});

// Initialize SEO Optimizer immediately if DOM is already loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        new SEOOptimizer();
    });
} else {
    new SEOOptimizer();
}
