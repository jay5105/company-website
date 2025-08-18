@extends('layouts.app')

@section('content')
<section class="bg-white py-16 px-4">
  <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center gap-12">
    
    <!-- 👨‍💻 Image + Circle -->
    <div class="relative w-fit mx-auto">
      <div class="absolute top-1/2 left-1/2 
                  w-40 h-40 sm:w-48 sm:h-48 md:w-56 md:h-56 
                  bg-[#2C3D6C] rounded-full z-0 
                  transform -translate-x-1/2 -translate-y-1/2">
      </div>
      <img src="{{ asset('assets/images/3/mockup.png') }}?v={{ filemtime(public_path('assets/images/3/mockup.png')) }}" alt="Laptop" loading="lazy" decoding="async" 
           class="relative z-10 w-64 sm:w-72 md:w-80 lg:w-[400px]">
      <div class="absolute -bottom-1">
        <div class="text-sm text-[#2f4880] leading-3 space-y-[2px]">
          <div class="space-x-1"><span>+</span><span>+</span><span>+</span></div>
          <div class="space-x-1"><span>+</span><span>+</span><span>+</span></div>
        </div>
      </div>
    </div>

    <!-- 📝 Text Section -->
    <div class="w-full lg:w-1/2 text-left space-y-5">
      <h1 class="text-3xl md:text-4xl font-extrabold leading-tight text-gray-800">
        Create Your <span class="text-blue-800">Web Application</span><br>
        Using The Latest Technologies<br>
        And Proven, Reliable Tools.
      </h1>
      <p class="text-gray-500 text-base md:text-lg">
        At Prince IT Solution, we specialize in creating high-performance<br class="hidden md:block">
        websites that are suited to your specific business needs.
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

  <!-- Service Block 1 -->
  <div class="bg-[#eef3f8] py-12">
    <div class="max-w-7xl mx-auto px-4 md:flex md:items-center md:justify-between gap-8 text-left">
      <div class="md:w-1/2">
        <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
          Custom Website Development
        </h3>
        <p class="text-gray-600 leading-relaxed">
          At Prince IT Solution, we specialize in creating custom web applications that match your specific company needs...
        </p>
      </div>
      <div class="md:w-1/2 mt-8 md:mt-0 text-center">
        <img src="{{ asset('assets/images/service-2.webp') }}?v={{ filemtime(public_path('assets/images/service-2.webp')) }}" alt="Custom Website" class="mx-auto w-[50%] rounded-lg" loading="lazy" decoding="async" />
      </div>
    </div>
  </div>

  <!-- Service Block 2 -->
  <div class="max-w-7xl mx-auto px-4 py-12 md:flex md:items-center md:justify-between gap-8 text-left">
    <div class="md:w-1/2 mb-8 md:mb-0 text-center">
      <img src="{{ asset('assets/images/service-3.webp') }}?v={{ filemtime(public_path('assets/images/service-3.webp')) }}" alt="E-Commerce" class="mx-auto w-[50%] rounded-lg" loading="lazy" decoding="async" />
    </div>
    <div class="md:w-1/2">
      <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
        E-Commerce Development
      </h3>
      <p class="text-gray-600 leading-relaxed">
        Take your business online with a powerful, secure, and easy-to-use e-commerce platform...
      </p>
    </div>
  </div>

  <!-- Service Block 3 -->
  <div class="bg-[#eef3f8] py-12">
    <div class="max-w-7xl mx-auto px-4 md:flex md:items-center md:justify-between gap-8 text-left">
      <div class="md:w-1/2">
        <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
          Custom Website Development
        </h3>
        <p class="text-gray-600 leading-relaxed">
          At Prince IT Solution, we specialize in creating custom web applications that match your specific company needs...
        </p>
      </div>
      <div class="md:w-1/2 mt-8 md:mt-0 text-center">
        <img src="{{ asset('assets/images/service-4.webp') }}?v={{ filemtime(public_path('assets/images/service-4.webp')) }}" alt="Custom Website" class="mx-auto w-[50%] rounded-lg" loading="lazy" decoding="async" />
      </div>
    </div>
  </div>

  <!-- Service Block 4 -->
  <div class="max-w-7xl mx-auto px-4 py-12 md:flex md:items-center md:justify-between gap-8 text-left">
    <div class="md:w-1/2 mb-8 md:mb-0 text-center">
      <img src="{{ asset('assets/images/service-5.webp') }}?v={{ filemtime(public_path('assets/images/service-5.webp')) }}" alt="E-Commerce" class="mx-auto w-[50%] rounded-lg" loading="lazy" decoding="async" />
    </div>
    <div class="md:w-1/2">
      <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
        E-Commerce Development
      </h3>
      <p class="text-gray-600 leading-relaxed">
        Take your business online with a powerful, secure, and easy-to-use e-commerce platform...
      </p>
    </div>
  </div>

  <!-- Service Block 5 -->
  <div class="bg-[#eef3f8] py-12">
    <div class="max-w-7xl mx-auto px-4 md:flex md:items-center md:justify-between gap-8 text-left">
      <div class="md:w-1/2">
        <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
          Custom Website Development
        </h3>
        <p class="text-gray-600 leading-relaxed">
          At Prince IT Solution, we specialize in creating custom web applications that match your specific company needs...
        </p>
      </div>
      <div class="md:w-1/2 mt-8 md:mt-0 text-center">
        <img src="{{ asset('assets/images/service-6.webp') }}?v={{ filemtime(public_path('assets/images/service-6.webp')) }}" alt="Custom Website" class="mx-auto w-[50%] rounded-lg" loading="lazy" decoding="async" />
      </div>
    </div>
  </div>

  <!-- Service Block 6 -->
  <div class="max-w-7xl mx-auto px-4 py-12 md:flex md:items-center md:justify-between gap-8 text-left">
    <div class="md:w-1/2 mb-8 md:mb-0 text-center">
      <img src="{{ asset('assets/images/67cfcecae72ddc91ee8acc76_6753fef3aeec67055c6c3282_122._20Employee_20Transport_20Management_20Software_202025_20Complete_20Guide_20.webp') }}" alt="E-Commerce" class="mx-auto w-[50%] rounded-lg" />
    </div>
    <div class="md:w-1/2">
      <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
        E-Commerce Development
      </h3>
      <p class="text-gray-600 leading-relaxed">
        Take your business online with a powerful, secure, and easy-to-use e-commerce platform...
      </p>
    </div>
  </div>
</section>


@endsection