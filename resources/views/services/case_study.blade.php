
@extends('layouts.app')

@section('content')
<section class="bg-[#eef1fc] py-16 px-4">
  <div class="max-w-7xl mx-auto text-center mb-12">
    <div class="inline-block text-center">
      <h2 class="text-3xl md:text-4xl font-bold text-blue-900">Case Study</h2>
      <div class="h-1 bg-blue-900 mt-2 mx-auto w-[90%]"></div>
    </div>
    <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
      Many regular suppliers make an effort to meet the demands of everyone. We give highly specific services.
    </p>
  </div>

  <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Card 1 -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
      <img src="{{ asset('assets/images/case_study/case-study-1.webp') }}?v={{ filemtime(public_path('assets/images/case_study/case-study-1.webp')) }}" alt="Design 1" class="w-full object-cover" loading="lazy" decoding="async">
    </div>

    <!-- Card 2 -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
      <img src="{{ asset('assets/images/case_study/case-study-2.webp') }}?v={{ filemtime(public_path('assets/images/case_study/case-study-2.webp')) }}" alt="Web Development" class="w-full object-cover" loading="lazy" decoding="async">
    </div>

    <!-- Card 3 -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
      <img src="{{ asset('assets/images/case_study/case-study-3.webp') }}?v={{ filemtime(public_path('assets/images/case_study/case-study-3.webp')) }}" alt="Laptop Photo" class="w-full object-cover" loading="lazy" decoding="async">
    </div>

    <!-- Card 4 -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
      <img src="{{ asset('assets/images/case_study/case-study-4.webp') }}?v={{ filemtime(public_path('assets/images/case_study/case-study-4.webp')) }}" alt="Web & Mobile" class="w-full object-cover" loading="lazy" decoding="async">
    </div>

    <!-- Card 5 -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
      <img src="{{ asset('assets/images/case_study/case-study-5.webp') }}?v={{ filemtime(public_path('assets/images/case_study/case-study-5.webp')) }}" alt="Portfolio Website" class="w-full object-cover" loading="lazy" decoding="async">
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
      <div class="border rounded-xl p-6 text-left hover:shadow-lg transition-shadow duration-300">
        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 mb-4">
          <svg class="w-6 h-6 text-[#38547c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M21 15a2 2 0 0 1-2 2h-4l-4 4v-4H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
          </svg>
        </div>
        <h3 class="font-semibold text-lg mb-1">Chat To Support</h3>
        <p class="text-sm text-gray-600 mb-1">We are here to support.</p>
        <a href="mailto:Support@princeitsolution.com" class="text-sm font-semibold text-black underline">
          Support@princeitsolution.com
        </a>
      </div>

      <!-- Card 2 -->
      <div class="border rounded-xl p-6 text-left hover:shadow-lg transition-shadow duration-300">
        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 mb-4">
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
      <div class="border rounded-xl p-6 text-left hover:shadow-lg transition-shadow duration-300">
        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 mb-4">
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
@endsection