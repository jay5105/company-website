/**
 * Image Optimizer - Automatically adds lazy loading and caching to all images
 */
(function() {
    'use strict';

    // Wait for DOM to be ready
    document.addEventListener('DOMContentLoaded', function() {
        optimizeImages();
        setupLazyLoading();
        preloadCriticalImages();
    });

    /**
     * Optimize all images on the page
     */
    function optimizeImages() {
        const images = document.querySelectorAll('img');
        
        images.forEach(function(img) {
            // Skip if already optimized
            if (img.hasAttribute('data-optimized')) {
                return;
            }

            // Add lazy loading if not present
            if (!img.hasAttribute('loading')) {
                img.setAttribute('loading', 'lazy');
            }

            // Add decoding attribute if not present
            if (!img.hasAttribute('decoding')) {
                img.setAttribute('decoding', 'async');
            }

            // Add cache buster to src if not present
            if (img.src && !img.src.includes('?v=') && !img.src.includes('data:')) {
                const originalSrc = img.src;
                const cacheBuster = 'v=' + Date.now();
                const separator = originalSrc.includes('?') ? '&' : '?';
                img.src = originalSrc + separator + cacheBuster;
            }

            // Mark as optimized
            img.setAttribute('data-optimized', 'true');
        });
    }

    /**
     * Setup advanced lazy loading with Intersection Observer
     */
    function setupLazyLoading() {
        // Check if Intersection Observer is supported
        if (!('IntersectionObserver' in window)) {
            return;
        }

        const imageObserver = new IntersectionObserver(function(entries, observer) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    
                    // Load the image
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                    }
                    
                    // Stop observing
                    observer.unobserve(img);
                }
            });
        }, {
            rootMargin: '50px 0px', // Start loading 50px before image enters viewport
            threshold: 0.01
        });

        // Observe all images with data-src
        const lazyImages = document.querySelectorAll('img[data-src]');
        lazyImages.forEach(function(img) {
            imageObserver.observe(img);
        });
    }

    /**
     * Preload critical images
     */
    function preloadCriticalImages() {
        const criticalImages = [
            '/assets/images/logo.webp',
            '/assets/images/1/mockup.png'
        ];

        criticalImages.forEach(function(src) {
            const link = document.createElement('link');
            link.rel = 'preload';
            link.as = 'image';
            link.href = src;
            document.head.appendChild(link);
        });
    }

    /**
     * Add progressive loading effect - DISABLED to prevent opacity issues
     */
    function addProgressiveLoading() {
        // DISABLED: This function was causing images to be hidden with opacity: 0
        // const images = document.querySelectorAll('img');
        
        // images.forEach(function(img) {
        //     // Add fade-in effect
        //     img.style.opacity = '0';
        //     img.style.transition = 'opacity 0.3s ease-in-out';
            
        //     img.addEventListener('load', function() {
        //         img.style.opacity = '1';
        //     });
            
        //     img.addEventListener('error', function() {
        //         img.style.opacity = '1';
        //         img.style.filter = 'grayscale(100%)';
        //     });
        // });
    }

    /**
     * Optimize background images
     */
    function optimizeBackgroundImages() {
        const elements = document.querySelectorAll('[style*="background-image"]');
        
        elements.forEach(function(element) {
            const style = element.style.backgroundImage;
            if (style && style.includes('url(') && !style.includes('?v=')) {
                const urlMatch = style.match(/url\(['"]?([^'"]+)['"]?\)/);
                if (urlMatch) {
                    const originalUrl = urlMatch[1];
                    const cacheBuster = 'v=' + Date.now();
                    const separator = originalUrl.includes('?') ? '&' : '?';
                    const newUrl = originalUrl + separator + cacheBuster;
                    element.style.backgroundImage = style.replace(originalUrl, newUrl);
                }
            }
        });
    }

    // Run all optimizations
    optimizeImages();
    setupLazyLoading();
    preloadCriticalImages();
    addProgressiveLoading();
    optimizeBackgroundImages();

    // Re-optimize on dynamic content changes
    if (typeof MutationObserver !== 'undefined') {
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'childList') {
                    optimizeImages();
                    setupLazyLoading();
                }
            });
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }

})();
