@extends('layouts.app')

@section('content')

<!-- Hero Section -->
<section class="bg-white py-20 relative">
  <!-- Background grid (optional soft gradient or grid background) -->
  <div class="absolute inset-0 bg-[url('{{ asset('assets/images/background.png') }}')] opacity-90"></div>

  <div class="relative max-w-7xl mx-auto px-4 text-center">
    <!-- Icon -->
    <div class="mb-4">
      <img src="{{ asset('assets/images/logo_-removebg-preview.png') }}?v={{ filemtime(public_path('assets/images/logo_-removebg-preview.png')) }}" alt="Lotus Icon" class="mx-auto w-10 h-10" loading="eager" decoding="async">
    </div>

    <!-- Heading -->
    <h2 class="text-3xl md:text-4xl font-bold text-gray-800">
      Contact Our Friendly Team
    </h2>

    <!-- Underline -->
    <div class="w-16 h-1 bg-[#2f4880] mx-auto my-4 rounded"></div>

    <!-- Subtitle -->
    <p class="text-gray-500 mb-12">
      Let us know how we can help
    </p>

    <!-- Cards -->
<div class="grid gap-6 md:grid-cols-3">

  <!-- Chat Card -->
  <div class="bg-white rounded-xl shadow-md p-6 text-left border border-gray-200 hover:shadow-lg transition">
    <div class="flex items-center justify-center w-12 h-12 rounded-full border border-gray-300 mb-4">
      <img src="{{ asset('assets/images/contact/Chat.png') }}?v={{ filemtime(public_path('assets/images/contact/Chat.png')) }}" alt="Chat Icon" class="w-6 h-6" loading="lazy" decoding="async">
    </div>
    <h3 class="text-lg font-semibold text-gray-800">Chat To Support</h3>
    <p class="text-gray-500 text-sm mt-1">We are here to support.</p>
    <a href="mailto:support@princeitsolution.com" class="text-sm font-semibold text-black underline">
      support@princeitsolution.com
    </a>
  </div>

  <!-- Visit Card -->
  <div class="bg-white rounded-xl shadow-md p-6 text-left border border-gray-200 hover:shadow-lg transition">
    <div class="flex items-center justify-center w-12 h-12 rounded-full border border-gray-300 mb-4">
      <img src="{{ asset('assets/images/contact/Location.png') }}?v={{ filemtime(public_path('assets/images/contact/Location.png')) }}" alt="Location Icon" class="w-6 h-6" loading="lazy" decoding="async">
    </div>
    <h3 class="text-lg font-semibold text-gray-800">Visit us</h3>
    <p class="text-gray-500 text-sm mt-1">Visit our office Prince IT Solution.</p>
    <a href="https://maps.app.goo.gl/pf7otaCmp6jQwfhk8" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-black underline hover:text-blue-600 transition-colors">View On Google Map</a>
  </div>

  <!-- Call Card -->
  <div class="bg-white rounded-xl shadow-md p-6 text-left border border-gray-200 hover:shadow-lg transition">
    <div class="flex items-center justify-center w-12 h-12 rounded-full border border-gray-300 mb-4">
      <img src="{{ asset('assets/images/contact/Contact.png') }}?v={{ filemtime(public_path('assets/images/contact/Contact.png')) }}" alt="Call Icon" class="w-6 h-6" loading="lazy" decoding="async">
    </div>
    <h3 class="text-lg font-semibold text-gray-800">Call us</h3>
    <p class="text-gray-500 text-sm mt-1">Mon–Fri from 9am to 6pm.</p>
    <a href="tel:+919023796107" class="text-sm font-semibold text-black underline">+91 90237 96107</a>
  </div>

</div>

  </div>
</section>



