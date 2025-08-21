@extends('layouts.app')

@section('content')
<section class="bg-white py-20 px-4">
  <div class="max-w-4xl mx-auto text-center">
    <!-- Heading -->
    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 leading-tight">
      Our purpose is to assist your company <br class="hidden sm:block" />
      <span class="relative inline-block">
        in redefining success.
        <span class="block h-[2px] w-16 bg-gray-600 mt-2 mx-auto"></span>
      </span>
    </h2>

    <!-- Subheading -->
    <p class="mt-6 text-gray-600 text-lg max-w-2xl mx-auto">
      Boost conversions effortlessly—turn clicks into purchases with
      our expert web and app development services!
    </p>

    <!-- CTA Button -->
    <div class="mt-8">
      <a
        href="{{ url('/contact') }}"
        class="inline-flex items-center px-6 py-3 bg-[#2f4880] hover:bg-[#30b474] text-white rounded-full shadow-md transition duration-300"
      >
        Get in Touch
        <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
          viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
        </svg>
      </a>
    </div>

    <!-- Decorative dots (bottom right) -->
    <div class="mt-12 flex justify-end pr-6">
      <div class="text-sm text-[#2f4880] leading-3 space-y-[2px]">
        <div class="space-x-1"><span>+</span><span>+</span><span>+</span></div>
        <div class="space-x-1"><span>+</span><span>+</span><span>+</span></div>
      </div>
    </div>
  </div>
</section>

<!-- Section: Stats & Introduction -->
<section class="bg-white relative py-20 px-4">
  <!-- Background Map -->
     <div class="absolute inset-0 z-0">
      <img src="{{ asset('assets/images/map.png') }}?v={{ filemtime(public_path('assets/images/map.png')) }}" alt="Map Background" loading="lazy" decoding="async"
           class="w-full h-full object-contain opacity-95" />
    </div>


  <!-- Content -->
  <div class="max-w-7xl mx-auto relative z-10 grid md:grid-cols-2 gap-12 items-center">
    
    <!-- Left Content -->
    <div>
      <h2 class="text-3xl md:text-4xl font-bold text-[#2f4880] mb-4">
        We Are Shaping The Future Of IT
      </h2>
      <div class="w-20 h-[2px] bg-[#2f4880] mb-6"></div>
      <p class="text-gray-600 leading-relaxed">
        A journey is never measured by the miles you have traveled or the path you have taken, but by the marks that you left behind while walking toward the destination. Here are the proud marks we left:
      </p>
    </div>

    <!-- Right Stats Cards -->
    <div class="grid grid-cols-2 gap-6">
      <!-- Card 1 -->
      <div class="bg-white p-6 rounded-xl shadow-md text-center space-y-2">
        <div class="text-[#2f4880] text-3xl">
          <i class="bi bi-person-check"></i>
        </div>
        <h3 class="text-2xl font-semibold text-[#2f4880]">2+</h3>
        <p class="text-gray-500 text-sm">Years of Excellence</p>
      </div>

      <!-- Card 2 -->
      <div class="bg-white p-6 rounded-xl shadow-md text-center space-y-2">
        <div class="text-[#2f4880] text-3xl">
          <i class="bi bi-person-badge"></i>
        </div>
        <h3 class="text-2xl font-semibold text-[#2f4880]">10+</h3>
        <p class="text-gray-500 text-sm">IT Expert</p>
      </div>

      <!-- Card 3 -->
      <div class="bg-white p-6 rounded-xl shadow-md text-center space-y-2">
        <div class="text-[#2f4880] text-3xl">
          <i class="bi bi-emoji-smile"></i>
        </div>
        <h3 class="text-2xl font-semibold text-[#2f4880]">100+</h3>
        <p class="text-gray-500 text-sm">Happy Clients</p>
      </div>

      <!-- Card 4 -->
      <div class="bg-white p-6 rounded-xl shadow-md text-center space-y-2">
        <div class="text-[#2f4880] text-3xl">
          <i class="bi bi-gear-wide-connected"></i>
        </div>
        <h3 class="text-2xl font-semibold text-[#2f4880]">150+</h3>
        <p class="text-gray-500 text-sm">Project Delivered</p>
      </div>
    </div>
  </div>
