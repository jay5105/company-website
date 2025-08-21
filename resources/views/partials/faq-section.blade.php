@php
    $faqs = [
        [
            'question' => 'What IT services does Prince IT Solution offer?',
            'answer' => 'Prince IT Solution offers comprehensive IT services including web development, mobile app development, UI/UX design, digital marketing, cloud solutions, DevOps services, and software testing. We specialize in custom software solutions for businesses of all sizes.'
        ],
        [
            'question' => 'How long does it take to develop a custom website?',
            'answer' => 'The timeline for website development depends on the complexity and features required. A simple website typically takes 2-4 weeks, while complex e-commerce or web applications can take 8-12 weeks or more. We provide detailed project timelines during the initial consultation.'
        ],
        [
            'question' => 'Do you provide mobile app development for both iOS and Android?',
            'answer' => 'Yes, we develop mobile applications for both iOS and Android platforms. We also offer cross-platform development using technologies like React Native and Flutter, which allows us to create apps for both platforms with a single codebase, reducing development time and cost.'
        ],
        [
            'question' => 'What technologies do you use for web development?',
            'answer' => 'We use modern technologies including Laravel, React, Node.js, Vue.js, and other cutting-edge frameworks. Our tech stack is chosen based on project requirements to ensure optimal performance, scalability, and maintainability.'
        ],
        [
            'question' => 'Do you provide ongoing support and maintenance?',
            'answer' => 'Yes, we offer comprehensive IT support and maintenance services including 24/7 monitoring, regular updates, security patches, performance optimization, and technical support. We ensure your applications run smoothly and securely.'
        ],
        [
            'question' => 'How do you ensure the quality of your deliverables?',
            'answer' => 'We follow industry best practices including agile development methodology, comprehensive testing (manual and automated), code reviews, and quality assurance processes. Our QA team ensures all deliverables meet the highest standards before deployment.'
        ],
        [
            'question' => 'What is your pricing structure for IT services?',
            'answer' => 'Our pricing is project-based and depends on the scope, complexity, and timeline. We provide detailed quotes after understanding your requirements. We offer competitive pricing while maintaining high quality standards and transparent communication throughout the project.'
        ],
        [
            'question' => 'Do you provide digital marketing services?',
            'answer' => 'Yes, we offer complete digital marketing services including SEO, PPC advertising, social media marketing, content marketing, email campaigns, and analytics. We help businesses increase their online presence and drive growth through strategic digital marketing.'
        ]
    ];
@endphp

<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                Get answers to common questions about our IT services and development process
            </p>
        </div>

        <div class="max-w-4xl mx-auto">
            <div class="space-y-6">
                @foreach($faqs as $index => $faq)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <button class="w-full px-6 py-4 text-left focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-inset" 
                            onclick="toggleFAQ({{ $index }})"
                            aria-expanded="false"
                            aria-controls="faq-{{ $index }}">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900 pr-4">{{ $faq['question'] }}</h3>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform duration-200" 
                                 id="faq-icon-{{ $index }}"
                                 fill="none" 
                                 stroke="currentColor" 
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </button>
                    <div class="hidden px-6 pb-4" id="faq-{{ $index }}">
                        <p class="text-gray-600 leading-relaxed">{{ $faq['answer'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="text-center mt-12">
            <p class="text-gray-600 mb-4">Still have questions? We're here to help!</p>
            <a href="{{ route('contact') }}" 
               class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition-colors duration-200">
                Contact Us
                <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

<script>
function toggleFAQ(index) {
    const content = document.getElementById(`faq-${index}`);
    const icon = document.getElementById(`faq-icon-${index}`);
    const button = content.previousElementSibling;
    
    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.style.transform = 'rotate(180deg)';
        button.setAttribute('aria-expanded', 'true');
    } else {
        content.classList.add('hidden');
        icon.style.transform = 'rotate(0deg)';
        button.setAttribute('aria-expanded', 'false');
    }
}
</script>

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        @foreach($faqs as $index => $faq)
        {
            "@type": "Question",
            "name": "{{ $faq['question'] }}",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "{{ $faq['answer'] }}"
            }
        }@if(!$loop->last),@endif
        @endforeach
    ]
}
</script>
