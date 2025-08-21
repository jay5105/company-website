@extends('layouts.app') {{-- This tells Blade to use the layout --}}

@section('title', 'Home Page') {{-- Optional: This sets the page <title> if layout supports it --}}

@section('content') {{-- This matches @yield('content') from app.blade.php --}}

<!-- Hero Section with Enhanced Design -->
<section class="bg-gradient-to-br from-white via-blue-50 to-purple-50 w-full py-0 lg:py-20 relative overflow-hidden">
  <!-- Enhanced Background Decorative Elements -->
  <div class="absolute inset-0 pointer-events-none">
    <!-- Animated Top Right Blob -->
    <div class="absolute top-10 right-10 w-32 h-32 bg-gradient-to-br from-blue-200 to-purple-200 rounded-full opacity-40 blur-xl animate-pulse"></div>
    <!-- Animated Bottom Left Blob -->
    <div class="absolute bottom-10 left-10 w-40 h-40 bg-gradient-to-tr from-orange-200 to-pink-200 rounded-full opacity-30 blur-xl animate-bounce"></div>
    <!-- Animated Center Right Small Blob -->
    <div class="absolute top-1/2 right-20 w-16 h-16 bg-gradient-to-br from-green-200 to-blue-200 rounded-full opacity-35 blur-lg animate-spin"></div>
    <!-- New Floating Elements -->
    <div class="absolute top-1/4 left-1/4 w-8 h-8 bg-blue-300 rounded-full opacity-20 animate-ping"></div>
    <div class="absolute bottom-1/3 right-1/3 w-6 h-6 bg-purple-300 rounded-full opacity-25 animate-pulse"></div>
  </div>

  <div class="flex flex-col lg:flex-row items-center justify-between w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 xl:px-12 gap-8 lg:gap-12 relative z-10 custome_resposive">

    <!-- Left Side Text with Enhanced Styling -->
    <div id="text-section" class="w-full lg:w-1/2 space-y-6 text-center lg:text-left opacity-100 overflow-hidden relative transform transition-all duration-1000" style="transition: opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1), transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);">
      
      <!-- Text will be injected dynamically -->
      
      <!-- Enhanced Interactive Service Tags -->
      <div class="absolute top-0 right-0 opacity-0 hover:opacity-100 transition-all duration-700 group">
        <div class="flex flex-wrap gap-2">
          <span class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg transform hover:scale-110 transition-all duration-300">Web Development</span>
          <span class="bg-gradient-to-r from-purple-500 to-purple-600 text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg transform hover:scale-110 transition-all duration-300">Mobile Apps</span>
          <span class="bg-gradient-to-r from-green-500 to-green-600 text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg transform hover:scale-110 transition-all duration-300">UI/UX Design</span>
        </div>
      </div>

      <!-- Enhanced Floating Tech Icons -->
      <div class="absolute top-1/4 -right-4 opacity-0 hover:opacity-100 transition-all duration-700">
        <div class="bg-white shadow-2xl rounded-full p-3 border-2 border-blue-300 transform hover:scale-110 transition-all duration-300">
          <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
          </svg>
        </div>
      </div>

      <div class="absolute bottom-1/4 -left-4 opacity-0 hover:opacity-100 transition-all duration-700">
        <div class="bg-white shadow-2xl rounded-full p-3 border-2 border-orange-300 transform hover:scale-110 transition-all duration-300">
          <svg class="w-7 h-7 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
          </svg>
        </div>
      </div>

      <div class="absolute top-1/2 -right-8 opacity-0 hover:opacity-100 transition-all duration-700">
        <div class="bg-white shadow-2xl rounded-full p-3 border-2 border-green-300 transform hover:scale-110 transition-all duration-300">
          <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zM21 5a2 2 0 00-2-2h-4a2 2 0 00-2 2v12a4 4 0 004 4h4a2 2 0 002-2V5z"/>
          </svg>
        </div>
      </div>
    </div>

    <!-- Enhanced Right Side Image and Animation -->
    <div class="relative w-full max-w-[500px] lg:max-w-[600px] aspect-square mt-8 lg:mt-0 mx-auto border-gray-200 rounded-3xl p-8 bg-gradient-to-br from-white to-gray-50 shadow-2xl border transform hover:scale-105 transition-all duration-500">
      <!-- Enhanced Center Circle Background -->
      <div class="absolute bg-gradient-to-br from-blue-600 via-purple-600 to-blue-800 rounded-full w-[180px] h-[180px] sm:w-[220px] sm:h-[220px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-10 animate-pulse"></div>

      <!-- Enhanced Center Image -->
      <div class="absolute w-[320px] h-[320px] sm:w-[450px] sm:h-[450px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-20 flex items-center justify-center">
        <img
          id="center-image"
          src="{{ asset('assets/images/1/mockup.png') }}"
          alt="Center"
          loading="lazy"
          class="w-full h-full rounded-full object-contain transition-all duration-1000 ease-in-out opacity-100 transform hover:scale-110"
        />
      </div>

      <!-- Enhanced Border Circles -->
      <div class="absolute rounded-full border-2 border-blue-200 w-[260px] h-[260px] sm:w-[320px] sm:h-[320px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-10 animate-spin-slow"></div>
      <div class="absolute rounded-full border-2 border-purple-200 w-[340px] h-[340px] sm:w-[420px] sm:h-[420px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-10 animate-spin-slow-reverse"></div>

      <!-- Enhanced Floating Icons -->
      <div class="icon absolute w-10 h-10 sm:w-11 sm:h-11 lg:w-13 lg:h-13 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-30 bg-gradient-to-br from-blue-100 to-blue-200 rounded-full flex items-center justify-center shadow-xl border-2 border-white transform hover:scale-110 transition-all duration-300">
        <img src="assets/images/iqon/iqon_1.png" alt="Icon 1" loading="lazy" class="w-1/2 h-1/2 object-contain">
      </div>

      <div class="icon absolute w-10 h-10 sm:w-11 sm:h-11 lg:w-13 lg:h-13 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-30 bg-gradient-to-br from-blue-100 to-blue-200 rounded-full flex items-center justify-center shadow-xl border-2 border-white transform hover:scale-110 transition-all duration-300">
        <img src="assets/images/iqon/iqon_3.png" alt="Icon 2" loading="lazy" class="w-1/2 h-1/2 object-contain">
      </div>

      <div class="icon absolute w-10 h-10 sm:w-11 sm:h-11 lg:w-13 lg:h-13 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-30 bg-gradient-to-br from-orange-100 to-orange-200 rounded-full flex items-center justify-center shadow-xl border-2 border-white transform hover:scale-110 transition-all duration-300">
        <img src="assets/images/iqon/iqon_2.png" alt="Icon 3" loading="lazy" class="w-1/2 h-1/2 object-contain">
      </div>

      <div class="icon absolute w-10 h-10 sm:w-11 sm:h-11 lg:w-13 lg:h-13 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-30 bg-gradient-to-br from-orange-100 to-orange-200 rounded-full flex items-center justify-center shadow-xl border-2 border-white transform hover:scale-110 transition-all duration-300">
        <img src="assets/images/iqon/iqon_4.png" alt="Icon 4" loading="lazy" class="w-1/2 h-1/2 object-contain">
      </div>

      <!-- Enhanced Interactive Hover Elements -->
      <!-- Developer Button -->
      <div class="absolute top-1/4 left-1/4 z-40 opacity-0 hover:opacity-100 transition-all duration-700 group">
        <div class="relative">
          <!-- Enhanced Arrow Pointer -->
          <div class="absolute -top-2 -left-2 w-0 h-0 border-l-[8px] border-l-transparent border-b-[12px] border-b-orange-500 border-r-[8px] border-r-transparent transform rotate-45 animate-bounce"></div>
          <!-- Enhanced Button -->
          <button class="bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white px-5 py-2 rounded-full text-sm font-bold shadow-2xl transform hover:scale-110 transition-all duration-300">
            Developer
          </button>
        </div>
      </div>

      <!-- Designer Button -->
      <div class="absolute bottom-1/4 right-1/4 z-40 opacity-0 hover:opacity-100 transition-all duration-700 group">
        <div class="relative">
          <!-- Enhanced Arrow Pointer -->
          <div class="absolute -top-2 -left-2 w-0 h-0 border-l-[8px] border-l-transparent border-b-[12px] border-b-blue-500 border-r-[8px] border-r-transparent transform rotate-45 animate-bounce"></div>
          <!-- Enhanced Button -->
          <button class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-5 py-2 rounded-full text-sm font-bold shadow-2xl transform hover:scale-110 transition-all duration-300">
            Designer
          </button>
        </div>
      </div>

      <!-- Web Developer Button -->
      <div class="absolute top-1/3 right-1/3 z-40 opacity-0 hover:opacity-100 transition-all duration-700 group">
        <div class="relative">
          <!-- Enhanced Arrow Pointer -->
          <div class="absolute -top-2 -left-2 w-0 h-0 border-l-[8px] border-l-transparent border-b-[12px] border-b-green-500 border-r-[8px] border-r-transparent transform rotate-45 animate-bounce"></div>
          <!-- Enhanced Button -->
          <button class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-5 py-2 rounded-full text-sm font-bold shadow-2xl transform hover:scale-110 transition-all duration-300">
            Web Dev
          </button>
        </div>
      </div>

      <!-- Mobile Developer Button -->
      <div class="absolute bottom-1/3 left-1/3 z-40 opacity-0 hover:opacity-100 transition-all duration-700 group">
        <div class="relative">
          <!-- Enhanced Arrow Pointer -->
          <div class="absolute -top-2 -left-2 w-0 h-0 border-l-[8px] border-l-transparent border-b-[12px] border-b-purple-500 border-r-[8px] border-r-transparent transform rotate-45 animate-bounce"></div>
          <!-- Enhanced Button -->
          <button class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-5 py-2 rounded-full text-sm font-bold shadow-2xl transform hover:scale-110 transition-all duration-300">
            Mobile Dev
          </button>
        </div>
      </div>

    </div>
  </div>
  <div class="resposive">
  </div>  

