<nav class="bg-white shadow-sm z-50 relative" x-data="{ mobileOpen: false, servicesOpen: false }">
  <div class="max-w-7xl mx-auto px-4 lg:px-10">
    <div class="flex justify-between items-center h-20 px-2">
      <!-- Logo -->
      <a href="{{ url('/') }}" class="flex items-center space-x-3 mr-4">
        <img src="{{ asset('assets/images/logo.webp') }}" alt="Logo" class="h-12">
    
      </a>

      <!-- Hamburger - Mobile Only -->
      <div class="md:hidden">
        <button @click="mobileOpen = !mobileOpen" class="text-gray-700 border border-gray-300 rounded-md p-3 transition duration-200 hover:bg-gray-50">
          <i class="bi bi-list text-xl" x-show="!mobileOpen"></i>
          <i class="bi bi-x text-xl" x-show="mobileOpen"></i>
        </button>
      </div>

      <!-- Desktop Navigation -->
      <div class="hidden md:flex space-x-8 items-center">
        <a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Home</a>
        <a href="{{ url('/about') }}" class="nav-link {{ request()->is('about') ? 'active' : '' }}">About</a>

        <!-- Services Dropdown -->
        <div x-data="{ servicesOpen: false }"
             class="relative"
             @mouseenter="servicesOpen = true"
             @mouseleave="servicesOpen = false"
             @click.away="servicesOpen = false">

          <button class="nav-link flex items-center gap-1"
                  @click="servicesOpen = !servicesOpen"
                  :class="{ 'active': servicesOpen }">
            Services 
            <i class="bi bi-chevron-down text-xs"></i>
          </button>

          <!-- Backdrop space -->
          <div class="absolute left-0 top-full w-full h-12 z-30" x-show="servicesOpen"></div>

          <!-- Dropdown Panel -->
          <div x-show="servicesOpen"
           
               class="absolute left-1/2 -translate-x-1/2 mt-4 w-[280px] bg-white/50 backdrop-blur-md rounded-2xl shadow-xl z-40 overflow-hidden">
            <ul class="py-2 text-gray-800 divide-y divide-gray-200">

              <!-- Web Development with Submenu -->
            <li class="relative group">
                <!-- Main Item with Link -->
                <a href="{{ route('services.web') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-gray-100">
                    <i class="bi bi-laptop text-lg text-[#38547c]"></i>
                    <span class="text-sm font-medium text-gray-800 nav-link {{ request()->is('web/web-development') ? 'active' : '' }}">Web Development</span>
                    {{-- <i class="bi bi-chevron-right ml-auto text-xs"></i> --}}
                </a>

                <!-- Submenu -->
                <div class="absolute left-full top-0 mt-0 w-[220px] bg-white border border-gray-200 shadow-lg rounded-md z-50 opacity-0 group-hover:opacity-100 group-hover:pointer-events-auto transition duration-200 pointer-events-none">
                    <ul class="py-2 text-gray-800 text-sm">
                    <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer">Overview</li>
                    <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer">Agile Method</li>
                    <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer">Case Study</li>
                    </ul>
                </div>
                </li>

            <a href="{{ route('services.app') }}">
                <li class="flex items-center gap-3 px-4 py-2 hover:bg-gray-100 cursor-pointer">
                    <i class="bi bi-phone text-lg text-[#38547c]"></i>
                    <span class="text-sm font-medium text-gray-800  nav-link {{ request()->is('app/mobile-app') ? 'active' : '' }}">Mobile App Development</span>
                </li>
             </a>
              <a href="{{ route('services.uiux') }}">
                <li class="flex items-center gap-3 px-4 py-2 hover:bg-gray-100 cursor-pointer">
                    <i class="bi bi-palette text-lg text-[#38547c]"></i>
                    <span class="text-sm font-medium text-gray-800   nav-link {{ request()->is('services/uiux-design') ? 'active' : '' }}">UX/UI Design</span>
                </li>
              </a>
               <a href="{{ route('services.support') }}">
                <li class="flex items-center gap-3 px-4 py-2 hover:bg-gray-100 cursor-pointer">
                    <i class="bi bi-wrench-adjustable text-lg text-[#38547c]"></i>
                    <span class="text-sm font-medium text-gray-800  nav-link {{ request()->is('services/support-maintenance') ? 'active' : '' }}">Support & Maintenance</span>
                </li>
               </a>
                <a href="{{ route('marketing') }}">
              <li class="flex items-center gap-3 px-4 py-2 hover:bg-gray-100 cursor-pointer">
                <i class="bi bi-bar-chart-line text-lg text-[#38547c]"></i>
                <span class="text-sm font-medium text-gray-800  nav-link  {{ request()->is('digital-marketing') ? 'active' : '' }}">Digital Marketing & SEO</span>
              </li>
                </a>
                <a href="{{ route('qa_testing') }}">
                <li class="flex items-center gap-3 px-4 py-2 hover:bg-gray-100 cursor-pointer">
                    <i class="bi bi-shield-check text-lg text-[#38547c]"></i>
                    <span class="text-sm font-medium text-gray-800 nav-link nav-link  {{ request()->is('testing-services') ? 'active' : '' }}">QA & Testing</span>
                </li>
                </a>
                <a href="{{ route('cloud') }}">
                <li class="flex items-center gap-3 px-4 py-2 hover:bg-gray-100 cursor-pointer">
                    <i class="bi bi-cloud-upload text-lg text-[#38547c]"></i>
                    <span class="text-sm font-medium text-gray-800  nav-link  {{ request()->is('cloud-devops') ? 'active' : '' }}">Cloud & DevOps</span>
                </li>
                </a>

            </ul>
          </div>
        </div>

        <a href="{{ url('/blogs') }}" class="nav-link {{ request()->is('blogs') ? 'active' : '' }}">Blogs</a>
        <a href="{{ url('/contact') }}" class="bg-[#38547c] text-white px-6 py-3 rounded-full hover:bg-[#30b474] transition text-sm font-medium">
          Contact Us
        </a>
      </div>
    </div>

    <!-- Mobile Menu -->
    <div class="md:hidden mt-3" x-show="mobileOpen" x-transition>
      <div class="space-y-2">
        <a href="{{ url('/') }}" class="block nav-link  {{ request()->is('/') ? 'active' : '' }}">Home</a>
        <a href="{{ url('/about') }}" class="block nav-link  {{ request()->is('about') ? 'active' : '' }}">About</a>

        <!-- Mobile Services Dropdown -->
        <div 
          x-data="{ open: {{ 
                request()->is('web/*') || 
                request()->is('services/uiux-design') || 
                request()->is('services/support-maintenance') || 
                request()->is('digital-marketing') || 
                request()->is('testing-services') || 
                request()->is('cloud-devops') || 
                request()->is('app/mobile-app') || 
                request()->is('app/case-study') || 
                request()->is('app/agile-method') 
                ? 'true' : 'false' 
              }} }" 
          class="relative"
        >
          <button @click="open = !open" class="nav-link w-full text-left flex justify-between items-center">
            <div class="nav-link {{ 
              request()->is('web/*') || 
              request()->is('services/uiux-design') || 
              request()->is('services/support-maintenance') || 
              request()->is('digital-marketing') || 
              request()->is('testing-services') || 
              request()->is('cloud-devops') || 
              request()->is('app/mobile-app') || 
              request()->is('app/case-study') || 
              request()->is('app/agile-method') 
              ? 'true' : 'false' 
            }}">Services </div> 
            <i class="bi" :class="open ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
          </button>

          <div x-show="open" x-transition class="mt-2 ml-4 space-y-3 text-sm text-gray-700">

            <!-- Nested Submenu -->
            <div x-data="{ webOpen: {{ request()->is('web/web-development') || request()->is('web/case-study') || request()->is('web/agile-method') ? 'true' : 'false' }} }">

              <button @click="webOpen = !webOpen" class="flex justify-between w-full items-center">
                <a href="{{ route('services.web') }}">
                  <div class="nav-link {{ request()->is('web/web-development') || request()->is('web/case-study') || request()->is('web/agile-method') ? 'active' : '' }}">
                    Web Development
                  </div>
                </a>
                <i class="bi" :class="webOpen ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
              </button>

              <div x-show="webOpen" x-transition class="mt-1 ml-4 space-y-1">
                <a href="{{ route('services.agile') }}" class="block nav-link {{ request()->is('web/agile-method') ? 'active' : '' }}">Agile Method</a>
                <a href="{{ route('services.case') }}" class="block nav-link {{ request()->is('web/case-study') ? 'active' : '' }}">Case Study</a>
              </div>
            </div>

            {{-- <a href="#" class="block">Mobile App Development</a> --}}


            <div x-data="{ webOpen: {{ request()->is('app/mobile-app') || request()->is('app/case-study') || request()->is('app/agile-method') ? 'true' : 'false' }} }">

              <button @click="webOpen = !webOpen" class="flex justify-between w-full items-center">
                <a href="{{ route('services.app') }}">
                  <div class="nav-link {{ request()->is('app/mobile-app') || request()->is('app/case-study') || request()->is('app/agile-method') ? 'active' : '' }}">
                   Mobile App Development
                  </div>
                </a>
                <i class="bi" :class="webOpen ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
              </button>

              <div x-show="webOpen" x-transition class="mt-1 ml-4 space-y-1">
                <a href="{{ route('app.app_agile') }}" class="block nav-link {{ request()->is('app/agile-method') ? 'active' : '' }}">Agile Method</a>
                <a href="{{ route('app.case') }}" class="block nav-link {{ request()->is('app/case-study') ? 'active' : '' }}">Case Study</a>
              </div>
            </div>



            <a href="{{ route('services.uiux') }}" class="block nav-link {{ request()->is('services/uiux-design') ? 'active' : '' }}">UX/UI Design</a>
            <a href="{{ route('services.support') }}" class="block nav-link {{ request()->is('services/support-maintenance') ? 'active' : '' }}">Support & Maintenance</a>
            <a href="{{ route('marketing') }}" class="block nav-link {{ request()->is('digital-marketing') ? 'active' : '' }}">Digital Marketing & SEO</a>
            <a href="{{ route('qa_testing') }}" class="block nav-link {{ request()->is('testing-services') ? 'active' : '' }}">QA & Testing</a>
            <a href="{{ route('cloud') }}" class="block nav-link {{ request()->is('cloud-devops') ? 'active' : '' }}">Cloud & DevOps</a>
          </div>
        </div>


        <a href="{{ url('/blogs') }}" class="block  py-2 nav-link  {{ request()->is('blogs') ? 'active' : '' }}">Blogs</a>
        
        <a href="{{ url('/contact') }}" class="block bg-[#38547c] text-white px-4 py-2 rounded-full hover:bg-[#30b474] transition text-sm font-medium w-fit">
          
          Contact Us
        </a>
        <br>
      </div>
    </div>
  </div>

