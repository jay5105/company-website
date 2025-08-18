@extends('layouts.app')

@section('content')

<section class="py-8 px-4 bg-white">
  <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">
    <!-- Text Section -->
    <div>
      <h2 class="text-3xl font-bold mb-4 text-[#37517e]">Maintenance & Support</h2>
      <p class="text-gray-600 leading-relaxed">
        With our round-the-clock monitoring and assistance strategy, you may attain stability and growth.
        The time has come to match your evolving company objectives with Prince It.
      </p>
    </div>

    <!-- Diagram + Labels -->
    <div class="relative w-full h-[400px]">
      <img src="{{ asset('assets/images/support_maintenance/maintenance_support.png') }}?v={{ filemtime(public_path('assets/images/support_maintenance/maintenance_support.png')) }}" alt="Maintenance Diagram" class="absolute inset-0 w-full h-full object-contain pointer-events-none z-0" loading="lazy" decoding="async" />
    </div>
  </div>
</section>

<section class="bg-white py-16">
  <div class="max-w-7xl mx-auto px-4 text-center">
    <h2 class="text-3xl md:text-4xl font-bold text-[#37517e] relative inline-block after:block after:h-1 after:bg-[#37517e] after:mt-1 after:w-full">
      Services
    </h2>
    <p class="text-gray-600 mt-4 mb-12">
      Delivering tailored technology solutions to empower your business.
    </p>
  </div>

  <!-- Service Block 1 -->
  <div class="bg-[#eef3f8] py-12">
    <div class="max-w-7xl mx-auto px-4 md:flex md:items-stretch md:justify-between gap-8 text-left">
      <div class="md:w-1/2 mb-8 md:mb-0 flex items-center justify-center h-full text-center">
        <img src="{{ asset('assets/images/support_maintenance/service-2.webp') }}?v={{ filemtime(public_path('assets/images/support_maintenance/service-2.webp')) }}" alt="E-Commerce" class="mx-auto w-[50%] rounded-lg object-contain max-h-60" loading="lazy" decoding="async" />
      </div>
      <div class="md:w-1/2 flex flex-col justify-center h-full">
        <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
          Performance Monitoring
        </h3>
        <p class="text-gray-600 leading-relaxed">
          With our round-the-clock monitoring and assistance strategy, you may attain stability and growth. The time has come to match your evolving company objectives with Prince It.
        </p>
      </div>
    </div>
  </div>

  <!-- Service Block 2 -->
  <div class="py-12">
    <div class="max-w-7xl mx-auto px-4 md:flex md:items-stretch md:justify-between gap-8 text-left min-h-[260px]">
      <div class="md:w-1/2 flex flex-col justify-center h-full">
        <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
          Assured Privacy & Security
        </h3>
        <p class="text-gray-600 leading-relaxed">
          Protect your website from online threats. With a secure URL, dependable hosting, and trustworthy backups, you can be sure that your data is safe.
        </p>
      </div>
      <div class="md:w-1/2 mt-8 md:mt-0 flex items-center justify-center h-full text-center">
        <div class="flex justify-center gap-4 w-full">
          <img src="{{ asset('assets/images/support_maintenance/padlock.gif') }}?v={{ filemtime(public_path('assets/images/support_maintenance/padlock.gif')) }}" alt="Padlock" class="w-[25%] object-contain max-h-32 rounded-lg" loading="lazy" decoding="async" />
          <img src="{{ asset('assets/images/support_maintenance/folder.gif') }}?v={{ filemtime(public_path('assets/images/support_maintenance/folder.gif')) }}" alt="Folder" class="w-[25%] object-contain max-h-32 rounded-lg" loading="lazy" decoding="async" />
          <img src="{{ asset('assets/images/support_maintenance/durability.gif') }}?v={{ filemtime(public_path('assets/images/support_maintenance/durability.gif')) }}" alt="Durability" class="w-[25%] object-contain max-h-32 rounded-lg" loading="lazy" decoding="async" />
        </div>
      </div>
    </div>
  </div>

  <!-- Service Block 3 -->
  <div class="bg-[#eef3f8] py-12">
    <div class="max-w-7xl mx-auto px-4 md:flex md:items-stretch md:justify-between gap-8 text-left">
      <div class="md:w-1/2 mb-8 md:mb-0 flex items-center justify-center h-full text-center">
        <img src="{{ asset('assets/images/support_maintenance/service-3.webp') }}?v={{ filemtime(public_path('assets/images/support_maintenance/service-3.webp')) }}" alt="E-Commerce" class="mx-auto w-[50%] rounded-lg object-contain max-h-60" loading="lazy" decoding="async" />
      </div>
      <div class="md:w-1/2 flex flex-col justify-center h-full">
        <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
          Page Speed Optimization
        </h3>
        <p class="text-gray-600 leading-relaxed">
          Avoid making prospective clients wait on a sluggish website. Increase load times to improve their ability to interact with your brand.
        </p>
      </div>
    </div>
  </div>

  <!-- Service Block 4 -->
  <div class="py-12">
    <div class="max-w-7xl mx-auto px-4 md:flex md:items-stretch md:justify-between gap-8 text-left">
      <div class="md:w-1/2 flex flex-col justify-center h-full">
        <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
          Google Analytics Reporting
        </h3>
        <p class="text-gray-600 leading-relaxed">
          To identify your best-performing pages and acquire insightful knowledge about your company's objectives, use Google Analytics. Monitor conversions, comprehend user behavior, keep an eye on the appropriate audience, and much more.
        </p>
      </div>
      <div class="md:w-1/2 mt-8 md:mt-0 flex items-center justify-center h-full text-center">
        <img src="{{ asset('assets/images/support_maintenance/service-4.webp') }}?v={{ filemtime(public_path('assets/images/support_maintenance/service-4.webp')) }}" alt="Custom Website" class="mx-auto w-[50%] rounded-lg object-contain max-h-60" loading="lazy" decoding="async" />
      </div>
    </div>
  </div>

  <!-- Service Block 5 -->
  <div class="bg-[#eef3f8] py-12">
    <div class="max-w-7xl mx-auto px-4 md:flex md:items-stretch md:justify-between gap-8 text-left">
      <div class="md:w-1/2 mb-8 md:mb-0 flex items-center justify-center h-full text-center">
        <img src="{{ asset('assets/images/support_maintenance/service-4.webp') }}?v={{ filemtime(public_path('assets/images/support_maintenance/service-4.webp')) }}" alt="E-Commerce" class="mx-auto w-[50%] rounded-lg object-contain max-h-60" loading="lazy" decoding="async" />
      </div>
      <div class="md:w-1/2 flex flex-col justify-center h-full">
        <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
          E-Commerce Development
        </h3>
        <p class="text-gray-600 leading-relaxed">
          Take your business online with a powerful, secure, and easy-to-use e-commerce platform. From product catalogs to secure payment gateways, we provide e-commerce solutions that increase sales, improve user experience, and simplify inventory management, enabling your company to prosper in the digital marketplace.
        </p>
      </div>
    </div>
  </div>
</section>

@endsection