</section>
  
<!-- Enhanced Trusted By Section -->
<section class="bg-gradient-to-r from-white to-blue-50 py-16 px-4 relative">
  <!-- Enhanced Background Pattern -->
  <div class="absolute inset-0 pointer-events-none opacity-10">
    <div class="absolute top-0 left-0 w-full h-full" style="background-image: radial-gradient(circle at 1px 1px, #38547c 1px, transparent 0); background-size: 20px 20px;"></div>
  </div>
  
  <div class="max-w-5xl mx-auto space-y-8 relative z-10">
    
    <!-- Enhanced Top Row: Icon, Text, Stars -->
    <div class="flex flex-wrap items-center gap-6 text-gray-700 justify-center">
      <!-- Enhanced Two User Icons -->
      <div class="flex items-center bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-3 rounded-full shadow-lg transform hover:scale-105 transition-all duration-300">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 mr-3 text-gray-600" fill="currentColor" viewBox="0 0 24 24">
          <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5C15 14.17 10.33 13 8 13zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
        </svg>
        <span class="text-xl font-bold">Trusted by our Clients</span>
      </div>

      <!-- Enhanced Rating -->
      <div class="flex items-center bg-gradient-to-r from-orange-50 to-orange-100 px-6 py-3 rounded-full shadow-lg transform hover:scale-105 transition-all duration-300">
        <span class="text-lg font-bold text-gray-700 mr-3">Excellent</span>
        <!-- Enhanced Stars -->
        <div class="flex items-center space-x-1">
          <svg class="w-6 h-6 text-orange-400 animate-pulse" fill="currentColor" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09L5.316 12 .634 7.91l6.179-.905L10 1l3.187 6.005 6.179.905L14.684 12l1.194 6.09z"/></svg>
          <svg class="w-6 h-6 text-orange-400 animate-pulse" fill="currentColor" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09L5.316 12 .634 7.91l6.179-.905L10 1l3.187 6.005 6.179.905L14.684 12l1.194 6.09z"/></svg>
          <svg class="w-6 h-6 text-orange-400 animate-pulse" fill="currentColor" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09L5.316 12 .634 7.91l6.179-.905L10 1l3.187 6.005 6.179.905L14.684 12l1.194 6.09z"/></svg>
          <svg class="w-6 h-6 text-orange-400 animate-pulse" fill="currentColor" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09L5.316 12 .634 7.91l6.179-.905L10 1l3.187 6.005 6.179.905L14.684 12l1.194 6.09z"/></svg>
          <svg class="w-6 h-6 text-orange-400 animate-pulse" fill="currentColor" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09L5.316 12 .634 7.91l6.179-.905L10 1l3.187 6.005 6.179.905L14.684 12l1.194 6.09z"/></svg>
        </div>
      </div>
    </div>

    <!-- Enhanced Supporting Text -->
    <div class="text-center">
      <p class="text-xl text-gray-700 font-semibold max-w-4xl mx-auto leading-relaxed">
        We help leaders, from Startups to Fortune 500, deliver technology on time and within budget
      </p>
    </div>

    <!-- Enhanced Decorative Line -->
    <div class="flex justify-center">
      <div class="w-32 h-2 bg-gradient-to-r from-blue-500 via-purple-500 to-blue-600 rounded-full animate-pulse"></div>
    </div>
  </div>
