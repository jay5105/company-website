
@extends('layouts.app')

@section('content')

  <section class="py-16 bg-white">
  <div class="container mx-auto px-4 flex flex-col md:flex-row items-center justify-between gap-12">
    
      <!-- Left Image -->
  <div class="w-full md:w-1/2">
    <img src="{{ asset('assets/images/agile-method-1.jpg') }}?v={{ filemtime(public_path('assets/images/agile-method-1.jpg')) }}" alt="Enterprise Software Company" class="w-full max-w-md mx-auto md:mx-0" loading="lazy" decoding="async">
  </div>


    <!-- Right Content -->
    <div class="w-full md:w-1/2">
      <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">
        Agile Method
      </h2>
      <div class="h-1 w-16 bg-blue-600 mb-4"></div>
      <p class="text-gray-600 leading-relaxed">
        The Agile methodology is an adaptable, iterative approach to software development and project management that prioritizes quick delivery, client feedback, and teamwork. Agile teams operate in brief development cycles known as sprints rather than adhering to a strict plan, which enables constant improvement and flexibility in response to shifting needs. By encouraging collaboration, openness, and efficiency, this approach helps companies meet client demands more successfully and produce high-quality goods more quickly.
      </p>
    </div>
  </div>
</section>

@php
  $titles = [
    'Planning & Request Authority',
    'UX/UI Design',
    'Development & Coding',
    'Testing & Quality Assurance',
    'Launch & Deployment',
    'Support & Maintenance'
  ];

  $descriptions = [
    'We initiate with a thorough planning phase and define clear authority structures to ensure all stakeholders are aligned before execution begins.',
    'Our UI/UX design process emphasizes user experience, ensuring intuitive, visually appealing interfaces that enhance user satisfaction and usability.',
    'We build scalable, secure, and robust applications using clean code practices and the latest technologies, ensuring smooth performance and maintainability.',
    'Each product goes through rigorous testing cycles to catch bugs early and ensure functionality, compatibility, and reliability across all platforms.',
    'We follow best practices in deployment, ensuring that launches are smooth, stable, and meet all technical and business requirements.',
    'Our support team offers continuous monitoring, bug fixing, and feature enhancements post-launch to keep your application performing optimally.'
  ];

  $images = [
    'assets/images/Energy.svg',
    'assets/images/Energy.svg',
    'assets/images/Energy.svg',
    'assets/images/Energy.svg',
    'assets/images/Energy.svg',
    'assets/images/Energy.svg'
  ];
@endphp

<section class="bg-white py-16">
  <div class="max-w-6xl mx-auto px-4 text-center">
    <h2 class="text-3xl md:text-4xl font-bold text-[#2f4880] mb-4">Our Development</h2>
    <p class="text-gray-500 mb-12 max-w-2xl mx-auto">
      We focus on providing the best solution by breaking down the project into manageable, useful sections that are supplied incrementally. We assure frequent client feedback by deploying small, cross-functional, self-organizing teams, which allows us to make adjustments as needed. We regularly analyze requirements, strategies, and outcomes to ensure that our agile teams can quickly adjust to changing needs.
    </p>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
      @foreach ($titles as $index => $title)
        <div class="relative bg-white border border-[#38547c] rounded-xl px-6 py-8 w-full max-w-xs mx-auto text-left">
          <div class="absolute top-4 right-4 w-10 h-10 bg-gray-100 border-2 border-white rounded-full flex items-center justify-center font-bold text-[#2f4880]">
            {{ $index + 1 }}
          </div>
          <img src="{{ asset($images[$index]) }}?v={{ filemtime(public_path($images[$index])) }}" alt="Icon" class="w-10 h-10 mb-2" loading="lazy" decoding="async" />
          <h4 class="text-lg font-semibold text-[#2f4880] mb-2">{{ $title }}</h4>
          <p class="text-gray-600 text-sm">
            {{ $descriptions[$index] }}
          </p>
        </div>
      @endforeach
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
        <img :src="tech.image" :alt="tech.name" class="h-12 mx-auto mb-3" />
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
        { name: 'HTML', image: '/assets/images/html.png', category: 'FrontEnd' },
        { name: 'CSS', image: '/assets/images/css-3.svg', category: 'FrontEnd' },
        { name: 'React', image: '/assets/images/React-icon.svg.png', category: 'FrontEnd' },
        { name: 'Vue', image: '/assets/images/Vue.js_Logo_2.png', category: 'FrontEnd' },
        { name: 'Next.js', image: '/assets/images/nextjs-icon.webp', category: 'FrontEnd' },
        { name: 'Nuxt.js', image: '/assets/images/nuxt.png', category: 'FrontEnd' },

        { name: 'Node.js', image: '/assets/images/Node.js_logo.png', category: 'BackEnd' },
        { name: 'Laravel', image: '/assets/images/laravel_logo.png', category: 'BackEnd' },

        { name: 'Flutter', image: '/assets/images/flutter.jpg', category: 'Mobile' },
        { name: 'React Native', image: '/assets/images/rn-logo.jpg', category: 'Mobile' },

        { name: 'MySQL', image: '/assets/images/mysql.png', category: 'Database' },
        { name: 'MongoDB', image: '/assets/images/mongo-logo.jpg', category: 'Database' },

        { name: 'Figma', image: '/assets/images/Figma-logo.svg', category: 'Design' },
        { name: 'Adobe XD', image: '/assets/images/xd-logo.jpg', category: 'Design' }
      ],
      get filteredTechnologies() {
        return this.technologies.filter(t => t.category === this.active);
      }
    }
  }
</script>

@endsection