@if (Request::is('web/*'))
  <div class="bg-[#e6e6e6] border-t border-gray-300 hidden md:block py-6"
       x-data="{ 
       activeTab: new URLSearchParams(window.location.search).get('tab') || 
        '{{ 
            request()->routeIs('services.web') ? 'Web Development' : 
            (request()->fullUrlIs('*overview*') ? 'Overview' : 
            (request()->routeIs('services.agile') ? 'Agile Method' : 
            (request()->routeIs('services.case') ? 'Case Study' : '')))
        }}'
       }">
    <div class="max-w-7xl mx-auto px-4">
      <nav class="flex space-x-6 text-sm">
        <!-- Web Development -->
        <a href="{{ route('services.web') }}"
           :class="activeTab === 'Web Development' ? 'font-bold text-black' : 'text-gray-600 hover:text-black transition'">
           Web Development
        </a>
        <!-- Overview -->
        {{-- <a href="{{ route('services.web', [], false) }}?tab=Overview"
           :class="activeTab === 'Overview' ? 'font-bold text-black' : 'text-gray-600 hover:text-black transition'">
           Overview
        </a> --}}
        <!-- Agile Method -->
        <a href="{{ route('services.agile') }}"
           :class="activeTab === 'Agile Method' ? 'font-bold text-black' : 'text-gray-600 hover:text-black transition'">
           Agile Method
        </a>
        <!-- Case Study -->
        <a href="{{ route('services.case') }}"
           :class="activeTab === 'Case Study' ? 'font-bold text-black' : 'text-gray-600 hover:text-black transition'">
           Case Study
        </a>
      </nav>
    </div>
  </div>