</section>

<!-- Enhanced JavaScript with Better Animations -->
<script>
  const icons = document.querySelectorAll('.icon');
  const image = document.getElementById('center-image');
  const textSection = document.getElementById('text-section');

  const imagePaths = [
    '/assets/images/1/mockup.png',
    '/assets/images/2/mockup.png',
    '/assets/images/3/mockup.png',
    '/assets/images/2/mockup.png'
  ];

  const textContents = [
    // 1st Block - Software Solutions with Enhanced Styling
    `<div class="w-full text-left">
      <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-6 custome_text">
        Scale Faster with 
        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600">Custom Software</span>
        <br class="hidden sm:block" />
        Solutions
      </h1>
      <p class="text-xl text-gray-600 leading-relaxed mb-8 max-w-2xl">
        From MVPs to enterprise systems, we build secure, scalable, and robust software to fuel your business growth.
      </p>
              <div class="flex flex-col sm:flex-row gap-4">
          <a href="{{ route('services.web') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white text-base font-bold rounded-full shadow-2xl hover:shadow-3xl transition-all duration-300 transform  group overflow-hidden">
            Build Now
            <svg class="ml-2 w-4 h-4 transition-all duration-300 group-hover:translate-x-1 group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
          </a>
          <a href="{{ route('contact') }}" class="inline-flex items-center px-6 py-3 border-2 border-gray-300 text-gray-700 text-base font-bold rounded-full hover:border-blue-600 hover:text-blue-600 transition-all duration-300 group hover:shadow-lg overflow-hidden">
            Learn More
            <svg class="ml-2 w-4 h-4 transition-all duration-300 group-hover:translate-x-1 group-hover:scale-110 opacity-0 group-hover:opacity-100" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
          </a>
        </div>
    </div>`,

    // 2nd Block - Web/App Development with Enhanced Styling
    `<div class="w-full text-left">
      <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-6 custome_text">
        Convert Clicks into 
        <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-600">Purchases</span>
        <br class="hidden sm:block" />
        with Our Services
      </h1>
      <p class="text-xl text-gray-600 leading-relaxed mb-8 max-w-2xl">
        Boost conversions effortlessly—turn clicks into purchases with our expert web and app development services!
      </p>
              <div class="flex flex-col sm:flex-row gap-4">
          <a href="{{ route('contact') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white text-base font-bold rounded-full shadow-2xl hover:shadow-3xl transition-all duration-300 transform overflow-hidden">
            Consult Prince IT 
            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
          </a>
          <a href="{{ route('services.web') }}" class="inline-flex items-center px-6 py-3 border-2 border-gray-300 text-gray-700 text-base font-bold rounded-full hover:border-purple-600 hover:text-purple-600 transition-all duration-300 hover:shadow-lg overflow-hidden">
            Explore Services
          </a>
        </div>
    </div>`,

    // 3rd Block - Digital Brand with Enhanced Styling
    `<div class="w-full text-left">
      <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-6 custome_text">
        Launch Your Digital 
        <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-teal-600">Brand</span>
        <br class="hidden sm:block" />
        with Impact
      </h1>
      <p class="text-xl text-gray-600 leading-relaxed mb-8 max-w-2xl">
        Elevate your online presence with our stunning designs and proven marketing strategies tailored to your goals.
      </p>
              <div class="flex flex-col sm:flex-row gap-4">
          <a href="{{ route('services.uiux') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-base font-bold rounded-full shadow-2xl hover:shadow-3xl transition-all duration-300 transform overflow-hidden">
            Explore Services
            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
          </a>
          <a href="{{ route('services.case') }}" class="inline-flex items-center px-6 py-3 border-2 border-gray-300 text-gray-700 text-base font-bold rounded-full hover:border-green-600 hover:text-green-600 transition-all duration-300 hover:shadow-lg overflow-hidden">
            View Portfolio
          </a>
        </div>
    </div>`,

    // 4th Block - Tech Solutions with Enhanced Styling
    `<div class="w-full text-left">
      <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-6 custome_text">
        Stay Ahead with 
        <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-600 to-red-600">Cutting-Edge</span>
        <br class="hidden sm:block" />
        Tech Solutions
      </h1>
      <p class="text-xl text-gray-600 leading-relaxed mb-8 max-w-2xl">
        Future-proof your business with AI, cloud, and automation tools engineered for success and efficiency.
      </p>
              <div class="flex flex-col sm:flex-row gap-4">
          <a href="{{ route('cloud') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-700 hover:to-orange-800 text-white text-base font-bold rounded-full shadow-2xl hover:shadow-3xl transition-all duration-300 transform  overflow-hidden">
            Get Started
            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
          </a>
          <a href="{{ route('contact') }}" class="inline-flex items-center px-6 py-3 border-2 border-gray-300 text-gray-700 text-base font-bold rounded-full hover:border-orange-600 hover:text-orange-600 transition-all duration-300 hover:shadow-lg overflow-hidden">
            Contact Us
          </a>
        </div>
    </div>`
  ];

  // Enhanced responsive radius calculation
  function getResponsiveRadius() {
    const screenWidth = window.innerWidth;
    if (screenWidth < 640) { // mobile
      return { outer: 140, middle: 110 };
    } else if (screenWidth < 1024) { // tablet
      return { outer: 170, middle: 130 };
    } else { // desktop
      return { outer: 210, middle: 160 };
    }
  }

  const pauseDuration = 3000;
  const moveDuration = 1500;

  function moveIcons(targetAngle) {
    const radius = getResponsiveRadius();
    icons.forEach((icon, index) => {
      let iconRadius = (index === 3) ? radius.middle : radius.outer;
      let angleOffset = (index === 3) ? 45 : index * 120;
      const angle = targetAngle + angleOffset;
      const x = iconRadius * Math.cos(angle * Math.PI / 180);
      const y = iconRadius * Math.sin(angle * Math.PI / 180);

      icon.style.transition = `all ${moveDuration}ms cubic-bezier(0.4, 0, 0.2, 1)`;
      icon.style.left = `calc(50% + ${x}px)`;
      icon.style.top = `calc(50% + ${y}px)`;
    });
  }

  function animateCycle() {
    const positions = [0, 90, 180, 270];
    let currentIndex = 0;

    moveIcons(positions[currentIndex]);
    textSection.innerHTML = textContents[currentIndex];

    setTimeout(() => {
      function next() {
        // Enhanced smooth fade out for both image and text
        image.style.transition = 'opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1), transform 0.8s cubic-bezier(0.4, 0, 0.2, 1)';
        textSection.style.transition = 'opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1), transform 0.8s cubic-bezier(0.4, 0, 0.2, 1)';

        image.classList.remove('opacity-100');
        image.classList.add('opacity-0');
        image.style.transform = 'scale(0.95)';
        textSection.classList.remove('opacity-100');
        textSection.classList.add('opacity-0');
        textSection.style.transform = 'translateY(20px)';

        setTimeout(() => {
          // Update content during fade out
          image.src = imagePaths[currentIndex];
          textSection.innerHTML = textContents[currentIndex];

          // Enhanced smooth fade in with slight upward movement
          setTimeout(() => {
            image.style.transition = 'opacity 1s cubic-bezier(0.4, 0, 0.2, 1), transform 1s cubic-bezier(0.4, 0, 0.2, 1)';
            textSection.style.transition = 'opacity 1s cubic-bezier(0.4, 0, 0.2, 1), transform 1s cubic-bezier(0.4, 0, 0.2, 1)';

            image.classList.replace('opacity-0', 'opacity-100');
            image.style.transform = 'scale(1)';
            textSection.classList.replace('opacity-0', 'opacity-100');
            textSection.style.transform = 'translateY(0)';

            moveIcons(positions[currentIndex]);
            currentIndex = (currentIndex + 1) % positions.length;
            setTimeout(next, pauseDuration + moveDuration);
          }, 200); // Enhanced delay for smoother transition
        }, 800); // Match the fade out duration
      }

      next();
    }, 50);
  }

  // Start the animation cycle
  animateCycle();