<section class="max-w-7xl mx-auto p-6 bg-white rounded-2xl shadow-2xl shadow-gray-300 mt-10">

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    
    <!-- Left Side: Contact Info -->
      <div class="order-1 md:order-1 bg-gradient-to-b from-[#d7dceb] to-[#cdf0d7] p-8 rounded-xl w-full">
      <h2 class="text-2xl font-bold text-gray-800">Contact Information</h2>
      <p class="mt-2 text-gray-700 font-medium">Let's Talk Business</p>
      <p class="text-sm text-[#4f6a8c] mt-1">After completing the form, our team will contact you within 24 hours.</p>
      
      <!-- Phone -->
      <div class="flex items-center gap-3 mt-6 text-gray-700">
        <i class="bi bi-telephone-fill text-[#2f4880] text-lg mt-1"></i>
        <span>+91 90237 96107</span>
      </div>

      <!-- Location -->
      <div class="flex items-start gap-3 mt-4 text-gray-700">
        <i class="bi bi-geo-alt-fill text-[#2f4880] text-lg mt-1"></i>
        <span>374, AR Mall, Mota Varachha, Surat, Gujarat 394101</span>
      </div>

      <!-- Skype -->
      <div class="flex items-center gap-3 mt-4 text-gray-700">
        <i class="bi bi-skype text-[#2f4880] text-lg mt-1"></i>
        <span>Prince IT Solution</span>
      </div>

      <!-- Emails -->
<!-- Emails -->
<div class="mt-6">
  <!-- Email Us heading with icon -->
  <div class="flex items-center gap-2 text-gray-800 font-semibold">
    <i class="bi bi-envelope-fill text-[#2f4880] text-lg"></i>
    <p>Email Us</p>
  </div>

  <!-- Sales & Career email block with left spacing -->
<div class="pl-7 mt-2 break-words">
  <p class="text-sm text-gray-700">Sales</p>
  <a href="mailto:info@princeitsolution.com" class="text-sm text-blue-700 hover:underline">
    info@princeitsolution.com
  </a>

  <p class="text-sm mt-2 text-gray-700">Career</p>
  <a href="mailto:hr.princeitsolution@gmail.com" class="text-sm text-blue-700 hover:underline">
    hr.princeitsolution@gmail.com
  </a>
</div>

</div>

    </div>

    <!-- Right Side: Contact Form -->
     <form id="contactForm" class="order-2 md:order-2 space-y-5 w-full">
      @csrf
      <!-- Hidden reCAPTCHA token input -->
      <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">First Name</label>
          <input type="text" name="first_name" placeholder="Enter Your First Name" class="w-full px-4 py-2 mt-1 border rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Last Name</label>
          <input type="text" name="last_name" placeholder="Enter Your Last Name" class="w-full px-4 py-2 mt-1 border rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">Phone Number</label>
          <input type="text" name="phone" placeholder="Enter Your Phone Number" class="w-full px-4 py-2 mt-1 border rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Email ID</label>
          <input type="email" name="email" placeholder="Enter Your Email ID" class="w-full px-4 py-2 mt-1 border rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Subject</label>
        <input type="text" name="subject" placeholder="Enter Your Subject" class="w-full px-4 py-2 mt-1 border rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Message</label>
        <textarea name="message" rows="4" placeholder="Enter Your Message" class="w-full px-4 py-2 mt-1 border rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
      </div>

      <!-- reCAPTCHA v2 Checkbox -->
    <!-- reCAPTCHA v2 Checkbox -->
    <div class="mb-4">
      @if(config('services.recaptcha.site_key'))
        <div class="overflow-x-auto break-words">
          <div class="g-recaptcha" 
              data-sitekey="{{ config('services.recaptcha.site_key') }}" 
              data-theme="light">
          </div>
        </div>
      @else
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded break-words">
          <strong>Note:</strong> reCAPTCHA is not configured. Please add RECAPTCHA_SITE_KEY to your .env file.
        </div>
      @endif
    </div>


      <button type="submit" id="submitBtn" class="w-full bg-[#2f4880] text-white font-medium py-3 rounded-full hover:bg-[#24375f] transition">
        <span id="submitText">Send Message</span>
        <span id="loadingText" class="hidden">Sending...</span>
      </button>
    </form>

    <!-- Success/Error Messages -->
    <div id="messageContainer" class="mt-4 hidden">
      <div id="successMessage" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded hidden">
        <strong>Success!</strong> <span id="successText"></span>
      </div>
      <div id="errorMessage" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded hidden">
        <strong>Error!</strong> <span id="errorText"></span>
      </div>
    </div>
  </div>
