@extends('layouts.app')

@section('content')
<section class="py-8 px-4 bg-white">
  <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-y-8 gap-x-12 items-center">
    <!-- Text Left -->
    <div>
      <h2 class="text-3xl font-bold mb-4 text-[#37517e]">UI / UX design</h2>
      <p class="text-gray-600 leading-relaxed">
       Make the structure easier to see and enhance navigation. Make your content creation more efficient while saving time and effort. Use PrinceitAgile to get your digital design project off to a smooth start!
      </p>
    </div>

    <!-- Image Right -->
    <div>
      <img src="{{ asset('assets/images/qa_testing/qa_testing.png') }}?v={{ filemtime(public_path('assets/images/qa_testing/qa_testing.png')) }}" alt="Maintenance Diagram" class="w-full h-auto object-contain" loading="lazy" decoding="async" />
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

  <!-- Service Block 1: Performance Monitoring -->
  <div class="bg-[#eef3f8] py-12">
    <div class="max-w-7xl mx-auto px-4 md:flex md:items-stretch md:justify-between gap-8 text-left">
      <div class="md:w-1/2 mb-8 md:mb-0 flex items-center justify-center h-full text-center">
        <img src="{{ asset('assets/images/qa_testing/output-onlinepngtools.png') }}?v={{ filemtime(public_path('assets/images/qa_testing/output-onlinepngtools.png')) }}" alt="E-Commerce" class="mx-auto w-[50%] rounded-lg object-contain max-h-60" loading="lazy" decoding="async" />
      </div>
      <div class="md:w-1/2 flex flex-col justify-center h-full">
        <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
         Wireframe Design
        </h3>
        <p class="text-gray-600 leading-relaxed">
        Make your projects more understandable by attending to the layout and interaction needs. Urge your clients to think about their requirements and help them establish specific project objectives.
        </p>
      </div>
    </div>
  </div>

  <!-- Service Block 2: Assured Privacy & Security -->
  <div class="py-12">
    <div class="max-w-7xl mx-auto px-4 md:flex md:items-stretch md:justify-between gap-8 text-left">
      <div class="md:w-1/2 flex flex-col justify-center h-full">
        <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
         Prototype Design
        </h3>
        <p class="text-gray-600 leading-relaxed">
        Determine areas for improvement, estimate costs, and identify design flaws early. Test or validate ideas, design presumptions, and other conceptualization process components quickly.
        </p>
      </div>
      <div class="md:w-1/2 mt-8 md:mt-0 flex items-center justify-center h-full text-center">
        <img src="{{ asset('assets/images/qa_testing/mobile_app_testing.png') }}?v={{ filemtime(public_path('assets/images/qa_testing/mobile_app_testing.png')) }}" alt="Custom Website" class="mx-auto w-[100%] rounded-lg object-contain max-h-60" loading="lazy" decoding="async" />
      </div>
    </div>
  </div>

  <!-- Service Block 3: Page Speed Optimization -->
  <div class="bg-[#eef3f8] py-12">
    <div class="max-w-7xl mx-auto px-4 md:flex md:items-stretch md:justify-between gap-8 text-left">
      <div class="md:w-1/2 mb-8 md:mb-0 flex items-center justify-center h-full text-center">
        <img src="{{ asset('assets/images/qa_testing/api_testing.png') }}?v={{ filemtime(public_path('assets/images/qa_testing/api_testing.png')) }}" alt="E-Commerce" class="mx-auto w-[100%] rounded-lg object-contain max-h-60" loading="lazy" decoding="async" />
      </div>
      <div class="md:w-1/2 flex flex-col justify-center h-full">
        <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
          UX Research
        </h3>
        <p class="text-gray-600 leading-relaxed">
          UX Research involves studying user behaviors, needs, and motivations to inform design decisions. It helps create intuitive, user-friendly experiences by gathering insights through observation, testing, and analysis.
        </p>
      </div>
    </div>
  </div>

  <!-- Service Block 4: Google Analytics Reporting -->
  <div class="py-12">
    <div class="max-w-7xl mx-auto px-4 md:flex md:items-stretch md:justify-between gap-8 text-left">
      <div class="md:w-1/2 flex flex-col justify-center h-full">
        <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
        UI Design
        </h3>
        <p class="text-gray-600 leading-relaxed">
        UI design focuses on creating visually appealing, user-friendly interfaces that enhance digital interactions through layout, typography, colors, and interactive elements.
        </p>
      </div>
      <div class="md:w-1/2 mt-8 md:mt-0 flex items-center justify-center h-full text-center">
        <img src="{{ asset('assets/images/qa_testing/testing-5.webp') }}?v={{ filemtime(public_path('assets/images/qa_testing/testing-5.webp')) }}" alt="Custom Website" class="mx-auto w-[50%] rounded-lg object-contain max-h-60" loading="lazy" decoding="async" />
      </div>
    </div>
  </div>

</section>
@endsection