</script>


<section class="py-8 bg-white">
  <div class="max-w-7xl mx-auto px-4">
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-7 gap-4">

      @php
        $logos = [
          '1.png',
          '2.png',
          '3.png',
          '4.png',
          '5.png',
          '6.png',
          '7.png',
          '8.png',
          '9.png',
          '10.png',
          '11.png',
          '12.png',
          '13.png',
          '14.png',
        ];
      @endphp

      @foreach ($logos as $logo)
        <div class="bg-white border rounded-xl p-4 flex items-center justify-center shadow-sm trusted-logo-card">
          <img src="{{ asset('assets/images/trusted_section_image/' . $logo) }}" alt="Logo" loading="lazy" class="max-h-10 object-contain" />
        </div>
      @endforeach

    </div>
  </div>
</section>


{{-- <!-- Enhanced Why Prince IT Section -->
<section class="py-20 bg-gradient-to-br from-white via-blue-50 to-purple-50 relative overflow-hidden">
  <!-- Background Decorative Elements -->
  <div class="absolute inset-0 pointer-events-none">
    <div class="absolute top-10 right-10 w-32 h-32 bg-gradient-to-br from-blue-200 to-purple-200 rounded-full opacity-20 blur-xl animate-pulse"></div>
    <div class="absolute bottom-10 left-10 w-40 h-40 bg-gradient-to-tr from-orange-200 to-pink-200 rounded-full opacity-15 blur-xl animate-bounce"></div>
    <div class="absolute top-1/2 left-1/2 w-24 h-24 bg-gradient-to-br from-green-200 to-blue-200 rounded-full opacity-25 blur-lg animate-spin"></div>
  </div>

  <div class="max-w-7xl mx-auto px-4 relative z-10">
    
    <!-- Enhanced Header -->
    <div class="text-center mb-16">
      <h2 class="text-4xl md:text-5xl font-bold text-gradient-blue mb-6 animate-fade-in-up">
        Why Prince IT?
      </h2>
      
      <p class="text-xl text-gray-600 max-w-4xl mx-auto leading-relaxed animate-fade-in-up">
        At Prince IT Solution, we are dedicated to providing cutting-edge software solutions that are tailored to meet your specific business needs. Our innovative approach ensures that your digital projects are handled with precision and excellence, from web development to app creation.
      </p>
    </div>

    <!-- Enhanced Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
      
      @php
        $cards = [
          [
            'icon' => 'idea.gif',
            'title' => 'Qualified Experts',
            'desc' => 'Our team of seasoned professionals brings a wealth of experience in IT consulting, development, and support. We work collaboratively to understand your needs and implement solutions that empower your business.',
            'color' => 'blue'
          ],
          [
            'icon' => 'solution.gif',
            'title' => 'Customized Solution',
            'desc' => 'We offer customized IT solutions that align with your unique business goals. From software development to cloud services, we ensure our offerings are designed to meet your specific requirements.',
            'color' => 'purple'
          ],
          [
            'icon' => 'coding.gif',
            'title' => 'Cutting Edge Technology',
            'desc' => 'We leverage the latest tools and technologies to deliver robust, secure, and scalable solutions that give your business a competitive edge.',
            'color' => 'green'
          ],
          [
            'icon' => '24-hours-support.gif',
            'title' => 'Ongoing Support',
            'desc' => 'We believe in building long-term relationships. Our ongoing support ensures your systems run smoothly, so you can focus on what matters most.',
            'color' => 'orange'
          ]
        ];
      @endphp

      @foreach($cards as $index => $card)
        <div class="px-6 py-8 why-card card-enhanced hover-lift animate-fade-in-up" style="animation-delay: {{ $index * 0.1 }}s;">
          <!-- Enhanced Icon Container -->
          <div class="relative mx-auto mb-6 why-icon" style="max-height: 100px; max-width: 100px;">
            <div class="absolute inset-0 bg-gradient-to-br from-{{ $card['color'] }}-100 to-{{ $card['color'] }}-200 rounded-full shadow-lg animate-float"></div>
            <div class="absolute inset-2 bg-white rounded-full shadow-md"></div>
            <img src="{{ asset('assets/images/' . $card['icon']) }}" alt="{{ $card['title'] }}" class="absolute inset-4 w-3/4 h-3/4 object-contain mx-auto" />
          </div>
          
          <!-- Enhanced Content -->
          <div class="text-center">
            <h5 class="text-xl font-bold text-gray-800 mb-4">{{ $card['title'] }}</h5>
            <p class="text-gray-600 leading-relaxed">
              {{ $card['desc'] }}
            </p>
          </div>
        </div>
      @endforeach

    </div>
  </div>
</section> --}}
<section class="py-10 bg-white">
  <div class="max-w-7xl mx-auto px-4 text-left">
    
    <h2 class="text-3xl font-bold text-[#38547c] mb-3">
      Why Prince IT?
    </h2>
    
    <p class="text-gray-600 mb-10 max-w-3xl">
      At Prince IT Solution, we are dedicated to providing cutting-edge software solutions that are tailored to meet your specific business needs. Our innovative approach ensures that your digital projects are handled with precision and excellence, from web development to app creation.
    </p>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
      
      @php
        $cards = [
          [
            'icon' => 'idea.gif',
            'title' => 'Qualified Experts',
            'desc' => 'Our team of seasoned professionals brings a wealth of experience in IT consulting, development, and support. We work collaboratively to understand your needs and implement solutions that empower your business.'
          ],
          [
            'icon' => 'solution.gif',
            'title' => 'Customized Solution',
            'desc' => 'We offer customized IT solutions that align with your unique business goals. From software development to cloud services, we ensure our offerings are designed to meet your specific requirements.'
          ],
          [
            'icon' => 'coding.gif',
            'title' => 'Cutting Edge Technology',
            'desc' => 'We leverage the latest tools and technologies to deliver robust, secure, and scalable solutions that give your business a competitive edge.'
          ],
          [
            'icon' => '24-hours-support.gif',
            'title' => 'Ongoing Support',
            'desc' => 'We believe in building long-term relationships. Our ongoing support ensures your systems run smoothly, so you can focus on what matters most.'
          ]
        ];
      @endphp

      @foreach($cards as $card)
        <div class="px-3 why-card">
          <div class="relative mx-auto mb-3 why-icon" style="max-height: 80px; max-width: 80px;">
            <img src="{{ asset('assets/images/icon_background design.png') }}" alt="Icon Background" loading="lazy" class="w-full h-full object-contain scale-110" />
            <img src="{{ asset('assets/images/' . $card['icon']) }}" alt="{{ $card['title'] }}" loading="lazy" class="absolute inset-2 w-4/5 h-4/5 object-contain rounded-full mx-auto" />
          </div>
          <h5 class="text-lg font-bold text-gray-800 mb-2">{{ $card['title'] }}</h5>
          <p class="text-gray-600 text-sm">
            {{ $card['desc'] }}
          </p>
        </div>
      @endforeach

    </div>
  </div>