</section>
<section class="bg-white py-16 px-4">
  <div class="max-w-7xl mx-auto" x-data="{ tab: 'vision' }">
    <div class="grid grid-cols-1 md:grid-cols-[240px_1px_1fr] gap-10 md:gap-20">

      <!-- Left Column (Tabs) -->
      <div class="space-y-6">
        <!-- Our Vision -->
        <button @click="tab = 'vision'"
          :class="tab === 'vision' 
              ? 'flex items-center gap-4 w-full text-left font-semibold text-[#2f4880]' 
              : 'flex items-center gap-4 w-full text-left text-gray-600'">
          <div class="w-10 h-10 rounded-full flex items-center justify-center bg-gray-100">
            <i class="bi bi-eye text-xl text-[#2f4880]"></i>
          </div>
          Our Vision
          <i class="bi bi-chevron-right ml-auto text-gray-400"></i>
        </button>

        <!-- Our Mission -->
        <button @click="tab = 'mission'"
          :class="tab === 'mission' 
              ? 'flex items-center gap-4 w-full text-left font-semibold text-[#2f4880]' 
              : 'flex items-center gap-4 w-full text-left text-gray-600'">
          <div class="w-10 h-10 rounded-full flex items-center justify-center bg-gray-100">
            <i class="bi bi-bullseye text-xl text-[#2f4880]"></i>
          </div>
          Our Mission
          <i class="bi bi-chevron-right ml-auto text-gray-400"></i>
        </button>

        <!-- Our Commitment -->
        <button @click="tab = 'commitment'"
          :class="tab === 'commitment' 
              ? 'flex items-center gap-4 w-full text-left font-semibold text-[#2f4880]' 
              : 'flex items-center gap-4 w-full text-left text-gray-600'">
          <div class="w-10 h-10 rounded-full flex items-center justify-center bg-gray-100">
            {{-- <i class="bi bi-handshake text-xl text-[#2f4880]"></i> --}}
            <i class="bi bi-hand-thumbs-up text-xl text-[#2f4880]"></i>
          </div>
          Our Commitment
          <i class="bi bi-chevron-right ml-auto text-gray-400"></i>
        </button>

        <!-- Core Values -->
        <button @click="tab = 'values'"
          :class="tab === 'values' 
              ? 'flex items-center gap-4 w-full text-left font-semibold text-[#2f4880]' 
              : 'flex items-center gap-4 w-full text-left text-gray-600'">
          <div class="w-10 h-10 rounded-full flex items-center justify-center bg-gray-100">
            <i class="bi bi-heart text-xl text-[#2f4880]"></i>
          </div>
          Core Values
          <i class="bi bi-chevron-right ml-auto text-gray-400"></i>
        </button>
      </div>

      <!-- Center Divider (Desktop only) -->
      <div class="hidden md:flex justify-center">
        <div class="w-[1px] h-full bg-gradient-to-b from-transparent via-gray-300 to-transparent"></div>
      </div>

      <!-- Right Column (Content) -->
      <div class="space-y-6">
        <!-- Our Vision -->
        <div x-show="tab === 'vision'" x-transition>
          <h3 class="text-lg font-bold text-[#2f4880] mb-2">
            <span class="inline-block w-2 h-2 bg-[#2f4880] rounded-full mr-2"></span>
            Our Vision
          </h3>
          <hr class="mb-4 border-gray-300">
          <p class="text-gray-600 leading-relaxed">
            To be a leading force in the IT industry, transforming organizations with innovative solutions and great service. We foresee a future in which technology smoothly integrates into everyday life, allowing businesses to realize their full potential.
          </p>
        </div>

        <!-- Our Mission -->
        <div x-show="tab === 'mission'" x-transition>
          <h3 class="text-lg font-bold text-[#2f4880] mb-2">
            <span class="inline-block w-2 h-2 bg-[#2f4880] rounded-full mr-2"></span>
            Our Mission
          </h3>
          <hr class="mb-4 border-gray-300">
          <p class="text-gray-600 leading-relaxed">
            Our mission is to empower clients by delivering cutting-edge technology solutions that improve productivity, efficiency, and competitive advantage.
          </p>
        </div>

        <!-- Our Commitment -->
        <div x-show="tab === 'commitment'" x-transition>
          <h3 class="text-lg font-bold text-[#2f4880] mb-2">
            <span class="inline-block w-2 h-2 bg-[#2f4880] rounded-full mr-2"></span>
            Our Commitment
          </h3>
          <hr class="mb-4 border-gray-300">
          <p class="text-gray-600 leading-relaxed">
            We are committed to excellence, integrity, and continuous improvement in every project we undertake, ensuring long-term partnerships with our clients.
          </p>
        </div>

        <!-- Core Values -->
        <div x-show="tab === 'values'" x-transition>
          <h3 class="text-lg font-bold text-[#2f4880] mb-2">
            <span class="inline-block w-2 h-2 bg-[#2f4880] rounded-full mr-2"></span>
            Core Values
          </h3>
          <hr class="mb-4 border-gray-300">
          <p class="text-gray-600 leading-relaxed">
            Innovation, transparency, accountability, and a customer-first mindset drive our every action and decision.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="bg-white py-16 px-4">
  <div class="max-w-7xl mx-auto">
    <!-- Title -->
    <h2 class="text-4xl font-semibold text-center mb-12 text-[#414141] ">
      Why Choose <span class="text-[#2f4880] font-bold">Prince IT Solution</span>
      <div class="h-1 w-20 mx-auto bg-[#2f4880] mt-2 rounded"></div>
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">

      
      <!-- Left Side: Support Section -->
      <div class="space-y-8">
        <h3 class="text-3xl font-bold text-gray-900 leading-snug">
          We're Here to <br /> Support You!
        </h3>

        <!-- New Client -->
        <div class="flex items-start gap-4">
          <div class="bg-[#eaf7f1] p-3 rounded-lg">
            <i class="bi bi-person-plus text-2xl text-[#2f4880]"></i>
          </div>
          <div>
            <h4 class="font-semibold text-lg text-gray-900 flex items-center">
              For New Client <i class="bi bi-chevron-right ml-2 text-gray-500"></i>
            </h4>
            <p class="text-sm text-gray-600 mt-1">
              Our friendly and knowledgeable team is ready to assist you. Whether you have questions or need guidance, we're just a call away!
            </p>
          </div>
        </div>

        <!-- Existing Client -->
        <div class="flex items-start gap-4">
          <div class="bg-[#ebeef2] p-3 rounded-lg">
            <i class="bi bi-person text-2xl text-[#2f4880]"></i>
          </div>
          <div>
            <h4 class="font-semibold text-lg text-gray-900 flex items-center">
              Existing Client <i class="bi bi-chevron-right ml-2 text-gray-500"></i>
            </h4>
            <p class="text-sm text-gray-600 mt-1">
              Welcome back! We're excited to continue our partnership and provide you with ongoing support to ensure your success.
            </p>
          </div>
        </div>
      </div>

      <!-- Right Side: Features -->
      <div class="space-y-6">
        <!-- Feature 1 -->
        <div class="relative bg-white p-6 rounded-2xl shadow-md">
          <div class="absolute -left-3 top-0 w-0 h-0 border-t-[10px] border-t-transparent border-r-[12px] [border-right-color:#d0d0d0] border-b-[10px] border-b-transparent "></div>

          <div class="flex items-start gap-4">
            <div class="bg-[#eef3f8] p-3 rounded-lg">
           
               
            <img src="{{ asset('assets/images/client-success.gif') }}?v={{ filemtime(public_path('assets/images/client-success.gif')) }}" alt="Like Icon" class="w-32 h-16 object-contain" loading="lazy" decoding="async" />
         
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-900">Commitment to Client Success</h4>
              <p class="text-sm text-gray-600 mt-1">
                Our primary mission is to exceed clients’ expectations by delivering great results. We focus on understanding and meeting the unique needs of each client, ensuring satisfaction via our unwavering commitment to quality and excellence.
              </p>
            </div>
          </div>
        </div>

        <!-- Feature 2 -->
        <div class="relative bg-white p-6 rounded-2xl shadow-md">
          <div class="absolute -left-3 top-0 w-0 h-0 border-t-[10px] border-t-transparent border-r-[12px] [border-right-color:#d0d0d0] border-b-[10px] border-b-transparent "></div>

          <div class="flex items-start gap-4">
            <div class="bg-[#eef3f8] p-3 rounded-lg">
              <img src="{{ asset('assets/images/ongoing-development.gif') }}?v={{ filemtime(public_path('assets/images/ongoing-development.gif')) }}" alt="Like Icon" class="w-32 h-16 object-contain" loading="lazy" decoding="async" />
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-900">Ongoing Development</h4>
              <p class="text-sm text-gray-600 mt-1">
                We are devoted to always improving our services and remaining up to date on the newest technical advances. This approach enables us to extend and diversify our products, incorporating creative solutions that are in line with current trends and client needs.
              </p>
            </div>
          </div>
        </div>

        <!-- Feature 3 -->
        <div class="relative bg-white p-6 rounded-2xl shadow-md">
          <div class="absolute -left-3 top-0 w-0 h-0 border-t-[10px] border-t-transparent border-r-[12px] [border-right-color:#d0d0d0] border-b-[10px] border-b-transparent "></div>

          <div class="flex items-start gap-4">
            <div class="bg-[#eef3f8] p-3 rounded-lg">
               <img src="{{ asset('assets/images/mindset.gif') }}?v={{ filemtime(public_path('assets/images/mindset.gif')) }}" alt="Like Icon" class="w-32 h-16 object-contain" loading="lazy" decoding="async" />
            </div>
            <div>
              <h4 class="font-semibold text-lg text-gray-900">Agile Mindset</h4>
              <p class="text-sm text-gray-600 mt-1">
                In an ever-changing environment, we recognize the importance of adaptation. Our staff is committed to ongoing growth and improvement, allowing us to be proactive and provide timely solutions that meet our clients’ changing demands.
              </p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<section class="py-12 px-4">
  <div class="max-w-7xl mx-auto w-full bg-[#f1f4f8] rounded-lg px-6 py-10">
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-10">
      
      <!-- Left Title -->
      <div class="flex-shrink-0 w-full md:w-1/4">
        <h2 class="text-2xl md:text-3xl font-semibold text-[#2f4880] leading-tight">
          <span class="block">Expect Great</span>
          <span class="underline underline-offset-4 decoration-[#2f4880]">Features</span>
        </h2>
      </div>

      <!-- Feature 1 -->
      <div class="flex items-start gap-4 w-full md:w-1/3">
        <div class="bg-[#2f4880] p-3 rounded-full">
          <i class="bi bi-award-fill text-white text-xl"></i>
        </div>
        <div>
          <h3 class="text-lg font-bold text-gray-800">Quality</h3>
          <p class="text-sm text-gray-600">
            We believe quality is important for our customer satisfaction which ultimately results in customer loyalty.
          </p>
        </div>
      </div>

      <!-- Feature 2 -->
      <div class="flex items-start gap-4 w-full md:w-1/3">
        <div class="bg-[#2f4880] p-3 rounded-full">
          <i class="bi bi-hand-thumbs-up-fill text-white text-xl"></i>
        </div>
        <div>
          <h3 class="text-lg font-bold text-gray-800">Integrity</h3>
          <p class="text-sm text-gray-600">
            Being honest will help us gain our clients' trust, create stronger alliances, and maintain employee satisfaction.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>



