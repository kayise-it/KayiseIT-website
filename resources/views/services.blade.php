<x-app-layout>
  <!-- Meta tags -->
  @section('meta')
  @php
  $metaTitle = "Digital Systems, Managed ICT, Skills & KAYISE Products | KAYISE IT";
  $metaDescription = \App\Support\KayiseOffers::MESSAGE;
  $metaKeywords = "digital systems, automation, managed ICT, cybersecurity, digital skills, KAYISE OS, KIT Accounting, TVET WIL, Microsoft 365, South Africa, Nelspruit";
  @endphp
  @endsection
  
  <!-- Hero Section -->
  <x-page-header
      title="Our offers"
      subtitle="Systems. Technology. People. Products."
      description="{{ \App\Support\KayiseOffers::MESSAGE }}"
      hero-id="services-hero"
      background-image="images/banner/businessAnalyst.png"
      height="h-screen">
      
      <!-- CTA Buttons -->
      <div class="flex flex-col sm:flex-row gap-4 justify-center">
          <a href="#featured-services" class="ki-btn ki-btn-on-dark">Request a quote</a>
          <a href="#featured-services" class="ki-btn ki-btn-on-dark ki-btn-ghost">Explore offers</a>
      </div>
  </x-page-header>

  <!-- Professional Stats Counter -->
  <section class="py-16 bg-gray-900">
      <div class="ki-shell">
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-10">
              <div class="ki-stat">
                  <div class="ki-stat-value">200+</div>
                  <div class="ki-stat-label">Projects delivered</div>
              </div>
              <div class="ki-stat">
                  <div class="ki-stat-value">10+</div>
                  <div class="ki-stat-label">Years in Mpumalanga</div>
              </div>
              <div class="ki-stat">
                  <div class="ki-stat-value">99%</div>
                  <div class="ki-stat-label">Client satisfaction</div>
              </div>
              <div class="ki-stat">
                  <div class="ki-stat-value">24/7</div>
                  <div class="ki-stat-label">Support when systems break</div>
              </div>
          </div>
      </div>
  </section>

  <!-- SPECIALIZED SERVICES: Core Service Offerings -->
  <section class="py-20 bg-gray-50" id="featured-services">
    <div class="ki-shell">
      <!-- Section Header -->
      <div class="text-center mb-16">
        <span class="ki-kicker">Our services</span>
        <h2 class="text-4xl font-bold text-gray-900 mb-4">How we work with clients</h2>
        <p class="text-lg text-gray-600 max-w-3xl mx-auto">Software, managed technology, and skills programmes for organisations that need the work done.</p>
      </div>

      @php
        $featuredServices = collect(\App\Support\KayiseOffers::definitions())->values()->map(function ($offer, $i) {
            return [
                'index' => str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT),
                'title' => $offer['name'],
                'serviceId' => $offer['service_id'],
                'href' => route('service.show', $offer['slug']),
                'body' => $offer['description'],
                'items' => $offer['includes'],
            ];
        });
      @endphp
      <div class="ki-content-grid mb-16">
        @foreach($featuredServices as $featuredService)
          <x-ki-feature-card
              :index="$featuredService['index']"
              :title="$featuredService['title']"
              :items="$featuredService['items']">
            {{ $featuredService['body'] }}
            <x-slot:footer>
              <div class="mt-4 flex flex-wrap gap-3">
                <a href="{{ $featuredService['href'] }}" class="ki-btn">View packages</a>
                <button type="button" class="ki-btn ki-btn-ghost" data-quote-request data-service="{{ $featuredService['serviceId'] }}" data-service-name="{{ $featuredService['title'] }}">Request a quote</button>
              </div>
            </x-slot>
          </x-ki-feature-card>
        @endforeach
      </div>

      <!-- Service Selection Outcome -->
      <div class="border border-[#d5dde8] bg-white p-8 mb-16">
        <div class="text-center">
          <h3 class="text-2xl font-bold text-gray-900 mb-4">Need systems, ICT support, or a skills programme?</h3>
          <p class="text-lg text-gray-600 mb-6 max-w-3xl mx-auto">
            Tell us whether you need software delivery, a managed ICT retainer, or a funded talent programme — we will scope the right package.
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="#featured-services" class="ki-btn">Request a quote</a>
            <x-front-end-btn linking="#cta-section" color="white" showme="" name="How we engage" />
          </div>
        </div>
      </div>

      <!-- Dynamic Services List -->
      @include('services._services')
    </div>
  </section>

  <!-- ENTERPRISE VALUE SECTION -->
  <section class="bg-gray-900 text-white py-20">
    <div class="ki-shell">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div>
          <h2 class="text-4xl font-bold mb-6">Why Choose KAYISE IT for Your Technology Needs?</h2>
          <p class="text-xl text-gray-300 mb-8 leading-relaxed">
            Our specialized approach combines cutting-edge technology with proven business methodologies to deliver measurable results and competitive advantage.
          </p>
          
          <div class="space-y-6">
            <div class="flex items-start">
              <div class="w-8 h-8 bg-kb-500 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
              </div>
              <div>
                <h3 class="text-lg font-semibold mb-2">Enterprise-Grade Solutions</h3>
                <p class="text-gray-400">Scalable architectures designed for enterprise demands and regulatory compliance.</p>
              </div>
            </div>
            <div class="flex items-start">
              <div class="w-8 h-8 bg-kb-500 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
              </div>
              <div>
                <h3 class="text-lg font-semibold mb-2">Proven Development Methodologies</h3>
                <p class="text-gray-400">Agile frameworks and industry best practices ensuring quality and reliability.</p>
              </div>
            </div>
            <div class="flex items-start">
              <div class="w-8 h-8 bg-kb-500 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
              </div>
              <div>
                <h3 class="text-lg font-semibold mb-2">24/7 Professional Support</h3>
                <p class="text-gray-400">Round-the-clock technical support ensuring uninterrupted business operations.</p>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Value Proposition Card -->
        <div class="bg-gray-800 p-8 rounded-2xl border border-gray-700">
          <h3 class="text-2xl font-bold mb-6">Calculate Your Technology ROI</h3>
          <div class="space-y-4">
            <div class="flex justify-between border-b border-gray-700 pb-2">
              <span>Development Efficiency</span>
              <span class="text-kg-400">+75% Delivery Speed</span>
            </div>
            <div class="flex justify-between border-b border-gray-700 pb-2">
              <span>System Reliability</span>
              <span class="text-kg-400">99.8% Uptime</span>
            </div>
            <div class="flex justify-between border-b border-gray-700 pb-2">
              <span>Cost Optimization</span>
              <span class="text-kg-400">-40% IT Expenses</span>
            </div>
          </div>
          <div class="mt-6">
            <a href="#featured-services" class="ki-btn ki-btn-on-dark">Request a quote</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CALL-TO-ACTION SECTION -->
  <section class="py-20" style="background-color: #f0f4ff;" id="cta-section">
    <div class="ki-shell">
      <div class="text-center">
        <h2 class="text-4xl font-bold text-gray-900 mb-6">Ready to start with the right offer?</h2>
        <p class="text-lg text-gray-600 mb-8 max-w-3xl mx-auto">
          Tell us whether you need systems and automation, managed ICT, or a skills and talent programme — we will send a scoped proposal.
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
          <div class="ki-card">
            <span class="ki-card-index">01</span>
            <h3 class="ki-card-title">Consultation</h3>
            <p class="ki-card-body">A conversation about the training or system you need — no obligation.</p>
          </div>
          <div class="ki-card">
            <span class="ki-card-index">02</span>
            <h3 class="ki-card-title">Proposal</h3>
            <p class="ki-card-body">A written plan with scope, timelines, and cost for your institution or business.</p>
          </div>
          <div class="ki-card">
            <span class="ki-card-index">03</span>
            <h3 class="ki-card-title">Delivery</h3>
            <p class="ki-card-body">On-site or scheduled delivery with support after go-live.</p>
          </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
          <a href="#featured-services" class="ki-btn">Request a quote</a>
          <x-front-end-btn linking="about" color="white" showme="" name="Learn About Our Process" />
        </div>
      </div>
    </div>
  </section>

  <!-- CLIENT PORTFOLIO -->
  <section id="our-clients">
    <x-clients></x-clients>
  </section>
  <x-quote-request service-id="S001" service-name="Digital Systems & Automation" />
</x-app-layout>