</section>

<section class="py-14 bg-white">
  <div class="max-w-[90rem] mx-auto px-6">
    <div class="flex flex-col lg:flex-row items-center gap-12">
      
      <!-- Left Side: Image -->
      <div class="w-full lg:w-1/2 text-center">
        <img src="{{ asset('assets/images/innovativeapproaches.png') }}" alt="Innovative Approaches" loading="lazy" class="mx-auto h-auto rounded-md " />
      </div>
      
      <!-- Right Side: Text -->
      <div class="w-full lg:w-[60%]">
        <h2 class="text-4xl md:text-5xl font-bold text-[#38547c] mb-6 leading-tight">
          Innovative Approaches
        </h2>
        <p class="text-gray-700 text-lg md:text-xl leading-relaxed">
          With a team of talented professionals, cutting-edge technology, and a customer-centric approach, we at Prince IT are committed to delivering exceptional results and empowering client success. As a solutions innovator, we act as a trusted partner in driving growth and unlocking new opportunities—through groundbreaking product design, optimized processes, and improved operational efficiency.
        </p>
      </div>

    </div>
  </div>
</section>




<section class="text-center py-16">
  <h2 class="text-3xl font-extrabold text-gray-800 mb-2">Our Services</h2>
  <p class="text-gray-600 mb-10">
    Delivering tailored technology solutions to empower your business.
  </p>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 px-6 max-w-7xl mx-auto">

    <!-- Card Template -->
    <a href="{{ route('services.web') }}" class="block">
      <div class="bg-white rounded-2xl p-6 shadow-md transform transition-all duration-300 group hover:scale-105 overflow-hidden service-card cursor-pointer">
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Web Development</h3>
     <div class="relative w-[60px] h-[60px] md:w-[75px] md:h-[75px] lg:w-[95px] lg:h-[95px] mx-auto flex items-center justify-center service-icon">
  <!-- Outer circle (light background) -->
  <div class="absolute inset-0 rounded-full bg-blue-100 opacity-60"></div>

  <!-- Inner circle -->
  <div class="absolute inset-[15%] rounded-full bg-blue-200"></div>

      <!-- Icon -->
      <div class="relative z-10 w-[19px] md:w-[23px] lg:w-[30px]">
        <img src="{{ asset('/assets/images/services/service-web-development.webp') }}" 
            alt="Professional Web Development Services Icon" 
            loading="lazy" 
            width="60" 
            height="60">
      </div>
    </div>
      
      <p class="text-sm text-gray-600 mt-2 transition-all duration-300 group-hover:line-clamp-none line-clamp-2">
        Our team of seasoned professionals builds robust and scalable websites tailored to your business goals using modern frameworks and agile methodologies.
      </p>
        </div>
      </a>

    <!-- UI/UX Design -->
    <a href="{{ route('services.uiux') }}" class="block">
      <div class="bg-white rounded-2xl p-6 shadow-md transform transition-all duration-300 group hover:scale-105 overflow-hidden service-card cursor-pointer">
        <h3 class="text-lg font-semibold text-gray-800 mb-2">UI/UX Design</h3>
        <div class="relative w-[60px] h-[60px] md:w-[75px] md:h-[75px] lg:w-[95px] lg:h-[95px] mx-auto flex items-center justify-center service-icon">
          <!-- Outer circle (light background) -->
          <div class="absolute inset-0 rounded-full bg-blue-100 opacity-60"></div>

          <!-- Inner circle -->
          <div class="absolute inset-[15%] rounded-full bg-blue-200"></div>

          <!-- Icon -->
          <div class="relative z-10 w-[19px] md:w-[23px] lg:w-[30px]">
            <img src="{{ asset('/assets/images/services/service-ui-ux-design.webp') }}" 
                alt="Professional Web Development Services Icon" 
                loading="lazy" 
                width="60" 
                height="60">
          </div>
        </div>
      <p class="text-sm text-gray-600 mt-2 transition-all duration-300 group-hover:line-clamp-none line-clamp-2">
        We offer customized IT solutions with a strong focus on intuitive, user-centric design experiences that elevate your product engagement and usability.
      </p>
        </div>
      </a>

    <!-- Digital Marketing -->
    <a href="{{ route('marketing') }}" class="block">
      <div class="bg-white rounded-2xl p-6 shadow-md transform transition-all duration-300 group hover:scale-105 overflow-hidden service-card cursor-pointer">
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Digital Marketing</h3>
      <div class="relative w-[60px] h-[60px] md:w-[75px] md:h-[75px] lg:w-[95px] lg:h-[95px] mx-auto flex items-center justify-center service-icon">
  <!-- Outer circle (light background) -->
        <div class="absolute inset-0 rounded-full bg-blue-100 opacity-60"></div>

        <!-- Inner circle -->
        <div class="absolute inset-[15%] rounded-full bg-blue-200"></div>

        <!-- Icon -->
        <div class="relative z-10 w-[19px] md:w-[23px] lg:w-[30px]">
          <img src="{{ asset('/assets/images/services/service-digital-marketing.webp') }}" 
              alt="Professional Web Development Services Icon" 
              loading="lazy" 
              width="60" 
              height="60">
        </div>
      </div>
      <p class="text-sm text-gray-600 mt-2 transition-all duration-300 group-hover:line-clamp-none line-clamp-2">
        We specialize in crafting custom, responsive websites and web applications that enhance your online presence and drive customer engagement through strategic campaigns.
      </p>
        </div>
      </a>

    <!-- Mobile App Development -->
    <a href="{{ route('services.app') }}" class="block">
      <div class="bg-white rounded-2xl p-6 shadow-md transform transition-all duration-300 group hover:scale-105 overflow-hidden service-card cursor-pointer">
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Mobile App Development</h3>
        <div class="relative w-[60px] h-[60px] md:w-[75px] md:h-[75px] lg:w-[95px] lg:h-[95px] mx-auto flex items-center justify-center service-icon">
          <!-- Outer circle (light background) -->
          <div class="absolute inset-0 rounded-full bg-blue-100 opacity-60"></div>

          <!-- Inner circle -->
          <div class="absolute inset-[15%] rounded-full bg-blue-200"></div>

          <!-- Icon -->
          <div class="relative z-10 w-[19px] md:w-[23px] lg:w-[30px]">
            <img src="{{ asset('/assets/images/services/service-mobile-app.webp') }}" 
                alt="Professional Web Development Services Icon" 
                loading="lazy" 
                width="60" 
                height="60">
          </div>
        </div>
              <p class="text-sm text-gray-600 mt-2 transition-all duration-300 group-hover:line-clamp-none line-clamp-2">
        We build scalable mobile apps with seamless UX, performance optimization, and reliable backend integrations tailored to your audience.
      </p>
        </div>
      </a>

  </div>