<section class="bg-white py-16">
  <div class="max-w-7xl mx-auto px-4 flex flex-col-reverse lg:flex-row items-center gap-10">
    
    <!-- Text Content -->
    <div class="w-full lg:w-1/2 text-center lg:text-left">
      
      <!-- Heading with line under "About" only -->
      <div>
        <h2 class="text-2xl font-semibold text-gray-900 inline-block relative">
          About
          <span class="absolute left-0 -bottom-1 w-full h-[2px] bg-[#2f4880]"></span>
        </h2>
        <span class="text-2xl font-semibold text-[#2f4880]"> Prince IT Solution</span>
      </div>

      <!-- Paragraph -->
      <p class="text-gray-600 leading-relaxed mt-6">
        Prince IT Solution is a vibrant and inventive IT company that is passionate about using technology to drive corporate growth. Our talented team of experts is committed to providing tailored IT solutions that benefit businesses of all sizes.
      </p>
    </div>

    <!-- Image -->
    <div class="w-full lg:w-1/2 flex justify-center">
      <img src="{{ asset('assets/images/about_prince_it_solutions.webp') }}?v={{ filemtime(public_path('assets/images/about_prince_it_solutions.webp')) }}" alt="Team Working Illustration" class="w-full max-w-md" loading="lazy" decoding="async">
     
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
            <div class="relative overflow-hidden rounded-xl shadow-md group">
              <img 
                src="{{ asset('assets/images/' . $industry['img']) }}" 
                alt="{{ $industry['label'] }}" 
                class="w-full h-56 object-cover group-hover:scale-105 transition-transform duration-300" 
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


