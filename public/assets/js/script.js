document.addEventListener('DOMContentLoaded', () => {
  new Swiper('.industry-slider', {
    loop: true,
    slidesPerView: 1,
    spaceBetween: 20,
    speed: 3000,
    autoplay: {
      delay: 0,
      disableOnInteraction: false,
    },
    breakpoints: {
      640: { slidesPerView: 2 },
      1024: { slidesPerView: 4 },
    },
  });

  new Swiper('.testimonial-swiper', {
    loop: true,
    autoplay: {
      delay: 2000,
      disableOnInteraction: false,
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
      bulletClass: 'custom-bullet',
      bulletActiveClass: 'custom-bullet-active',
      renderBullet: function (index, className) {
        return `<span class="${className}"></span>`;
      },
    },
  });

  // Social Share Functionality
  initializeSocialSharing();
  
});

// Social Share Functions
function initializeSocialSharing() {
  // Add click event listeners to social share buttons
  const shareButtons = document.querySelectorAll('a[href*="facebook.com/sharer"], a[href*="twitter.com/intent"], a[href*="wa.me"], a[href*="linkedin.com/sharing"]');
  
  shareButtons.forEach(button => {
    button.addEventListener('click', function(e) {
      // Add a small delay to show the click effect
      setTimeout(() => {
        // Optional: Track sharing analytics
        trackShareEvent(this.href);
      }, 100);
    });
  });
}

function trackShareEvent(shareUrl) {
  // You can implement analytics tracking here
  // For example, using Google Analytics or custom tracking
  if (typeof gtag !== 'undefined') {
    gtag('event', 'share', {
      method: getShareMethod(shareUrl),
      content_type: 'blog_post',
      item_id: window.location.pathname
    });
  }
}

function getShareMethod(url) {
  if (url.includes('facebook.com')) return 'facebook';
  if (url.includes('twitter.com')) return 'twitter';
  if (url.includes('wa.me')) return 'whatsapp';
  if (url.includes('linkedin.com')) return 'linkedin';
  return 'other';
}

// Copy to clipboard functionality (optional enhancement)
function copyToClipboard(text) {
  if (navigator.clipboard && window.isSecureContext) {
    return navigator.clipboard.writeText(text);
  } else {
    // Fallback for older browsers
    const textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.left = '-999999px';
    textArea.style.top = '-999999px';
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    try {
      document.execCommand('copy');
      textArea.remove();
      return Promise.resolve();
    } catch (error) {
      textArea.remove();
      return Promise.reject(error);
    }
  }
}

// Copy blog link function
function copyBlogLink(url) {
  copyToClipboard(url).then(() => {
    // Show success message
    showCopySuccess();
  }).catch(() => {
    // Show error message
    showCopyError();
  });
}

// Show copy success message
function showCopySuccess() {
  // Create or update success message
  let message = document.getElementById('copy-message');
  if (!message) {
    message = document.createElement('div');
    message.id = 'copy-message';
    message.style.cssText = `
      position: fixed;
      top: 20px;
      right: 20px;
      background: #10b981;
      color: white;
      padding: 12px 20px;
      border-radius: 8px;
      font-weight: 500;
      z-index: 9999;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      transform: translateX(100%);
      transition: transform 0.3s ease;
    `;
    document.body.appendChild(message);
  }
  
  message.textContent = 'Link copied to clipboard!';
  message.style.transform = 'translateX(0)';
  
  // Hide message after 3 seconds
  setTimeout(() => {
    message.style.transform = 'translateX(100%)';
  }, 3000);
}

// Show copy error message
function showCopyError() {
  let message = document.getElementById('copy-message');
  if (!message) {
    message = document.createElement('div');
    message.id = 'copy-message';
    message.style.cssText = `
      position: fixed;
      top: 20px;
      right: 20px;
      background: #ef4444;
      color: white;
      padding: 12px 20px;
      border-radius: 8px;
      font-weight: 500;
      z-index: 9999;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      transform: translateX(100%);
      transition: transform 0.3s ease;
    `;
    document.body.appendChild(message);
  }
  
  message.textContent = 'Failed to copy link. Please try again.';
  message.style.transform = 'translateX(0)';
  
  // Hide message after 3 seconds
  setTimeout(() => {
    message.style.transform = 'translateX(100%)';
  }, 3000);
}


