
@extends('layouts.app')

@section('content')


<section class="py-16 px-4 bg-white">
  <!-- Title -->
  <div class="max-w-7xl mx-auto text-center mb-12">
    <h2 class="text-3xl md:text-4xl font-bold text-blue-900 inline-block">Case Study</h2>
    <div class="w-[10%] h-1 bg-blue-900 mx-auto mt-2 rounded-full"></div>
  </div>

  <!-- iOS App Development -->
  <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-24">
    <!-- Text -->
    <div>
      <h3 class="text-xl font-semibold mb-4">iOS App Development</h3>
      <p class="text-gray-700 leading-relaxed">
        Prince IT Solution is a premier iOS app development company, boasting a talented team of developers skilled in creating custom apps for iPhones, iPads, Apple Watches, and Apple TVs. With years of expertise in the latest iOS technologies, we craft apps that deliver exceptional user experiences. Whether for enterprise or startup needs, our tailored iOS solutions ensure optimal performance. Hire our iOS developers today to bring your app vision to life!
      </p>
    </div>

    <!-- Image with SVG and Circles -->
    <div class="relative flex justify-center">
      <!-- Background circles -->
      <div class="absolute w-48 h-48 bg-indigo-100 rounded-full top-8 left-8 -z-10"></div>
      <div class="absolute w-24 h-24 bg-indigo-200 rounded-full bottom-4 right-6 -z-10"></div>

      <!-- SVG decoration -->
      <svg class="absolute top-0 right-0 w-16 h-16 text-blue-300 -z-10" fill="currentColor" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="10" fill="currentColor" />
      </svg>

      <!-- iOS Image -->
    <img src="{{ asset('assets/images/case-study-app-1.webp') }}?v={{ filemtime(public_path('assets/images/case-study-app-1.webp')) }}" alt="iOS App" class="w-72 md:w-80 relative z-10" loading="lazy" decoding="async">

    </div>
  </div>

  <!-- Android App Development (reverse order) -->
  <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
    <!-- Image -->
    <div class="relative flex justify-center">
      <!-- Background circles -->
      <div class="absolute w-48 h-48 bg-yellow-100 rounded-full top-8 right-8 -z-10"></div>
      <div class="absolute w-24 h-24 bg-yellow-200 rounded-full bottom-4 left-6 -z-10"></div>

      <!-- SVG decoration -->
      <svg class="absolute top-0 left-0 w-16 h-16 text-yellow-300 -z-10" fill="currentColor" viewBox="0 0 24 24">
        <rect x="4" y="4" width="16" height="16" fill="currentColor" rx="3" />
      </svg>

      <!-- Android Image -->
      <img src="{{ asset('assets/images/case-study-app-2.webp') }}?v={{ filemtime(public_path('assets/images/case-study-app-2.webp')) }}" alt="Android App" class="w-72 md:w-80 relative z-10" loading="lazy" decoding="async">
    </div>

    <!-- Text -->
    <div>
      <h3 class="text-xl font-semibold mb-4">Android App Development</h3>
      <p class="text-gray-700 leading-relaxed">
        We specialize in custom Android app development for businesses of all sizes. Our experienced Android developers create apps tailored to smartphones, tablets, Android Wear, and Android TV, ensuring compatibility with the latest OS versions. Whether you're a global brand or a startup, our Android solutions are designed to drive engagement and growth. Partner with us to build an Android app that scales with your business.
      </p>
    </div>
  </div>



  <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-24">
    <!-- Text -->
    <div>
      <h3 class="text-xl font-semibold mb-4">Cloud-Driven Mobile Apps</h3>
      <p class="text-gray-700 leading-relaxed">
       Leverage the power of cloud technology with our mobile app solutions. Prince IT Solution creates cloud-driven apps that offer seamless connectivity, scalability, and efficiency across devices. Whether it's Android or iOS, our cloud-based mobile solutions are designed to enhance business performance and improve user experiences. Our expert developers integrate the latest cloud technologies to ensure security, speed, and flexibility in all our mobile apps.
      </p>
    </div>

    <!-- Image with SVG and Circles -->
    <div class="relative flex justify-center">
      <!-- Background circles -->
      <div class="absolute w-48 h-48 bg-indigo-100 rounded-full top-8 left-8 -z-10"></div>
      <div class="absolute w-24 h-24 bg-indigo-200 rounded-full bottom-4 right-6 -z-10"></div>

      <!-- SVG decoration -->
      <svg class="absolute top-0 right-0 w-16 h-16 text-blue-300 -z-10" fill="currentColor" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="10" fill="currentColor" />
      </svg>

      <!-- iOS Image -->
      <img src="{{ asset('assets/images/case-study-app-3.webp') }}?v={{ filemtime(public_path('assets/images/case-study-app-3.webp')) }}" alt="iOS App" class="w-72 md:w-80 relative z-10" loading="lazy" decoding="async">
    </div>
  </div>

  <!-- Android App Development (reverse order) -->
  <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
    <!-- Image -->
    <div class="relative flex justify-center">
      <!-- Background circles -->
      <div class="absolute w-48 h-48 bg-yellow-100 rounded-full top-8 right-8 -z-10"></div>
      <div class="absolute w-24 h-24 bg-yellow-200 rounded-full bottom-4 left-6 -z-10"></div>

      <!-- SVG decoration -->
      <svg class="absolute top-0 left-0 w-16 h-16 text-yellow-300 -z-10" fill="currentColor" viewBox="0 0 24 24">
        <rect x="4" y="4" width="16" height="16" fill="currentColor" rx="3" />
      </svg>

      <!-- Android Image -->
      <img src="{{ asset('assets/images/case-study-app-4.webp') }}?v={{ filemtime(public_path('assets/images/case-study-app-4.webp')) }}" alt="Android App" class="w-72 md:w-80 relative z-10" loading="lazy" decoding="async">
    </div>

    <!-- Text -->
    <div>
      <h3 class="text-xl font-semibold mb-4">Hybrid App Development</h3>
      <p class="text-gray-700 leading-relaxed">
        Hybrid apps combine the best of both web and native functionalities, delivering an all-in-one solution for businesses. At Prince IT Solution, our developers use advanced technologies like HTML5, CSS3, and JavaScript to create apps that work flawlessly across iOS and Android platforms. Our hybrid app development services, powered by tools like PhoneGap and Appcelerator, offer cost-effective, high-performance solutions that reach a broader audience while boosting engagement and revenue.
      </p>
    </div>
  </div>
</section>
@endsection