<section
  class="w-full bg-cover bg-center bg-no-repeat py-16 px-4 text-center"
  style="background-image: url('{{ asset('assets/images/ourclient/ourclientbackground.webp') }}'); background-size: 100% auto;">
  <div class="max-w-4xl mx-auto bg-white bg-opacity-80 p-6 rounded-lg shadow-none">
    <h2 class="text-3xl md:text-4xl font-bold text-blue-900">What Our Client Says</h2>
    <div class="w-24 h-1 bg-blue-900 mx-auto my-4"></div>
    <p class="text-gray-700 mb-12">
      Our Clients send us bunch of smilies with our services and we love them
    </p>

    <div class="relative swiper testimonial-swiper">
      <div class="swiper-wrapper">
        <!-- Slide 1 -->
        <div class="swiper-slide">
          <div class="flex flex-col items-center space-y-6">
            <img src="{{ asset('assets/images/client/images_1.jpeg') }}?v={{ filemtime(public_path('assets/images/client/images_1.jpeg')) }}" alt="Client" class="w-24 h-24 rounded-full border-4 border-white shadow-md" loading="lazy" decoding="async">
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
          <div class="flex flex-col items-center space-y-6">
            <img src="{{ asset('assets/images/client/images_2.jpeg') }}?v={{ filemtime(public_path('assets/images/client/images_2.jpeg')) }}" alt="Client" class="w-24 h-24 rounded-full border-4 border-white shadow-md" loading="lazy" decoding="async">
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
          <div class="flex flex-col items-center space-y-6">
            <img src="{{ asset('assets/images/client/testimonial-2.jpg') }}?v={{ filemtime(public_path('assets/images/client/testimonial-2.jpg')) }}" alt="Client" class="w-24 h-24 rounded-full border-4 border-white shadow-md" loading="lazy" decoding="async">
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
        <img src="{{ asset('assets/images/ourclient/arrow-left.svg') }}?v={{ filemtime(public_path('assets/images/ourclient/arrow-left.svg')) }}" alt="Prev" class="h-10 w-10 ml-4 opacity-100 hover:opacity-100 transition duration-300" loading="lazy" decoding="async">
      </div>
      <div class="swiper-button-next absolute top-1/2 right-0 transform -translate-y-1/2 z-10">
        <img src="{{ asset('assets/images/ourclient/arrow-right.svg') }}?v={{ filemtime(public_path('assets/images/ourclient/arrow-right.svg')) }}" alt="Next" class="h-10 w-10 mr-4 opacity-100 hover:opacity-100 transition duration-300" loading="lazy" decoding="async">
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
      <div class="border rounded-xl p-6 text-left hover:shadow-lg transition-shadow duration-300">
        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 mb-4">
          <svg class="w-6 h-6 text-[#38547c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M21 15a2 2 0 0 1-2 2h-4l-4 4v-4H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
          </svg>
        </div>
        <h3 class="font-semibold text-lg mb-1">Chat To Support</h3>
        <p class="text-sm text-gray-600 mb-1">We are here to support.</p>
        <a href="mailto:support@princeitsolution.com" class="text-sm font-semibold text-black underline">
          support@princeitsolution.com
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