</section>

<section id="map-section" class="bg-white py-16">
  <div class="max-w-7xl mx-auto px-4">
    <div class="overflow-hidden rounded-2xl border border-black">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3718.9658516065515!2d72.86713497587637!3d21.233202680724126!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be04f004ee26de7%3A0xc7e72d0df5c82149!2sPrince%20IT%20Solution!5e0!3m2!1sen!2sin!4v1753514666595!5m2!1sen!2sin"
        class="w-full h-[450px] border-0"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
      ></iframe>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<!-- reCAPTCHA v2 Script -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    const loadingText = document.getElementById('loadingText');
    const messageContainer = document.getElementById('messageContainer');
    const successMessage = document.getElementById('successMessage');
    const errorMessage = document.getElementById('errorMessage');
    const successText = document.getElementById('successText');
    const errorText = document.getElementById('errorText');

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Check if reCAPTCHA is configured and completed
        const recaptchaResponse = typeof grecaptcha !== 'undefined' ? grecaptcha.getResponse() : null;
        const siteKey = '{{ config("services.recaptcha.site_key") }}';
        
        if (siteKey && !recaptchaResponse) {
            errorText.textContent = 'Please complete the reCAPTCHA verification.';
            errorMessage.classList.remove('hidden');
            messageContainer.classList.remove('hidden');
            messageContainer.scrollIntoView({ behavior: 'smooth' });
            return;
        }
        
        // Show loading state
        submitBtn.disabled = true;
        submitText.classList.add('hidden');
        loadingText.classList.remove('hidden');
        
        // Hide any existing messages
        messageContainer.classList.add('hidden');
        successMessage.classList.add('hidden');
        errorMessage.classList.add('hidden');
        
        // Set the token in the hidden input (if reCAPTCHA is configured)
        if (recaptchaResponse) {
            document.getElementById('g-recaptcha-response').value = recaptchaResponse;
        }
        
        // Get form data
        const formData = new FormData(form);
        
        // Send AJAX request
        fetch('{{ route("contact.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                successText.textContent = data.message;
                successMessage.classList.remove('hidden');
                messageContainer.classList.remove('hidden');
                
                // Reset form and reCAPTCHA
                form.reset();
                if (typeof grecaptcha !== 'undefined') {
                    grecaptcha.reset();
                }
                
                // Scroll to message
                messageContainer.scrollIntoView({ behavior: 'smooth' });
            } else {
                // Show error message
                errorText.textContent = data.message;
                errorMessage.classList.remove('hidden');
                messageContainer.classList.remove('hidden');
                
                // Reset reCAPTCHA on error
                if (typeof grecaptcha !== 'undefined') {
                    grecaptcha.reset();
                }
                
                // Scroll to message
                messageContainer.scrollIntoView({ behavior: 'smooth' });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            errorText.textContent = 'An unexpected error occurred. Please try again.';
            errorMessage.classList.remove('hidden');
            messageContainer.classList.remove('hidden');
            
            // Reset reCAPTCHA on error
            if (typeof grecaptcha !== 'undefined') {
                grecaptcha.reset();
            }
            
            messageContainer.scrollIntoView({ behavior: 'smooth' });
        })
        .finally(() => {
            // Reset button state
            submitBtn.disabled = false;
            submitText.classList.remove('hidden');
            loadingText.classList.add('hidden');
        });
    });
});
</script>
@endpush