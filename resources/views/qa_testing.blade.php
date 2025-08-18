
@extends('layouts.app')

@section('content')
<section class="py-8 px-4 bg-white">
  <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-y-8 gap-x-12 items-center">
    <!-- Text Left -->
    <div>
      <h2 class="text-3xl font-bold mb-4 text-[#37517e]">QA & Testing</h2>
      <p class="text-gray-600 leading-relaxed">
        In order to produce software solutions of the highest caliber, we place a high priority on quality assurance (QA) and testing. Every component of our products is painstakingly examined by our committed team of quality assurance specialists to guarantee functionality, dependability, and adherence to strict standards. Our goal is to exceed customer expectations by delivering flawless software experiences through the use of thorough testing procedures.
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
          Security Testing
        </h3>
        <p class="text-gray-600 leading-relaxed">
          Use our specialist testing solutions to strengthen your digital security. Use thorough evaluations and penetration tests to protect your program against vulnerabilities. Put your trust in the security that comes from cutting-edge technology and
meticulous research.
        </p>
      </div>
    </div>
  </div>


<!-- Service Block 2: Assured Privacy & Security -->
  <div class="py-12">
    <div class="max-w-7xl mx-auto px-4 md:flex md:items-stretch md:justify-between gap-8 text-left">
      <div class="md:w-1/2 flex flex-col justify-center h-full">
        <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
         Mobile App Testing
        </h3>
        <p class="text-gray-600 leading-relaxed">
        Delivering outstanding mobile experiences by means of comprehensive app testing. We promise top-notch functionality, performance, and compatibility with a wide range of devices. This enables companies to build robust and intuitive mobile applications.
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
          API Testing
        </h3>
        <p class="text-gray-600 leading-relaxed">
          Ensure seamless API performance, integration, and functionality. Enhance developer productivity and enhance the user experience. Maximize API reliability with comprehensive testing solutions.
        </p>
      </div>
    </div>
  </div>

  <!-- Service Block 4: Google Analytics Reporting -->
  <div class="py-12">
    <div class="max-w-7xl mx-auto px-4 md:flex md:items-stretch md:justify-between gap-8 text-left">
      <div class="md:w-1/2 flex flex-col justify-center h-full">
        <h3 class="text-xl md:text-2xl font-semibold text-gray-800 mb-4">
         Automation Testing
        </h3>
        <p class="text-gray-600 leading-relaxed">
         Utilizing cutting-edge automation solutions will expedite your software testing procedure. Use automated testing to efficiently confirm scalability, performance, and functionality. Boost software quality, accelerate time-to-market, and increase productivity with our cutting-edge automation testing services.
        </p>
      </div>
      <div class="md:w-1/2 mt-8 md:mt-0 flex items-center justify-center h-full text-center">
       <img src="{{ asset('assets/images/qa_testing/testing-5.webp') }}?v={{ filemtime(public_path('assets/images/qa_testing/testing-5.webp')) }}" alt="Custom Website" class="mx-auto w-[50%] rounded-lg object-contain max-h-60" loading="lazy" decoding="async" />
      </div>
    </div>
  </div>

</section>

@endsection