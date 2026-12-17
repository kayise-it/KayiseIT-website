<x-app-layout>
  @section('meta')
  @php
  $metaTitle = "About KAYISE IT — Systems, managed ICT and skills";
  $metaDescription = \App\Support\KayiseOffers::MESSAGE;
  $metaKeywords = "KAYISE IT, About, Nelspruit, Digital Systems, Managed ICT, Digital Skills, Internships, MICT SETA, Mpumalanga";
  @endphp
  @endsection

  <x-page-header
      title="About KAYISE IT"
      subtitle="Digital systems, managed technology and people for the digital economy"
      hero-id="about-hero-new"
      background-image="images/KayiseIT-Team.jpg"
      height="h-96" />

  @include('_about')

  @if($organogramEmployees->isNotEmpty())
  <section class="ki-about-section ki-about-section--muted" id="our-team">
    <div class="ki-shell">
      <div class="ki-about-section-head ki-reveal">
        <span class="ki-kicker">Our people</span>
        <h2 class="ki-about-heading ki-about-heading--center">The team behind the work</h2>
        <p class="ki-about-lead ki-about-lead--center">
          Commercial delivery and skills programmes run by the same people — not as a separate CSR poster.
        </p>
      </div>

      <div class="ki-reveal" style="animation-delay: 0.08s">
        <x-organogram-canvas
            instance-id="about"
            variant="public"
            :employees="$organogramEmployees"
            :editable="false"
            :zoomable="false"
            :auto-init="true"
            :show-toolbar="true"
            title=""
            hint="How the team reports — use Fit or Expand all if needed."
            empty-message="Team structure coming soon."
        />
      </div>
    </div>
  </section>
  @endif

  <section class="ki-about-section" id="vision-mission">
    <div class="ki-shell">
      <div class="ki-about-section-head ki-reveal">
        <span class="ki-kicker">Purpose</span>
        <h2 class="ki-about-heading ki-about-heading--center">What we aim for</h2>
      </div>

      <div class="ki-about-purpose ki-reveal">
        <div class="ki-about-purpose-block">
          <h3 class="ki-about-purpose-title">Vision</h3>
          <p>
            To be South Africa’s leading technology company that achieves exceptional profitability while creating transformative opportunities for youth through business excellence and social impact.
          </p>
        </div>
        <div class="ki-about-purpose-block">
          <h3 class="ki-about-purpose-title">Mission</h3>
          <p>
            To drive profitable business growth through world-class IT solutions while developing South African youth into skilled ICT professionals through comprehensive training and internship programmes.
          </p>
        </div>
      </div>

      <div class="ki-about-values ki-reveal" style="animation-delay: 0.1s">
        <div class="ki-card">
          <span class="ki-card-index">01</span>
          <h4 class="ki-card-title">Profitability</h4>
          <p class="ki-card-body">Financial discipline, measurable ROI, and growth that funds the training work.</p>
        </div>
        <div class="ki-card">
          <span class="ki-card-index">02</span>
          <h4 class="ki-card-title">Youth development</h4>
          <p class="ki-card-body">Training, mentorship, and career pathways for young South Africans entering ICT.</p>
        </div>
        <div class="ki-card">
          <span class="ki-card-index">03</span>
          <h4 class="ki-card-title">Integrated excellence</h4>
          <p class="ki-card-body">Commercial delivery and skills programmes run as one business.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="ki-about-section ki-about-section--dark" id="visual-gallery">
    <div class="ki-shell">
      <div class="ki-about-section-head ki-reveal">
        <span class="ki-kicker ki-kicker--on-dark">In the field</span>
        <h2 class="ki-about-heading ki-about-heading--center ki-about-heading--light">Work, training, and community</h2>
        <p class="ki-about-lead ki-about-lead--center ki-about-lead--muted">
          Moments from programmes, placements, and delivery — not stock art. Browse the full collection in the gallery.
        </p>
      </div>

      <div class="ki-about-section-cta ki-reveal">
        <a href="{{ route('gallery') }}" class="ki-about-btn ki-about-btn--on-dark">Open the gallery</a>
      </div>
    </div>
  </section>

  @if(isset($partners) && $partners->isNotEmpty())
  <section class="ki-about-section" id="our-partners">
    <div class="ki-shell">
      <div class="ki-about-section-head ki-reveal">
        <span class="ki-kicker">Partners</span>
        <h2 class="ki-about-heading ki-about-heading--center">Who we build with</h2>
        <p class="ki-about-lead ki-about-lead--center">
          Education, skills, and industry partners that make programmes and placements possible.
        </p>
      </div>

      <div class="ki-about-partners ki-reveal">
        @foreach($partners as $dbPartner)
          @php
            $pLogoUrl = $dbPartner->logo_path;
            if ($pLogoUrl && str_starts_with($pLogoUrl, 'partners/')) {
                $pLogoUrl = 'images/partners/' . basename($pLogoUrl);
            }
          @endphp
          <article class="ki-about-partner">
            @if($pLogoUrl)
              <img src="{{ asset($pLogoUrl) }}" alt="{{ $dbPartner->name }}" loading="lazy">
            @endif
            <h3>{{ $dbPartner->name }}</h3>
            @if($dbPartner->description)
              <p>{{ $dbPartner->description }}</p>
            @endif
          </article>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <x-cta.block
      template="spotlight-rise"
      primary-href="{{ route('contact') }}"
      secondary-href="mailto:{{ config('company.email') }}"
  />
</x-app-layout>