</section>

<section class="py-16 bg-white">
  <div class="container mx-auto px-4 flex flex-col md:flex-row items-center gap-12">
    
    <!-- Left Image -->
    <div class="w-full md:w-1/2">
      <img 
        src="{{ asset('/assets/images/company-overview.webp') }}" 
        alt="Enterprise Software Company" 
        loading="lazy"
        class="w-full max-w-md mx-auto md:mx-0 rounded-lg shadow-md"
      >
    </div>

    <!-- Right Content -->
    <div class="w-full md:w-1/2">
      <h2 class="text-2xl md:text-3xl font-bold text-[#38547c] mb-4">
        We Do As an Enterprise Software Company
      </h2>
      <div class="h-1 w-20 bg-[#38547c] mb-4"></div>
      <p class="text-gray-600 leading-relaxed text-base">
        Prince IT Solution – An Enterprise Software Company, has expertise in key
        technological domains. Over the decade, we have been serving our clients
        in very significant areas of various business models.
      </p>
    </div>

  </div>
</section>


<section class="bg-white py-16">
  <div class="max-w-6xl mx-auto px-4 text-center">
    
    <!-- Heading -->
    <h2 class="text-3xl md:text-4xl font-bold text-[#2f4880] mb-4">
      Our Approach
    </h2>
    <p class="text-gray-500 mb-12 max-w-2xl mx-auto">
      Delivering tailored technology solutions to empower your business.
    </p>

    <!-- Grid Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

      @php
        $steps = [
          [
            'title' => 'Analysis',
            'desc'  => 'Analysis of clients’ unique requirements and objectives. Conduct detailed discussions and gather specific information about their business needs and target audience.',
            'icon'  => 'assets/images/our_approach/Mask group-1.png',
          ],
          [
            'title' => 'Strategizing',
            'desc'  => 'Define a clear plan with project milestones, timelines, and resource allocation for successful execution.',
            'icon'  => 'assets/images/our_approach/Mask group-2.png',
          ],
          [
            'title' => 'Design',
            'desc'  => 'Design clean, functional interfaces based on research and user experience best practices.',
            'icon'  => 'assets/images/our_approach/Mask group-3.png',
          ],
          [
            'title' => 'Deployment',
            'desc'  => 'Launch and monitor the product ensuring it meets quality benchmarks and functions optimally in the live environment.',
            'icon'  => 'assets/images/our_approach/Mask group-4.png',
          ],
        ];
      @endphp

      @foreach ($steps as $index => $step)
        <div class="relative bg-white border border-[#38547c] rounded-xl px-6 py-8 text-left shadow-sm hover:shadow-md transition-shadow approach-card">
          <div class="absolute top-4 right-4 w-10 h-10 bg-gray-100 border-2 border-white rounded-full flex items-center justify-center font-bold text-[#2f4880]">
            {{ $index + 1 }}
          </div>
          <img src="{{ asset($step['icon']) }}" alt="{{ $step['title'] }} Icon" loading="lazy" class="w-10 h-10 mb-4 approach-icon" />
          <h4 class="text-lg font-semibold text-[#2f4880] mb-2">{{ $step['title'] }}</h4>
          <p class="text-gray-600 text-sm">
            {{ $step['desc'] }}
          </p>
        </div>
      @endforeach

    </div>
  </div>
</section>


<section class="py-16 bg-white">
  <div class="container mx-auto px-4 text-center">
    
    <!-- Heading -->
    <h2 class="text-2xl md:text-3xl font-bold text-[#38547c]">
      Diverse Industry Experience To Accelerate Your<br />
      Business Outcomes
    </h2>
    <div class="h-1 w-20 bg-[#38547c] mx-auto mt-3 mb-6"></div>

    <!-- Subheading -->
    <p class="text-gray-600 max-w-3xl mx-auto mb-12">
      Diversity unlocks innovation and drives market growth. You’ll be able to create programs, 
      projects, and public spaces that better meet the community’s interests and needs.
    </p>

    <!-- Swiper -->
    <div class="swiper industry-slider px-2">
      <div class="swiper-wrapper">

        @php
          $industries = [
            ['img' => 'original-1a3b070ffcf3084c3bfca5db04895ff9 (1).webp', 'label' => '🛍 Commerce'],
            ['img' => 'pexels-photo-1595391.webp', 'label' => '🎓 Education'],
            ['img' => 'pexels-cedric-fauntleroy-4270359.jpg', 'label' => '💊 Healthcare'],
            ['img' => 'temperature control - materials-2-1.webp', 'label' => '📦 Logistics'],
          ];
        @endphp

        @foreach (range(1, 3) as $i)
          @foreach ($industries as $industry)
          <div class="swiper-slide">
            <div class="relative overflow-hidden rounded-xl shadow-md group industry-card">
              <img 
                src="{{ asset('assets/images/' . $industry['img']) }}" 
                alt="{{ $industry['label'] }}" 
                loading="lazy"
                class="w-full h-56 object-cover group-hover:scale-105 transition-transform duration-300 industry-icon" 
              />
              <div class="absolute bottom-0 left-0 w-full bg-[#000000]/20 backdrop-blur-md p-2.5 text-white rounded-b-xl flex justify-start items-center">
                <p class="font-semibold">{{ $industry['label'] }}</p>
              </div>
            </div>
          </div>
          @endforeach
        @endforeach

      </div>
    </div>
  </div>