@endif

@if (Request::is('app/*'))
  <div class="bg-[#e6e6e6] border-t border-gray-300 hidden md:block py-6"
       x-data="{ 
       activeTab: new URLSearchParams(window.location.search).get('tab') || 
        '{{ 
            request()->routeIs('services.app') ? 'App Development ' : 
            (request()->fullUrlIs('*overview*') ? 'Overview' : 
            (request()->routeIs('app.app_agile') ? 'Agile Method' : 
            (request()->routeIs('app.case') ? 'Case Study' : '')))
        }}'
       }">
    <div class="max-w-7xl mx-auto px-4">
      <nav class="flex space-x-6 text-sm">
        <!-- App Development  -->
        <a href="{{ route('services.app') }}"
           :class="activeTab === 'App Development ' ? 'font-bold text-black' : 'text-gray-600 hover:text-black transition'">
           App Development 
        </a>
        <!-- Overview -->
        {{-- <a href="{{ route('services.web', [], false) }}?tab=Overview"
           :class="activeTab === 'Overview' ? 'font-bold text-black' : 'text-gray-600 hover:text-black transition'">
           Overview
        </a> --}}
        <!-- Agile Method -->
        <a href="{{ route('app.app_agile') }}"
           :class="activeTab === 'Agile Method' ? 'font-bold text-black' : 'text-gray-600 hover:text-black transition'">
           Agile Method
        </a>
        <!-- Case Study -->
        <a href="{{ route('app.case') }}"
           :class="activeTab === 'Case Study' ? 'font-bold text-black' : 'text-gray-600 hover:text-black transition'">
           Case Study
        </a>
      </nav>
    </div>
  </div>
@endif





</nav>
