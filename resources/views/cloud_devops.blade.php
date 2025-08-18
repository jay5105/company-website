@extends('layouts.app')

@section('content')
<section class="py-8 px-4 bg-white">
  <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-y-8 gap-x-12 items-center">
    <!-- Text Left -->
    <div>
      <h2 class="text-3xl font-bold mb-4 text-[#37517e]">Cloud Consulting Services</h2>
      <p class="text-gray-600 leading-relaxed">
        Workload migration to the cloud offers a flexible, scalable, and economical environment. You may quickly create competitive applications at a fraction of the expense of in-house operations with a small initial investment. Our proficiency with Amazon Web Services (AWS) allows us to optimize important aspects of your cloud migration, including budget, pricing, and schedule. In order to ensure effective, continuous administration of your cloud workloads, we assist you in utilizing sophisticated cloud features such as automation, NoOps, infrastructure as code, and serverless designs.
      </p>
    </div>

    <!-- Image Right -->
    <div>
      <img src="{{ asset('assets/images/cloud_devops/cloud_consulting.png') }}?v={{ filemtime(public_path('assets/images/cloud_devops/cloud_consulting.png')) }}" alt="Maintenance Diagram" class="w-full h-auto object-contain" loading="lazy" decoding="async" />
    </div>
  </div>
</section>

<section class="py-8 px-4 bg-white">
  <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-y-8 gap-x-12 items-center">
    <!-- Image Left -->
    <div class="hidden md:block">
      <img src="{{ asset('assets/images/cloud_devops/DevOps.png') }}?v={{ filemtime(public_path('assets/images/cloud_devops/DevOps.png')) }}" alt="Cloud Consulting Diagram" class="w-full h-auto object-contain" loading="lazy" decoding="async" />
    </div>

    <!-- Text Right -->
    <div>
      <h2 class="text-3xl font-bold mb-4 text-[#37517e]">Cloud Consulting Services</h2>
      <p class="text-gray-700 mb-4">
        With the help of the newest technology, best practices, and improved modifications, our DevOps services improve the integration of operations, development, and business, leading to a more agile application lifecycle.
      </p>
      <p class="text-gray-700 mb-6">
        Higher-quality, more inventive services are provided more rapidly and effectively as a result of improved cooperation models, creative process techniques, and the automation of repetitive chores.
      </p>

      <!-- List Items -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-gray-800 text-sm">
        @php
          $features = [
            'Managed DevOps Services',
            'DevOps Automation Service',
            'DevOps Infrastructure Automation',
            'DevOps Implementation Service',
            'Cloud Computing',
            'Microservices in DevOps',
            'Continuous Integration & Deployment (CI/CD)',
            'Security & Compliance'
          ];
        @endphp

        @foreach ($features as $feature)
          <div class="flex items-start gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 22 16" fill="none" class="w-4 mt-1 stroke-black">
              <path d="M2.23828 8L8.23828 14L20.2595 2" stroke-width="3.18021" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <span>{{ $feature }}</span>
          </div>
        @endforeach
      </div>
    </div>

    <!-- Image Mobile -->
    <div class="block md:hidden">
      <img src="{{ asset('assets/images/cloud_devops/DevOps.png') }}?v={{ filemtime(public_path('assets/images/cloud_devops/DevOps.png')) }}" alt="Cloud Consulting Diagram" class="w-full h-auto object-contain" loading="lazy" decoding="async" />
    </div>
  </div>
</section>
@endsection