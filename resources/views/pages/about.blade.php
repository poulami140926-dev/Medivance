@extends('layouts.app')

@section('title', 'About Us | Medivance Education | NEET JEE Coaching Institute | Best NEET Coaching Centre at Arambagh')

@section('content')
<div class="about-page">
    <!-- HERO SECTION -->


    <section class="mv-hero">
      <div class="container">

        <div class="mv-hero-main">

          <div class="mv-hero-content">

            <div class="mv-tags">

              <span>
                <i class="bi bi-mortarboard"></i>
                100% KOTA FACULTY
              </span>
            </div>

            <h1>
              Built on the Academic
              Experience of
              <span>Kota Faculty.</span>
            </h1>

            <div class="mv-yellow-line"></div>

            <p>
              At Medivance, we bring Kota's proven teaching
              culture to Arambagh — so students can prepare for
              NEET, JEE and beyond under experienced Kota
              faculty, with the same academic edge, closer to home.
            </p>

          </div>

        </div>

        <!-- FEATURE CARDS -->
        <div class="mv-feature-grid">

          <div class="mv-feature-card">
            <div class="mv-feature-icon">
              <i class="bi bi-mortarboard"></i>
            </div>
            <h3>100% Kota Faculty</h3>
            <p>Teachers with previous Kota teaching experience</p>
            <span></span>
          </div>

          <div class="mv-feature-card">
            <div class="mv-feature-icon">
              <i class="bi bi-book"></i>
            </div>
            <h3>Kota-Style Conceptual</h3>
            <p>Strong fundamentals for serious competitive preparation</p>
            <span></span>
          </div>

          <div class="mv-feature-card">
            <div class="mv-feature-icon">
              <i class="bi bi-bullseye"></i>
            </div>
            <h3>NEET & JEE Focused Discipline</h3>
            <p>Structured preparation, tests and performance tracking</p>
            <span></span>
          </div>

          <div class="mv-feature-card">
            <div class="mv-feature-icon">
              <i class="bi bi-house"></i>
            </div>
            <h3>Arambagh's Home Advantage</h3>
            <p>Serious preparation without sending students away from home</p>
            <span></span>
          </div>

        </div>

        <!-- CTA -->
        <div class="mv-hero-cta">
          <div class="mv-trophy">
            <i class="bi bi-trophy"></i>
          </div>

          <div class="mv-cta-title">
            <small>BUILD A BRIGHTER TOMORROW</small>
            <h2>Your Dream. Our Mission.</h2>
          </div>

          <p>Join Medivance and take the first step towards a successful career.</p>

          <a href="{{ route('contact') }}">
            ENQUIRE FOR ADMISSION
            <i class="bi bi-arrow-right"></i>
          </a>
        </div>

      </div>
    </section>


    <!-- INTRODUCTION -->

    <section class="mv-about-section">
      <div class="container">
        <div class="row align-items-center g-4">

          <!-- LEFT CONTENT -->
          <div class="col-lg-6">
            <div class="mv-about-content">

              <span class="mv-about-tag">ABOUT MEDIVANCE</span>

              <h2>
                We Built Medivance to Bring Kota's Academic
                Edge to Arambagh.
              </h2>

              <div class="mv-about-underline"></div>


              <p>
                Medivance was founded with a clear purpose: to bring
                the proven academic culture of
                <span class="text-danger fw-bold">Kota</span>
                closer to students in
                <span class="text-danger fw-bold">Arambagh</span>.
                We built Medivance so families would not
                have to send students far from home to access
                experienced faculty, structured preparation and
                serious NEET / JEE guidance.
              </p>


              <p>
                Here, Kota teaching experience meets local
                accessibility — combining concept-based teaching,
                disciplined practice, regular tests, mentorship and
                the comfort of learning closer to home.
              </p>

            </div>
          </div>

          <!-- RIGHT IMAGE -->
          <div class="col-lg-6">

            <div class="mv-about-visual">

              <img src="{{ asset('img/about.webp') }}" alt="Medivance Classroom Teaching" width="1000" height="640" loading="lazy" decoding="async">

              <!-- IMAGE CAPTION -->
              <div class="mv-about-caption">

                <div class="mv-caption-icon">
                  <i class="bi bi-trophy"></i>
                </div>

                <div class="mv-caption-text">
                  <h5>KOTA EXPERIENCE. ARAMBAGH ADVANTAGE.</h5>
                  <p>The best of Kota, closer to home.</p>
                </div>

              </div>

            </div>

          </div>

        </div>
      </div>
    </section>


    <!-- WHY CHOOSE US -->


    <section class="why-section section-padding">
      <div class="why-bg-overlay"></div>

      <div class="container">

        <div class="text-center mb-5 why-heading">
          <span class="section-tag">WHY MEDIVANCE</span>

          <h2 class="section-title">
            Why Choose
            <span class="text-danger fw-bold">Medivance?</span>
          </h2>

          <p class="section-desc mx-auto">
            Why travel to Kolkata or Kota when structured, quality
            competitive-exam preparation can be closer to home?
          </p>
        </div>

        <div class="why-list">

          <div class="why-feature">
            <div class="why-number">01</div>
            <div class="why-icon">
              <i class="bi bi-person-video3"></i>
            </div>
            <div class="why-content">
              <h5>Experienced Faculty</h5>
              <p>
                Faculty recruitment focused on experienced Kota educators,
                including former ALLEN/Bansal educators, IITians, M.Tech
                professionals and NEET achievers, subject to confirmed
                appointments.
              </p>
            </div>
          </div>

          <div class="why-feature">
            <div class="why-number">02</div>
            <div class="why-icon">
              <i class="bi bi-people"></i>
            </div>
            <div class="why-content">
              <h5>Smaller Batches</h5>
              <p>
                Smaller batch sizes designed to support individual
                attention, better interaction and doubt resolution.
              </p>
            </div>
          </div>

          <div class="why-feature">
            <div class="why-number">03</div>
            <div class="why-icon">
              <i class="bi bi-wallet2"></i>
            </div>
            <div class="why-content">
              <h5>Affordable Preparation</h5>
              <p>
                An accessible local coaching option compared with the
                combined expenses of outstation coaching and accommodation.
              </p>
            </div>
          </div>

          <div class="why-feature">
            <div class="why-number">04</div>
            <div class="why-icon">
              <i class="bi bi-translate"></i>
            </div>
            <div class="why-content">
              <h5>English & Bengali Support</h5>
              <p>
                Academic support in English and Bengali to help students
                understand concepts with greater confidence.
              </p>
            </div>
          </div>

          <div class="why-feature">
            <div class="why-number">05</div>
            <div class="why-icon">
              <i class="bi bi-laptop-file"></i>
            </div>
            <div class="why-content">
              <h5>Smart Classrooms</h5>
              <p>
                Smart classroom learning supported by structured study
                materials and organised academic resources.
              </p>
            </div>
          </div>

          <div class="why-feature">
            <div class="why-number">06</div>
            <div class="why-icon">
              <i class="bi bi-bar-chart"></i>
            </div>
            <div class="why-content">
              <h5>Tests & Parent Counselling</h5>
              <p>
                Regular mock tests, performance tracking, doubt-clearing
                sessions and parent counselling.
              </p>
            </div>
          </div>

        </div>
      </div>
    </section>


    <!-- ACADEMIC PROGRAMMES -->
    

    <!-- PROGRAMME TABLE -->


  <!-- TEACHING MODE -->
  <section class="section-padding">
    <div class="container">
      <div class="row g-4 align-items-stretch">
        <div class="col-lg-6">
          <div class="mode-box">
            <span class="section-tag">FLEXIBLE LEARNING</span>
            <h2 class="section-title">Offline + Online Learning</h2>
            <p class="section-desc">
              Medivance offers offline and online learning with hybrid
              academic support to help students access structured
              preparation.
            </p>

            <div class="mode-item">
              <i class="bi bi-building"></i>
              <div>
                <h6>Classroom Learning</h6>
                <p>
                  Structured classroom sessions and direct faculty
                  interaction.
                </p>
              </div>
            </div>

            <div class="mode-item">
              <i class="bi bi-laptop"></i>
              <div>
                <h6>Online Learning</h6>
                <p>Online academic support for flexible learning access.</p>
              </div>
            </div>

            <div class="mode-item">
              <i class="bi bi-clipboard-check"></i>
              <div>
                <h6>CBT / OMR Test Series</h6>
                <p>Practice tests with performance analysis and review.</p>
              </div>
            </div>
          </div>
        </div>


        <div class="col-lg-6">
          <div class="scholarship-box h-100 d-flex flex-column justify-content-center">

            <img src="{{ asset('img/schol.webp') }}" alt="M-Star Scholarship" class="scholarship-banner-img" width="1000" height="816" loading="lazy" decoding="async">

            <div class="scholarship-content">
              

              <div>
                <a href="{{ route('contact') }}" class="btn scholarship-btn">
                  Enquire About Scholarship
                  <i class="bi bi-arrow-right ms-2"></i>
                </a>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- LOCATION CTA -->
  <section class="journey-section">
    <div class="journey-banner">
      <div class="journey-content">
        <span class="journey-badge">START YOUR JOURNEY</span>

        <h2>Big Dreams Deserve Better Preparation.</h2>

        <p>
          Build your foundation, sharpen your strategy and prepare to excel
          in NEET, JEE and beyond with expert guidance and structured
          learning at Medivance Education.
        </p>

        <div class="journey-bottom">
          <div class="journey-address">
            <i class="bi bi-geo-alt-fill"></i>
            Link Road, Arambagh, Hooghly, West Bengal
          </div>

          <a href="#contact" class="journey-btn">
            Contact for Admission
            <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </section>
  </div>
@endsection

