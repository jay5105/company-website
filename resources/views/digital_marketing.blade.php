
@extends('layouts.app')

@section('content')
<section class="bg-white py-16 px-4">
  <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center gap-12">
    
    <div class="relative w-fit mx-auto">
      <!-- Laptop Image -->
      <img src="{{ asset('assets/images/digital_marketing/digital_marketing.png') }}?v={{ filemtime(public_path('assets/images/digital_marketing/digital_marketing.png')) }}" alt="Laptop" loading="lazy" decoding="async" 
           class="relative z-10 w-64 sm:w-72 md:w-80 lg:w-[500px]">
    </div>

    <!-- Right: Text Content -->
    <div class="w-full lg:w-1/2 text-left space-y-5">
      <h1 class="text-3xl md:text-4xl font-extrabold leading-tight text-gray-800">
        Elevate your brand with<br> <span class="text-blue-800">PrinceIT's</span> marketing expertise.
      </h1>
      <p class="text-gray-500 text-base md:text-lg">
        Prince IT Solution offers comprehensive digital marketing services, including SEO, social media management, content creation, and PPC campaigns, to boost your online presence and drive business growth.
      </p>
    </div>
  </div>
</section>

<section class="bg-white py-16">
  <div class="max-w-7xl mx-auto px-4 text-center">
    <h2 class="text-3xl md:text-4xl font-bold text-[#37517e] relative inline-block 
               after:block after:h-1 after:bg-[#37517e] after:mt-1 after:w-full">
      Services
    </h2>
    <p class="text-gray-600 mt-4 mb-12">
      Delivering tailored technology solutions to empower your business.
    </p>
  </div>

  <!-- Mobile App Marketing -->
  <div class="bg-[#eef3f8] py-12">
    <div class="max-w-7xl mx-auto px-4 md:flex md:items-center md:justify-between gap-8 text-left">
      <div class="md:w-1/2">
        <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
          Mobile App Marketing
        </h3>
        <p class="text-gray-600 leading-relaxed">
          Unlock the potential of more robust client relationships. Initiate with Prince IT to provide outstanding assistance and generate excitement, guaranteeing a positive reaction right away.
        </p>
      </div>
      <div class="md:w-1/2 mt-8 md:mt-0 text-center">
        <img src="{{ asset('assets/images/digital_marketing/marketing-2.webp') }}?v={{ filemtime(public_path('assets/images/digital_marketing/marketing-2.webp')) }}" alt="Custom Website" class="mx-auto w-[70%] rounded-lg" loading="lazy" decoding="async" />
      </div>
    </div>
  </div>

  <!-- Social Media Marketing -->
  <div class="max-w-7xl mx-auto px-4 py-12 md:flex md:items-center md:justify-between gap-8 text-left">
    <div class="md:w-1/2 mb-8 md:mb-0 text-center">
      <img src="{{ asset('assets/images/digital_marketing/marketing-3.webp') }}?v={{ filemtime(public_path('assets/images/digital_marketing/marketing-3.webp')) }}" alt="Custom Website" class="mx-auto w-[50%] rounded-lg" loading="lazy" decoding="async" />
    </div>
    <div class="md:w-1/2">
      <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
        Social Media Marketing
      </h3>
      <p class="text-gray-600 leading-relaxed">
        Social media marketing can help you build stronger consumer relationships and increase brand recognition. Increase satisfaction by employing social media marketing to keep your audience interested by energizing your channels with eye-catching imagery and staying ahead of trends.
      </p>
    </div>
  </div>

  <!-- Google Advertising -->
  <div class="bg-[#eef3f8] py-12">
    <div class="max-w-7xl mx-auto px-4 md:flex md:items-center md:justify-between gap-8 text-left">
      <div class="md:w-1/2">
        <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
          Google Advertising
        </h3>
        <p class="text-gray-600 leading-relaxed">
          Use Google Ads to reach the appropriate audience at the right moment. Take use of Google's extensive reach to manage campaigns, keep expenses under control, and convert leads into sales. Add product details to your advertising to improve lead generation and provide consumers the information they need to make wise selections.
        </p>
      </div>
      <div class="md:w-1/2 mt-8 md:mt-0 text-center">
        <img src="{{ asset('assets/images/digital_marketing/marketing-4.webp') }}?v={{ filemtime(public_path('assets/images/digital_marketing/marketing-4.webp')) }}" alt="Custom Website" class="mx-auto w-[50%] rounded-lg" loading="lazy" decoding="async" />
      </div>
    </div>
  </div>

  <!-- Search Engine Optimization -->
  <div class="max-w-7xl mx-auto px-4 py-12 md:flex md:items-center md:justify-between gap-8 text-left">
    <div class="md:w-1/2 mb-8 md:mb-0 text-center">
      <img src="{{ asset('assets/images/digital_marketing/testing.webp') }}?v={{ filemtime(public_path('assets/images/digital_marketing/testing.webp')) }}" alt="E-Commerce" class="mx-auto w-[50%] rounded-lg" loading="lazy" decoding="async" />
    </div>
    <div class="md:w-1/2">
      <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
        Search Engine Optimization
      </h3>
      <p class="text-gray-600 leading-relaxed">
        Use Prince IT's SEO to increase your internet visibility. Improve exposure, boost traffic, and boost conversions by optimizing your website and constructing high-quality backlinks for long-term expansion.
      </p>
    </div>
  </div>
</section>
@endsection