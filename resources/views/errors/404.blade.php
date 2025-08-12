{{-- <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>404 - Page Not Found</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      margin: 0;
      padding: 0;
      overflow: hidden;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }
    .fullscreen-container {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      display: flex;
      align-items: center;
    }
    .content-wrapper {
      display: flex;
      width: 100%;
      height: 100%;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 40px;
    }
    .text-section {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding-right: 60px;
      color: white;
      z-index: 10;
    }
    .image-section {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }
    .responsive-image {
      max-width: 100%;
      max-height: 80%;
      object-fit: contain;
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    }
    .error-title {
      font-size: 3.5rem;
      font-weight: 900;
      color: white;
      margin-bottom: 20px;
      text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
      line-height: 1.1;
    }
    .error-description {
      font-size: 1.3rem;
      color: rgba(255, 255, 255, 0.9);
      margin-bottom: 40px;
      line-height: 1.6;
      max-width: 500px;
    }
    .button-group {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }
    .error-button {
      background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
      color: white;
      border: none;
      padding: 18px 35px;
      border-radius: 50px;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      border: 2px solid rgba(255, 255, 255, 0.2);
    }
    .error-button:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5);
      background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
      border-color: rgba(255, 255, 255, 0.4);
    }
    .back-button {
      background: linear-gradient(135deg, #10b981 0%, #059669 100%);
      color: white;
      border: none;
      padding: 18px 35px;
      border-radius: 50px;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      border: 2px solid rgba(255, 255, 255, 0.2);
    }
    .back-button:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(16, 185, 129, 0.5);
      background: linear-gradient(135deg, #059669 0%, #047857 100%);
      border-color: rgba(255, 255, 255, 0.4);
    }
    .button-icon {
      width: 20px;
      height: 20px;
      transition: transform 0.3s ease;
    }
    .back-button:hover .button-icon {
      transform: translateX(-4px);
    }
    .error-button:hover .button-icon {
      transform: translateX(4px);
    }
    .background-shapes {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 1;
    }
    .shape {
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.1);
      animation: float 6s ease-in-out infinite;
    }
    .shape:nth-child(1) {
      width: 80px;
      height: 80px;
      top: 20%;
      left: 10%;
      animation-delay: 0s;
    }
    .shape:nth-child(2) {
      width: 120px;
      height: 120px;
      top: 60%;
      right: 15%;
      animation-delay: 2s;
    }
    .shape:nth-child(3) {
      width: 60px;
      height: 60px;
      bottom: 20%;
      left: 20%;
      animation-delay: 4s;
    }
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
    }
    @media (max-width: 1024px) {
      .content-wrapper {
        flex-direction: column;
        padding: 40px 20px;
      }
      .text-section {
        padding-right: 0;
        padding-bottom: 40px;
        text-align: center;
      }
      .image-section {
        flex: 0.6;
      }
      .error-title {
        font-size: 2.5rem;
      }
      .error-description {
        font-size: 1.1rem;
      }
      .button-group {
        justify-content: center;
      }
    }
    @media (max-width: 768px) {
      .content-wrapper {
        padding: 20px 15px;
      }
      .error-title {
        font-size: 2rem;
      }
      .error-description {
        font-size: 1rem;
        margin-bottom: 30px;
      }
      .error-button, .back-button {
        padding: 15px 25px;
        font-size: 1rem;
      }
      .button-group {
        flex-direction: column;
        align-items: center;
        gap: 15px;
      }
    }
    @media (max-width: 480px) {
      .error-title {
        font-size: 1.8rem;
      }
      .error-description {
        font-size: 0.9rem;
      }
      .error-button, .back-button {
        padding: 12px 20px;
        font-size: 0.9rem;
      }
    }
  </style>
</head>
<body>

  <!-- Full Screen Container -->
  <div class="fullscreen-container">
    
    <!-- Background Shapes -->
    <div class="background-shapes">
      <div class="shape"></div>
      <div class="shape"></div>
      <div class="shape"></div>
    </div>
    
    <!-- Content Wrapper -->
    <div class="content-wrapper">
      
      <!-- Text Section (Left) -->
      <div class="text-section">
        <h1 class="error-title">PAGE NOT FOUND</h1>
        <p class="error-description">
          Oops! The page you're looking for doesn't exist. Let's get you back on track.
        </p>
        <div class="button-group">
          <a href="javascript:history.back()" class="back-button">
            <svg class="button-icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"></path>
            </svg>
            Go Back
          </a>
          <a href="/" class="error-button">
            <svg class="button-icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
            </svg>
            Home
          </a>
        </div>
      </div>
      
      <!-- Image Section (Right) -->
      <div class="image-section">
        <img src="assets/images/404.png" alt="404 Page Not Found" class="responsive-image">
      </div>
      
    </div>
    
  </div>