</section>

<section class="py-16 px-4 text-center" x-data="techTabs()">
  <h2 class="text-3xl md:text-4xl font-bold text-[#38547c]">
    Technologies We Work With
  </h2>

  <div class="h-1 w-20 bg-[#38547c] mx-auto mt-3 mb-6 rounded"></div>

  <p class="text-gray-500 max-w-2xl mx-auto mb-8">
    Our skilled development team uses the newest technology to turn your concepts into amazing apps and software.
  </p>

  <!-- Category Tabs -->
  <div class="flex justify-center flex-wrap gap-3 mb-10">
    <template x-for="cat in categories" :key="cat.name">
      <button
        @click="active = cat.name"
        x-text="cat.name"
        :class="active === cat.name
          ? 'bg-[#38547c] text-white'
          : 'bg-white text-gray-600 border border-gray-300 hover:!bg-[#f0ecf4]'"
        class="px-5 py-2 rounded-full font-medium transition-colors"
      ></button>
    </template>
  </div>

  <!-- Tech Cards -->
  <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6 max-w-6xl mx-auto">
    <template x-for="tech in filteredTechnologies" :key="tech.name">
      <div class="p-6 border rounded-xl bg-white shadow-sm">
        <img :src="tech.image" :alt="tech.name" loading="lazy" class="h-12 mx-auto mb-3" />
        <p class="font-medium text-gray-800" x-text="tech.name"></p>
      </div>
    </template>
  </div>
</section>

<script>
  function techTabs() {
    return {
      active: 'FrontEnd',
      categories: [
        { name: 'FrontEnd' },
        { name: 'BackEnd' },
        { name: 'Mobile' },
        { name: 'Database' },
        { name: 'Design' }
      ],
      technologies: [
        { name: 'HTML', image: 'assets/images/html.png', category: 'FrontEnd' },
        { name: 'CSS', image: 'assets/images/css-3.svg', category: 'FrontEnd' },
        { name: 'React', image: 'assets/images/React-icon.svg.png', category: 'FrontEnd' },
        { name: 'Vue', image: 'assets/images/Vue.js_Logo_2.png', category: 'FrontEnd' },
        { name: 'Next.js', image: 'assets/images/nextjs-icon.webp', category: 'FrontEnd' },
        { name: 'Nuxt.js', image: 'assets/images/nuxt.png', category: 'FrontEnd' },

        { name: 'Node.js', image: 'assets/images/Node.js_logo.png', category: 'BackEnd' },
        { name: 'Laravel', image: 'assets/images/laravel_logo.png', category: 'BackEnd' },

        { name: 'Flutter', image: 'assets/images/Flutter.png', category: 'Mobile' },
        { name: 'React Native', image: 'assets/images/react.png', category: 'Mobile' },

        { name: 'MySQL', image: 'assets/images/mysql.png', category: 'Database' },
        { name: 'MongoDB', image: 'assets/images/mongodb.png', category: 'Database' },

        { name: 'Figma', image: 'assets/images/Figma.png', category: 'Design' },
        { name: 'Adobe XD', image: 'assets/images/xd-logo.jpg', category: 'Design' }
      ],
      get filteredTechnologies() {
        return this.technologies.filter(t => t.category === this.active);
      }
    }
  }
</script>

<!-- Swiper JS -->
<section class="relative py-16 bg-white">
  <!-- Background World Map -->
  <div class="absolute inset-0 z-0 bg-[url('assets/images/map.png')] bg-center bg-no-repeat bg-contain opacity-95"></div>

  <div class="relative z-10 max-w-6xl mx-auto text-center px-4">
    
    <!-- Title -->
    <div class="inline-block text-center mb-6">
      <h2 class="text-3xl md:text-4xl font-bold text-[#2f4880]">Our Journey</h2>
      <span class="block h-[3px] bg-[#2f4880] mt-2 mx-auto w-[80%] rounded"></span>
    </div>

    <p class="text-gray-600 mx-auto mb-10">
      A journey is never measured by the miles you have traveled or the path you have taken, but by the marks that you left behind while walking toward the destination. Here are the proud marks we left:
    </p>

    <!-- Stats Box -->
    <div class="bg-[#d8dcec] rounded-none md:rounded-full px-6 py-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 md:gap-0 shadow-md">

      <!-- Stat 1 -->
      <div class="flex flex-col items-center justify-center space-y-2 journey-stat">
        <img src="{{ asset('assets/images/our_journey/group-1.png') }}" alt="Years Icon" loading="lazy" class="w-10 h-10">
        <h3 class="text-2xl font-bold text-[#2f4880] stat-number">2+</h3>
        <p class="text-sm text-[#2f4880]">Years of Excellence</p>
      </div>

      <!-- Stat 2 -->
      <div class="flex flex-col items-center justify-center space-y-2 journey-stat">
        <img src="{{ asset('assets/images/our_journey/group-2.png') }}" alt="IT Icon" loading="lazy" class="w-10 h-10">
        <h3 class="text-2xl font-bold text-[#2f4880] stat-number">10+</h3>
        <p class="text-sm text-[#2f4880]">IT Expert</p>
      </div>

      <!-- Stat 3 -->
      <div class="flex flex-col items-center justify-center space-y-2 journey-stat">
        <img src="{{ asset('assets/images/our_journey/group-3.png') }}" alt="Happy Clients Icon" loading="lazy" class="w-10 h-10">
        <h3 class="text-2xl font-bold text-[#2f4880] stat-number">100+</h3>
        <p class="text-sm text-[#2f4880]">Happy Clients</p>
      </div>

      <!-- Stat 4 -->
      <div class="flex flex-col items-center justify-center space-y-2 px-2 md:px-1 journey-stat">
        <img src="{{ asset('assets/images/our_journey/maskgroup.png') }}" alt="Project Icon" loading="lazy" class="w-10 h-10">
        <h3 class="text-2xl font-bold text-[#2f4880] stat-number">150+</h3>
        <p class="text-sm text-[#2f4880]">Project Delivered professional</p>
      </div>

    </div>
  </div>
