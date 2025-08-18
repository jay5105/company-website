<footer class="bg-white text-gray-700 text-sm">
  <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-5 gap-10 items-start relative">

    <!-- Left Contact Info -->
 <div class="md:col-span-2">
  <img src="{{ asset('assets/images/logo.webp') }}?v={{ filemtime(public_path('assets/images/logo.webp')) }}" alt="Logo" class="h-10 mb-4" loading="lazy" decoding="async">
  <h3 class="font-semibold mb-4 text-gray-800">Get into Touch</h3>

  <!-- Phone -->
  <div class="flex items-start gap-2 mb-3">
    <img src="{{ asset('assets/images/footer_contact_icons/call-calling.png') }}?v={{ filemtime(public_path('assets/images/footer_contact_icons/call-calling.png')) }}" alt="Call" class="w-5 h-5 mt-1" loading="lazy" decoding="async">
    <span>+91 90237 96107</span>
  </div>

  <!-- Address -->
  <div class="flex items-start gap-2 mb-3">
    <img src="{{ asset('assets/images/footer_contact_icons/location.png') }}?v={{ filemtime(public_path('assets/images/footer_contact_icons/location.png')) }}" alt="Location" class="w-5 h-5 mt-1" loading="lazy" decoding="async">
    <span>
      <strong>Address:</strong> 325, Silver Trade Center, VIP Cir, near oxygen garden, Mota Varachha, Surat, Gujarat 394105
    </span>
  </div>

  <!-- Email -->
  <div class="flex items-start gap-2">
    <img src="{{ asset('assets/images/footer_contact_icons/sms.png') }}?v={{ filemtime(public_path('assets/images/footer_contact_icons/sms.png')) }}" alt="Email" class="w-5 h-5 mt-1" loading="lazy" decoding="async">
    <div>
      <strong>Email US</strong><br>
      <a href="mailto:info@princeitsolution.com" class="hover:underline">info@princeitsolution.com</a><br>
      <a href="mailto:hr.princeitsolution@gmail.com" class="hover:underline">hr.princeitsolution@gmail.com</a>
    </div>
  </div>
</div>


    <!-- Divider -->
    <div class="hidden md:flex justify-center">
      <div class="w-[1px] h-60 bg-gradient-to-b from-transparent via-gray-400 to-transparent"></div>
    </div>

    <!-- Quick Links + Services + Other -->
    <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-8">
      <div>
        <h4 class="font-semibold mb-4">Quick Link</h4>
        <ul class="space-y-2">
         <li>
            <a href="{{ route('home') }}" 
                class="{{ Request::routeIs('home') ? 'text-gray-900 font-semibold' : 'hover:text-blue-700' }}">
                Home
            </a>
            </li>
            <li>
            <a href="{{ route('about') }}" 
                class="{{ Request::routeIs('about') ? 'text-gray-900 font-semibold' : 'hover:text-blue-700' }}">
                About Us
            </a>
            </li>
            <li>
            <a href="{{ route('services.web') }}" 
                class="{{ Request::routeIs('services.web') ? 'text-gray-900 font-semibold' : 'hover:text-blue-700' }}">
                Services
            </a>
            </li>
            <li>
            <a href="{{ route('contact') }}" 
                class="{{ Request::routeIs('contact') ? 'text-gray-900 font-semibold' : 'hover:text-blue-700' }}">
                Contact Us
            </a>
            </li>

        </ul>
      </div>

      <div>
        <h4 class="font-semibold mb-4">Services</h4>
        <ul class="space-y-2">
         <li>
            <a href="{{ route('services.web') }}" 
                class="{{ Request::routeIs('services.web') ? 'text-gray-900 font-semibold' : 'hover:text-blue-700' }}">
                Web Development
            </a>
            </li>
            <li>
            <a href="{{ route('services.app') }}" 
                class="{{ Request::routeIs('services.app') ? 'text-gray-900 font-semibold' : 'hover:text-blue-700' }}">
                App Development
            </a>
            </li>
            <li>
            <a href="{{ route('services.uiux') }}" 
                class="{{ Request::routeIs('services.uiux') ? 'text-gray-900 font-semibold' : 'hover:text-blue-700' }}">
                UI/UX Design
            </a>
            </li>
            <li>
            <a href="{{ route('services.support') }}" 
                class="{{ Request::routeIs('services.support') ? 'text-gray-900 font-semibold' : 'hover:text-blue-700' }}">
                Support & Maintenance
            </a>
            </li>
            <li>
            <a href="{{ route('marketing') }}" 
                class="{{ Request::routeIs('marketing') ? 'text-gray-900 font-semibold' : 'hover:text-blue-700' }}">
                Digital Marketing / SEO
            </a>
            </li>
            <li>
            <a href="{{ route('qa_testing') }}" 
                class="{{ Request::routeIs('qa_testing') ? 'text-gray-900 font-semibold' : 'hover:text-blue-700' }}">
                QA & Testing
            </a>
            </li>
            <li>
            <a href="{{ route('cloud') }}" 
                class="{{ Request::routeIs('cloud') ? 'text-gray-900 font-semibold' : 'hover:text-blue-700' }}">
                Cloud & DevOps
            </a>
        </li>

        </ul>
      </div>

      <div>
        <h4 class="font-semibold mb-4">Other Link</h4>
        <ul class="space-y-2">
          <li><a href="https://www.upwork.com/agencies/1805839090384588800" target="_blank" class="hover:text-blue-700">Upwork Profile</a></li>
          <li><a href="https://www.linkedin.com/company/prince-it-solution-pvt" target="_blank" class="hover:text-blue-700">LinkedIn Profile</a></li>
          {{-- <li><a href="https://freelancer.com/u/yourprofile" target="_blank" class="hover:text-blue-700">Freelance Profile</a></li> --}}
        </ul>
      </div>
    </div>
  </div>

  <!-- Bottom Bar -->
  <div class="bg-[#2f4880] text-white px-6 py-3 w-[90%] mx-auto mt-8 
              flex flex-col md:flex-row justify-between items-center 
              rounded-[80px]">
    <span class="text-sm text-center md:text-left mb-0 md:mb-0">
      © 2024 Prince IT Solution. All rights reserved.
    </span>
    <div class="flex space-x-7 text-white text-lg">
      <a href="https://www.facebook.com/profile.php?id=61561734712169" target="_blank"><i class="bi bi-facebook"></i></a>
      <a href="https://x.com/Prince_IT_Sol" target="_blank"><i class="bi bi-twitter"></i></a>
      <a href="https://www.instagram.com/princeit_solution" target="_blank"><i class="bi bi-instagram"></i></a>
      <a href="https://www.linkedin.com/company/prince-it-solution-pvt" target="_blank"><i class="bi bi-linkedin"></i></a>
      {{-- <a href="https://behance.net/yourprofile" target="_blank"><i class="bi bi-behance"></i></a> --}}
      <a href="https://github.com/Prince-IT-Solution" target="_blank"><i class="bi bi-github"></i></a>
    </div>
  </div>
</footer>