</body>
</html> --}}



<!DOCTYPE html>
<html lang="en" >
<!--begin::Head-->
<head>
    <base href=""/>
    <title>Laravel |         404
     </title>
    <meta name="csrf-token" content="">
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta name="csrf-token" content="">
    <!-- Primary Meta Tags -->
    <meta name="title" content="Vendor Login | Laravel Dashboard">
    <meta name="description" content="Login to your vendor dashboard to manage your clothing rental shop. Book products, generate invoices, track sales, and more with our smart rental software.">
    <meta name="keywords" content="rental clothing vendor login, rental dashboard, clothing rental software, manage rental shop, vendor portal, rental POS, invoice management">
    <meta name="author" content="Prince IT Solutions">
    <link rel="canonical" href="http://127.0.0.1:8000/blogsss"/>

    
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />


    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


    


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="//cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website"/>
    <meta property="og:locale" content="en_US"/>
    <meta property="og:title" content="Vendor Dashboard | Laravel"/>
    <meta property="og:description" content="Access your rental clothing vendor dashboard. Manage bookings, billing, and inventory efficiently."/>
    <meta property="og:url" content="http://127.0.0.1:8000/blogsss"/>
    <meta property="og:site_name" content="Laravel"/>
    <meta property="og:image" content="http://127.0.0.1:8000/assets/media/logos/frame.png">
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image"/>
    <meta name="twitter:title" content="Vendor Login | Laravel"/>
    <meta name="twitter:description" content="Login to your rental clothing vendor portal to manage sales, billing, and rentals."/>
    <meta name="twitter:image" content="http://127.0.0.1:8000/assets/media/logos/frame.png">

    <!-- Favicon -->
    
    
    <link rel="icon" href="http://127.0.0.1:8000/assets/media/logos/favicon.svg" type="image/x-icon"/>

    <link rel="canonical" href="http://127.0.0.1:8000/blogsss"/>

    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-dark.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">


    

    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700">
    <!--end::Fonts-->

    <!--begin::Global Stylesheets Bundle(used by all pages)-->
            <link rel="stylesheet" href="http://127.0.0.1:8000/assets/plugins/global/plugins.bundle.css">
            <link rel="stylesheet" href="http://127.0.0.1:8000/assets/css/style.bundle.css">
        <!--end::Global Stylesheets Bundle-->

    <!--begin::Vendor Stylesheets(used by this page)-->
        <!--end::Vendor Stylesheets-->

    <!--begin::Custom Stylesheets(optional)-->
        <!--end::Custom Stylesheets-->

    <!-- Livewire Styles --><style >[wire\:loading][wire\:loading], [wire\:loading\.delay][wire\:loading\.delay], [wire\:loading\.inline-block][wire\:loading\.inline-block], [wire\:loading\.inline][wire\:loading\.inline], [wire\:loading\.block][wire\:loading\.block], [wire\:loading\.flex][wire\:loading\.flex], [wire\:loading\.table][wire\:loading\.table], [wire\:loading\.grid][wire\:loading\.grid], [wire\:loading\.inline-flex][wire\:loading\.inline-flex] {display: none;}[wire\:loading\.delay\.none][wire\:loading\.delay\.none], [wire\:loading\.delay\.shortest][wire\:loading\.delay\.shortest], [wire\:loading\.delay\.shorter][wire\:loading\.delay\.shorter], [wire\:loading\.delay\.short][wire\:loading\.delay\.short], [wire\:loading\.delay\.default][wire\:loading\.delay\.default], [wire\:loading\.delay\.long][wire\:loading\.delay\.long], [wire\:loading\.delay\.longer][wire\:loading\.delay\.longer], [wire\:loading\.delay\.longest][wire\:loading\.delay\.longest] {display: none;}[wire\:offline][wire\:offline] {display: none;}[wire\:dirty]:not(textarea):not(input):not(select) {display: none;}:root {--livewire-progress-bar-color: #2299dd;}[x-cloak] {display: none !important;}</style>

    <link rel="manifest" href="http://127.0.0.1:8000/assets/manifest.json">
    <link rel="apple-touch-icon" href="http://127.0.0.1:8000/assets/media/logos/favicon.svg">
    <meta name="theme-color" content="#2d0637">

</head>
<!--end::Head-->

<!--begin::Body-->
<body class="app-blank" id="kt_app_body" data-kt-name="metronic">
    <!-- Loader Overlay -->
    <div id="pageLoader" style="
        position: fixed;
        z-index: 9999;
        background: rgba(255,255,255,0.2);
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    ">
        <img src="http://127.0.0.1:8000/assets/media/loader/loader_new.gif" alt="Loading..." style="width: 150px; height: 150px;" />
    </div>

<!--begin::Theme mode setup on page load-->
<script>var defaultThemeMode = "light"; var themeMode; if ( document.documentElement ) { if ( document.documentElement.hasAttribute("data-bs-theme-mode")) { themeMode = document.documentElement.getAttribute("data-bs-theme-mode"); } else { if ( localStorage.getItem("data-bs-theme") !== null ) { themeMode = localStorage.getItem("data-bs-theme"); } else { themeMode = defaultThemeMode; } } if (themeMode === "system") { themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light"; } document.documentElement.setAttribute("data-bs-theme", themeMode); }</script>
<!--end::Theme mode setup on page load-->

    <div id="kt_app_root">
        <style>
    body, html {
        margin: 0;
        padding: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        background-color: white; /* Black background to hide any potential gaps */
    }

    .error-container {
        position: relative;
        width: 100vw;
        height: 100vh;
        /* display: flex; */
        flex-direction: column;
    }

    .error-image {
        width: 100vw;
        height: 100vh;
    }

    .button-container {
        position: fixed;
        top: 50%;
        left: 0;
        transform: translateY(-50%);
        z-index: 9999;
        background: rgba(255, 255, 255, 0.95);
        padding: 68px;
        border-radius: 0 15px 15px 0;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-left: none;
    }
    
    
     /* Mobile: up to 424px */
    @media (max-width: 424px) {
        .mobile-image { display: block; }
        .tab-image, .desktop-image { display: none; }
        .button-container { 
            left: 0; 
            padding: 52px;
            max-width: 408px;
            border-radius: 0 15px 15px 0;
        }
        .button-container img {
            width: 272px;
            height: auto;
        }
        .button-container a {
            font-size: 34px;
            padding: 28px 40px;
            border-radius: 28px;
        }
    }

    /* Tablet: 425px to 1023px */
    @media (min-width: 450px) and (max-width: 1023px) {
        .tab-image { display: block; }
        .mobile-image, .desktop-image { display: none; }
        .button-container { 
            left: 0; 
            padding: 62px;
            max-width: 510px;
            border-radius: 0 15px 15px 0;
        }
        .button-container img {
            width: 340px;
            height: auto;
        }
        .button-container a {
            font-size: 40px;
            padding: 34px 52px;
            border-radius: 34px;
        }
    }

    /* Desktop: 1024px and above */
    @media (min-width: 1024px) {
        .desktop-image { display: block; }
        .mobile-image, .tab-image { display: none; }
        .button-container { 
            left: 0; 
            padding: 86px;
            max-width: 680px;
            border-radius: 0 15px 15px 0;
        }
        .button-container img {
            width: 408px;
            height: auto;
        }
        .button-container a {
            font-size: 48px;
            padding: 40px 68px;
            border-radius: 40px;
        }
    }
</style>

<div class="error-container">
    <!-- Mobile image -->
    <img src="assets/images/404.png" 
         alt="404 Fashion Error" 
         class="error-image mobile-image">
    
    <!-- Desktop image -->
    <img src="assets/images/404.png" 
         alt="404 Fashion Error" 
         class="error-image desktop-image">

       <!-- Tab image -->
    <img src="assets/images/404.png" 
         alt="404 Fashion Error" 
         class="error-image tab-image">
    

    <div class="button-container d-none text-start" id="back_button">
        <!-- Image on top -->
        <img src="assets/images/text-removebg-preview.png" alt="Back Image" class="mb-2" >

        <!-- Button below the image -->
        <a href="http://127.0.0.1:8000" class="btn btn-sm btn-primary">Return Home</a>
    </div>

</div>
<script>
    window.addEventListener('load', function () {
        const btn = document.getElementById('back_button');
        if (btn) btn.classList.remove('d-none');
    });
</script>
    </div>


<!--begin::Javascript-->
<!--begin::Global Javascript Bundle(mandatory for all pages)-->
    <script src="http://127.0.0.1:8000/assets/plugins/global/plugins.bundle.js"></script>
    <script src="http://127.0.0.1:8000/assets/js/scripts.bundle.js"></script>
    <script src="http://127.0.0.1:8000/assets/js/widgets.bundle.js"></script>
<!--end::Global Javascript Bundle-->

<!--begin::Vendors Javascript(used by this page)-->
<!--end::Vendors Javascript-->

<!--begin::Custom Javascript(optional)-->
<!--end::Custom Javascript-->
<!-- Livewire Scripts -->
<script >
    console.warn('Livewire: The published Livewire assets are out of date\n See: https://livewire.laravel.com/docs/installation#publishing-livewires-frontend-assets')
</script>
<script src="http://127.0.0.1:8000/vendor/livewire/livewire.js?id=df3a17f2"   data-csrf="" data-update-uri="/post-management-system/update" data-navigate-once="true"></script>
<!--end::Javascript-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
<script>hljs.highlightAll();</script>
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>


<script>

    document.addEventListener('livewire:init', () => {

        Livewire.on('success', (message) => {
            toastr.success(message);
        });

        Livewire.on('error', (message) => {
            toastr.error(message);
        });

        Livewire.on('swal', (message, icon, confirmButtonText) => {
            if (typeof icon === 'undefined') {
                icon = 'success';
            }
            if (typeof confirmButtonText === 'undefined') {
                confirmButtonText = 'Ok, got it!';
            }
            Swal.fire({
                text: message,
                icon: icon,
                buttonsStyling: false,
                confirmButtonText: confirmButtonText,
                customClass: {
                    confirmButton: 'btn btn-primary'
                }
            });
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const loader = document.getElementById('pageLoader');
        const exportBtn = document.getElementById('download_booked_order_report_btn');
        const buttons = [
            { id: 'download_report_btn', delay: 3000 },
            { id: 'download_excel_btn', delay: 3000 },
            { id: 'product_report_btn', delay: 3000 },
            { id: 'export_security_excel', delay: 2000 },
            { id: 'download_booked_order_report_btn', delay: 3000 },
            { id: 'download_sell_report_btn', delay: 3000 },
            { id: 'download_bill', delay: 3000, alert: true }
        ];
    
        function showLoader() {
            loader.style.display = 'flex';
            loader.style.opacity = '1';
        }

        function hideLoader() {
            loader.style.transition = 'opacity 0.3s ease';
            loader.style.opacity = '0';
            setTimeout(() => loader.style.display = 'none', 300);
        }

        // 🔁 Show loader on link clicks (not external)
        document.querySelectorAll('a[href]').forEach(link => {
            link.addEventListener('click', function (e) {
                const href = link.getAttribute('href');
                if (e.ctrlKey || e.metaKey) {
                    return; // Don't show loader
                }
                if (
                    href && 
                    !href.startsWith('#') &&
                    !href.startsWith('javascript:') &&
                    link.target !== '_blank'
                ) {
                    showLoader();
                }
            });
        });

        // 🔁 Show loader on form submits
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', () => showLoader());
        });
        if (exportBtn) {
            exportBtn.addEventListener('click', function (e) {
                // Optional: remove this if you still want to download via iframe
                e.preventDefault(); // Prevent default to handle iframe way

                const url = this.href;
                hideLoader(); // 🔥 Immediately hide loader

                // Trigger download via iframe (optional)
                const iframe = document.createElement('iframe');
                iframe.style.display = 'none';
                iframe.src = url;
                iframe.onload = function () {
                    iframe.remove();
                };
                document.body.appendChild(iframe);
            });
        }

        const attached = new Set();

        buttons.forEach(({ id, delay, alert }) => {
            const btn = document.getElementById(id);
            if (btn && !attached.has(id)) {
                attached.add(id);
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (alert) alert('hello');

                    const url = this.href;
                    showLoader();
                    setTimeout(hideLoader, delay);

                    const iframe = document.createElement('iframe');
                    iframe.style.display = 'none';
                    iframe.src = url;
                    iframe.onload = () => iframe.remove();
                    document.body.appendChild(iframe);
                });
            }
        });
        // 🔁 Show/hide loader for Livewire requests
        if (window.Livewire) {
            Livewire.hook('message.sent', () => showLoader());
            Livewire.hook('message.processed', () => hideLoader());
        }
        window.addEventListener('validation-failed', () => {
            hideLoader();
        });
        window.addEventListener('close-loader', () => {
            hideLoader();
        });
        window.addEventListener('show-loader', () => {
            console.log('show loader');
            showLoader();
        });
        ['success','error','warning','info','saved','deleted','updated', 'customer-updated','created','validation-failed','upload-complete','upload-error','file-too-large','session-expired','logout','redirect','notification','done'].forEach(e => window.addEventListener(e, () => hideLoader()));

        // ✅ Hide loader after page load
        window.addEventListener('load', () => {
            hideLoader(); 
        });
    });
</script>
<script>
  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register(http://127.0.0.1:8000/assets/service-worker.js)
      .then(() => console.log('Service Worker registered'));
  }
</script>

</body>
<!--end::Body-->

</html>