</section>


<section
  class="w-full bg-cover bg-center bg-no-repeat py-16 px-4 text-center"
  style="background-image: url('{{ asset('assets/images/ourclient/ourclientbackground.webp') }}'); background-size: 100% auto;">
  <div class="max-w-4xl mx-auto bg-white bg-opacity-80 p-6 rounded-lg">
    <h2 class="text-3xl md:text-4xl font-bold text-blue-900">What Our Client Says</h2>
    <div class="w-24 h-1 bg-blue-900 mx-auto my-4"></div>
    <p class="text-gray-700 mb-12">
      Our Clients send us bunch of smilies with our services and we love them
    </p>

    <div class="relative swiper testimonial-swiper">
      <div class="swiper-wrapper">
        <!-- Slide 1 -->
        <div class="swiper-slide">
          <div class="flex flex-col items-center space-y-6 testimonial-card">
            <img src="{{ asset('assets/images/client/images_1.jpeg') }}" alt="Client" loading="lazy" class="w-24 h-24 rounded-full border-4 border-white shadow-md">
            <p class="text-gray-800 max-w-2xl">
              Great developer and understanding and very honest person to work with, he will make sure you are happy before taking your money. Worth giving a try to this man, would work again.
            </p>
            <div>
              <h4 class="text-lg font-semibold">Sarah Williams</h4>
              <p class="text-sm text-gray-500">US</p>
            </div>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="swiper-slide">
          <div class="flex flex-col items-center space-y-6 testimonial-card">
            <img src="{{ asset('assets/images/client/images_2.jpeg') }}" alt="Client" loading="lazy" class="w-24 h-24 rounded-full border-4 border-white shadow-md">
            <p class="text-gray-800 max-w-2xl">
              A wonderful experience! Super professional and kind. Always delivers on time. Would recommend to anyone needing quality work.
            </p>
            <div>
              <h4 class="text-lg font-semibold">Jane Doe</h4>
              <p class="text-sm text-gray-500">Canada</p>
            </div>
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="swiper-slide">
          <div class="flex flex-col items-center space-y-6 testimonial-card">
            <img src="{{ asset('assets/images/client/testimonial-2.jpg') }}" alt="Client" loading="lazy" class="w-24 h-24 rounded-full border-4 border-white shadow-md">
            <p class="text-gray-800 max-w-2xl">
              Very supportive and always available to help. Delivered on time and went the extra mile.
            </p>
            <div>
              <h4 class="text-lg font-semibold">Alex Johnson</h4>
              <p class="text-sm text-gray-500">UK</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Custom Arrows -->
      <div class="swiper-button-prev absolute top-1/2 left-0 transform -translate-y-1/2 z-10">
        <img src="{{ asset('assets/images/ourclient/arrow-left.svg') }}" alt="Prev" loading="lazy" class="h-10 w-10 ml-4 opacity-100 hover:opacity-100 transition duration-300">
      </div>
      <div class="swiper-button-next absolute top-1/2 right-0 transform -translate-y-1/2 z-10">
        <img src="{{ asset('assets/images/ourclient/arrow-right.svg') }}" alt="Next" loading="lazy" class="h-10 w-10 mr-4 opacity-100 hover:opacity-100 transition duration-300">
      </div>

      <!-- Pagination Dots -->
      <div class="swiper-pagination mt-4 flex justify-center !static"></div>
    </div>
  </div>
</section>

<section class="py-16 bg-white text-center">
  <div class="max-w-5xl mx-auto px-4">
    <!-- Heading -->
    <h2 class="text-3xl sm:text-4xl font-bold text-[#38547c] mb-2">
      Empower Your Business With Prince IT
    </h2>
    <div class="h-1 w-24 bg-[#38547c] mx-auto mb-4 rounded-full"></div>
    <p class="text-gray-600 mb-12">
      Prince IT Solution has a plan for everyone. Choose the one that best fits your business needs.
    </p>

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      
      <!-- Card 1 -->
      <div class="border rounded-xl p-6 text-left hover:shadow-lg transition-shadow duration-300 contact-card">
        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 mb-4 contact-icon">
          <svg class="w-6 h-6 text-[#38547c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M21 15a2 2 0 0 1-2 2h-4l-4 4v-4H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
          </svg>
        </div>
        <h3 class="font-semibold text-lg mb-1">Chat To Support</h3>
        <p class="text-sm text-gray-600 mb-1">We are here to support.</p>
        <a href="mailto:support@princeitsolution.com" class="text-sm font-semibold text-black underline break-words">
          support@princeitsolution.com
        </a>
      </div>

      <!-- Card 2 -->
      <div class="border rounded-xl p-6 text-left hover:shadow-lg transition-shadow duration-300 contact-card">
        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 mb-4 contact-icon">
          <svg class="w-6 h-6 text-[#38547c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/>
          </svg>
        </div>
        <h3 class="font-semibold text-lg mb-1">Visit us</h3>
        <p class="text-sm text-gray-600 mb-1">Visit our office Prince IT Solution.</p>
        {{-- <a href="#" class="text-sm font-semibold text-black underline">View On Google Map</a> --}}
            <a href="https://maps.app.goo.gl/pf7otaCmp6jQwfhk8" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-black underline hover:text-blue-600 transition-colors">View On Google Map</a>


      </div>

      <!-- Card 3 -->
      <div class="border rounded-xl p-6 text-left hover:shadow-lg transition-shadow duration-300 contact-card">
        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 mb-4 contact-icon">
          <svg class="w-6 h-6 text-[#38547c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.86 19.86 0 0 1-8.63-3.07 19.51 19.51 0 0 1-6-6A19.86 19.86 0 0 1 2.1 4.18 2 2 0 0 1 4.12 2h3a2 2 0 0 1 2 1.72 12.05 12.05 0 0 0 .6 2.57 2 2 0 0 1-.45 2.11l-1.27 1.27a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.05 12.05 0 0 0 2.57.6A2 2 0 0 1 22 16.92z"/>
          </svg>
        </div>
        <h3 class="font-semibold text-lg mb-1">Call us</h3>
        <p class="text-sm text-gray-600 mb-1">Mon–Fri from 9am to 6pm.</p>
        <a href="tel:+919023796107" class="text-sm font-semibold text-black underline">91+ 90237 96107</a>
      </div>

    </div>
  </div>
</section>

@include('partials.faq-section')

@endsection