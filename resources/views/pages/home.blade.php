@extends('layouts.app')

@section('title', 'Medivance Education | NEET JEE Coaching Institute')

@section('content')
<!-- HERO SLIDER -->
@if ($slides->isNotEmpty())
  <section class="hero-section">
    <div id="mainHeroSlider" class="carousel slide carousel-fade" @if ($slides->count() > 1) data-bs-ride="carousel" data-bs-interval="5500" @endif>
      @if ($slides->count() > 1)
        <div class="carousel-indicators">
          @foreach ($slides as $slide)
            <button type="button" data-bs-target="#mainHeroSlider" data-bs-slide-to="{{ $loop->index }}"
              class="{{ $loop->first ? 'active' : '' }}" aria-label="Slide {{ $loop->iteration }}"></button>
          @endforeach
        </div>
      @endif

      <div class="carousel-inner">
        @foreach ($slides as $slide)
          <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
            <img src="{{ $slide->image_url }}" class="d-block w-100 hero-slide-img" alt="{{ $slide->alt_text }}" />
          </div>
        @endforeach
      </div>

      @if ($slides->count() > 1)
        <button class="carousel-control-prev hero-arrow" type="button" data-bs-target="#mainHeroSlider"
          data-bs-slide="prev" aria-label="Previous slide">
          <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next hero-arrow" type="button" data-bs-target="#mainHeroSlider"
          data-bs-slide="next" aria-label="Next slide">
          <span class="carousel-control-next-icon"></span>
        </button>
      @endif
    </div>
  </section>
@endif

  <!-- QUICK LINKS -->
  <section class="quick-bar">
    <div class="container">
        <div class="row g-3">

            <div class="col-6 col-lg-3">
                <a href="{{ route('courses') }}" class="quick-item">
                    <div class="quick-icon">
                        <i class="bi bi-heart-pulse"></i>
                    </div>
                    <div class="quick-text">
                        <strong>NEET</strong>
                        <small>Medical Entrance</small>
                    </div>
                    <i class="bi bi-arrow-right quick-arrow"></i>
                </a>
            </div>

            <div class="col-6 col-lg-3">
                <a href="{{ route('courses') }}" class="quick-item">
                    <div class="quick-icon">
                        <i class="bi bi-cpu"></i>
                    </div>
                    <div class="quick-text">
                        <strong>JEE</strong>
                        <small>Engineering Entrance</small>
                    </div>
                    <i class="bi bi-arrow-right quick-arrow"></i>
                </a>
            </div>

            <div class="col-6 col-lg-3">
                <a href="{{ route('courses') }}" class="quick-item">
                    <div class="quick-icon">
                        <i class="bi bi-book"></i>
                    </div>
                    <div class="quick-text">
                        <strong>FOUNDATION</strong>
                        <small>Classes 8–10</small>
                    </div>
                    <i class="bi bi-arrow-right quick-arrow"></i>
                </a>
            </div>

            <div class="col-6 col-lg-3">
                <a href="{{ route('courses') }}" class="quick-item">
                    <div class="quick-icon">
                        <i class="bi bi-trophy"></i>
                    </div>
                    <div class="quick-text">
                        <strong>JEE ADVANCED</strong>
                        <small>Advanced Problem Solving</small>
                    </div>
                    <i class="bi bi-arrow-right quick-arrow"></i>
                </a>
            </div>

        </div>
    </div>
</section>

  <!-- ABOUT -->
  <section class="section-space">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <div class="intro-image">
            <img src="{{ asset('img/about.png') }}" alt="Students studying together" />

            <div class="intro-experience">
              <strong>LEARN</strong>
              <small>WITH PURPOSE & CONFIDENCE</small>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <span class="section-kicker">WELCOME TO MEDIVANCE</span>

          <h2 class="section-heading">
            Your Journey To Medical & Engineering Excellence Starts Here
          </h2>

          <p class="section-desc">
            Medivance Education is focused on helping students prepare for
            medical and engineering entrance examinations through structured
            NEET and JEE coaching.
          </p>

          <p class="section-desc">
            Our approach emphasises strong fundamentals, guided problem
            solving, regular mock tests, doubt-clearing sessions and
            performance reviews throughout the preparation journey.
          </p>

          <div class="intro-point">
            <i class="bi bi-check-circle-fill"></i>
            <div>
              <strong>Concept-Based Learning</strong>
              <small>Strengthen Physics, Chemistry, Biology and Mathematics
                fundamentals.</small>
            </div>
          </div>

          <div class="intro-point">
            <i class="bi bi-check-circle-fill"></i>
            <div>
              <strong>Structured Preparation</strong>
              <small>Prepare with a structured syllabus plan and regular
                practice.</small>
            </div>
          </div>

          <div class="intro-point">
            <i class="bi bi-check-circle-fill"></i>
            <div>
              <strong>Academic Mentorship</strong>
              <small>Track progress with tests, feedback and academic
                mentoring.</small>
            </div>
          </div>

          <a href="{{ route('about') }}" class="btn-yellow mt-4">
            DISCOVER MEDIVANCE <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- COURSES -->
  <section class="section-space course-section">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-kicker">ACADEMIC PROGRAMS</span>
        <h2 class="section-heading">Explore Our Courses</h2>
        <p class="section-desc">
          Choose the right learning pathway for your academic goals.
        </p>
      </div>

      <div class="row g-4">
        <!-- MEDI NURTURE -->
        <div class="col-md-6 col-lg-4">
         <div class="course-fee-card offline-card">
            <div class="course-card-top">
              <div class="course-card-icon">
                <i class="bi bi-clipboard2-pulse"></i>
              </div>
              <div>
                <span class="course-level">CLASS XI</span>
                <h4>NEET Achiever</h4>
              </div>
            </div>
            <p>
              Two-year classroom programme for medical entrance preparation.
            </p>
            <div class="course-price"><i class="bi bi-currency-rupee"></i>30,000 <small>/ Year</small></div>
            <div class="course-duration">
              <i class="bi bi-clock"></i> 2 Years
            </div>
            <a href="{{ route('contact') }}" class="course-enquire-btn">
              Enquire Now <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>

        <!-- MEDI ACHIEVER -->
        <div class="col-md-6 col-lg-4">
         <div class="course-fee-card offline-card featured-course">
            <div class="course-card-top">
              <div class="course-card-icon yellow-icon">
                <i class="bi bi-diagram-3"></i>
              </div>
              <div>
                <span class="course-level">CLASS XII</span>
                <h4>NEET Target</h4>
              </div>
            </div>
            <p>Focused one-year classroom preparation for NEET examination.</p>
            <div class="course-price"><i class="bi bi-currency-rupee"></i>35,000 <small>/ Annual</small></div>
            <div class="course-duration">
              <i class="bi bi-clock"></i> 1 Year
            </div>
            <a href="{{ route('contact') }}" class="course-enquire-btn">
              Enquire Now <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>

        <!-- MEDI ASPIRE NEET -->
        <div class="col-md-6 col-lg-4">
           <div class="course-fee-card offline-card">
            <div class="course-card-top">
              <div class="course-card-icon">
                <i class="bi bi-atom"></i>
              </div>
              <div>
                <span class="course-level">CLASS XI</span>
                <h4>JEE Achiever</h4>
              </div>
            </div>
            <p>
              Two-year classroom programme for engineering entrance preparation.
            </p>
            <div class="course-price"><i class="bi bi-currency-rupee"></i>30,000 <small>/ Year</small></div>
            <div class="course-duration">
              <i class="bi bi-clock"></i> 2 Years
            </div>
            <a href="{{ route('contact') }}" class="course-enquire-btn">
              Enquire Now <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>

        <!-- MEDI TARGET NEET -->
      
      </div>

      <div class="text-center mt-5">
        <a href="{{ route('courses') }}" class="btn btn-view-all">
          View All Courses
          <i class="bi bi-arrow-right ms-2"></i>
        </a>
      </div>
    </div>
  </section>


  <section class="section-padding">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-tag">WHAT WE OFFER</span>
        <h2 class="section-title">Our Academic Programmes</h2>
        <p class="section-desc">
          Structured academic preparation for every stage of a student's
          learning journey.
        </p>
      </div>

      <div class="programme-roadmap-section">
        <div class="programme-roadmap">
          <div class="roadmap-line">
            <svg viewBox="0 0 1200 250" preserveAspectRatio="none">
              <path d="M40,125
             C140,125 140,45 240,45
             S340,205 440,205
             S540,45 640,45
             S740,205 840,205
             S940,45 1040,45
             S1140,125 1160,125" fill="none" stroke="#0d6efd" stroke-width="7" stroke-linecap="round"
                stroke-linejoin="round" stroke-dasharray="none" />
            </svg>
          </div>

          <div class="roadmap-items">
            <!-- 01 -->
            <div class="roadmap-programme rp-1">
              <div class="roadmap-point">
                <span>01</span>
              </div>

              <div class="roadmap-content">
                <div class="roadmap-icon">
                  <i class="bi bi-heart-pulse"></i>
                </div>

                <small>MEDICAL ENTRANCE</small>
                <h4>NEET-UG</h4>

                <p>
                  Classes XI–XII & Repeaters. NCERT learning, Biology
                  mastery, mock tests and mentorship.
                </p>
              </div>
            </div>

            <!-- 02 -->
            <div class="roadmap-programme rp-2">
              <div class="roadmap-point">
                <span>02</span>
              </div>

              <div class="roadmap-content">
                <div class="roadmap-icon">
                  <i class="bi bi-atom"></i>
                </div>

                <small>ENGINEERING ENTRANCE</small>
                <h4>JEE Main & Advanced</h4>

                <p>
                  Physics, Chemistry and Mathematics with advanced
                  problem-solving and exam preparation.
                </p>
              </div>
            </div>

            <!-- 03 -->
            <div class="roadmap-programme rp-3">
              <div class="roadmap-point">
                <span>03</span>
              </div>

              <div class="roadmap-content">
                <div class="roadmap-icon">
                  <i class="bi bi-droplet"></i>
                </div>

                <small>EARLY LEARNING</small>
                <h4>Foundation</h4>

                <p>
                  Classes VII–X. Science, Mathematics, Olympiads and
                  competitive learning foundations.
                </p>
              </div>
            </div>

            <!-- 04 -->
            <div class="roadmap-programme rp-4">
              <div class="roadmap-point">
                <span>04</span>
              </div>

              <div class="roadmap-content">
                <div class="roadmap-icon">
                  <i class="bi bi-buildings"></i>
                </div>

                <small>BOARD PREPARATION</small>
                <h4>CBSE & Boards</h4>

                <p>
                  Classes IX–XII. Revision, concept strengthening, mock
                  examinations and board preparation.
                </p>
              </div>
            </div>

            <!-- 05 -->
            <div class="roadmap-programme rp-5">
              <div class="roadmap-point">
                <span>05</span>
              </div>

              <div class="roadmap-content">
                <div class="roadmap-icon">
                  <i class="bi bi-display"></i>
                </div>

                <small>FLEXIBLE LEARNING</small>
                <h4>Hybrid & Test Series</h4>

                <p>
                  Online & offline classes, CBT/OMR tests, doubt sessions
                  and performance analysis.
                </p>
              </div>
            </div>

            <!-- 06 -->
            <div class="roadmap-programme rp-6">
              <div class="roadmap-point">
                <span>06</span>
              </div>

              <div class="roadmap-content">
                <div class="roadmap-icon">
                  <i class="bi bi-award"></i>
                </div>

                <small>COMPETITIVE SKILLS</small>
                <h4>Olympiad</h4>

                <p>
                  Classes VII–X. Olympiad-focused learning, academic
                  enrichment and analytical thinking.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- WHY MEDIVANCE -->
  <section class="academic-path-section">
    <div class="academic-path-container">
      <!-- Section Heading -->
      <div class="academic-heading">
        <span class="academic-tag">
          <i class="bi bi-mortarboard"></i>
          COURSE STRUCTURE
        </span>

        <h2>Choose Your Academic Path</h2>
        <p>Find the right programme for your academic goals</p>
      </div>

      <div class="academic-layout">
        <!-- LEFT IMAGE PANEL -->
        <div class="academic-student-panel">
          <div class="student-decoration student-circle"></div>
          <div class="student-decoration student-circle2"></div>

          <img src="{{ asset('img/stud1.png') }}" alt="Medivance Students" class="academic-students-img" />

          <div class="student-bottom-text">
            <div class="student-cap-icon">
              <i class="bi bi-mortarboard"></i>
            </div>

            <div>
              <span>Explore Our</span>
              <strong>Programmes</strong>
            </div>
          </div>
        </div>

        <!-- RIGHT PROGRAMME STRUCTURE -->
        <div class="academic-programmes-panel">
          <!-- Table Header -->
          <div class="academic-table-header">
            <div class="header-programme">
              <i class="bi bi-book"></i>
              Programme
            </div>

            <div class="header-target">
              <i class="bi bi-people"></i>
              Target Students
            </div>

            <div class="header-duration">
              <i class="bi bi-calendar3"></i>
              Duration
            </div>
          </div>

          <!-- NEET GROUP -->
          <div class="academic-group neet-group">
            <div class="group-label">
              <div class="group-icon">
                <i class="bi bi-heart-pulse"></i>
              </div>

              <strong>NEET</strong>
              <span>Programmes</span>
            </div>

            <div class="group-courses">
              <div class="academic-row">
                <div class="programme-name">NEET Achiever</div>
                <div class="programme-target">Class XI</div>
                <div class="programme-duration">2 Years</div>
              </div>

              <div class="academic-row">
                <div class="programme-name">NEET Target</div>
                <div class="programme-target">Class XII</div>
                <div class="programme-duration">1 Year</div>
              </div>

              <div class="academic-row">
                <div class="programme-name">NEET Repeater</div>
                <div class="programme-target">Class XII Passed</div>
                <div class="programme-duration">1 Year</div>
              </div>
            </div>
          </div>

          <!-- JEE GROUP -->
          <div class="academic-group jee-group">
            <div class="group-label">
              <div class="group-icon">
                <i class="bi bi-atom"></i>
              </div>

              <strong>JEE</strong>
              <span>Programmes</span>
            </div>

            <div class="group-courses">
              <div class="academic-row">
                <div class="programme-name">JEE Achiever</div>
                <div class="programme-target">Class XI</div>
                <div class="programme-duration">2 Years</div>
              </div>

              <div class="academic-row">
                <div class="programme-name">JEE Target</div>
                <div class="programme-target">Class XII</div>
                <div class="programme-duration">1 Year</div>
              </div>

              <div class="academic-row">
                <div class="programme-name">JEE Repeater</div>
                <div class="programme-target">Class XII Passed</div>
                <div class="programme-duration">1 Year</div>
              </div>
            </div>
          </div>


          <div class="academic-group jee-group school-group">
            <div class="group-label">

              <div class="group-icon">
                <i class="bi bi-atom"></i>
              </div>

              <strong>School</strong>
              <span>Programmes</span>
            </div>

            <div class="group-courses">
              <div class="academic-row">
                <div class="programme-name">Foundation</div>
                <div class="programme-target">Classes VII–X</div>
                <div class="programme-duration">2 Years</div>
              </div>

              <div class="academic-row">
                <div class="programme-name">Board Excellence</div>
                <div class="programme-target">Classes IX–XII</div>
                <div class="programme-duration">Annual</div>
              </div>

              <div class="academic-row">
                <div class="programme-name">Olympiad Excellence</div>
                <div class="programme-target">Classes VII–X</div>
                <div class="programme-duration">Annual</div>
              </div>
            </div>
          </div>


        </div>

        <!-- OTHER PROGRAMMES -->

      </div>
    </div>
    </div>
  </section>

  <!-- LEARNING JOURNEY
    <section class="section-space process-section">
        <div class="container">

            <div class="text-center mb-5">
                <span class="section-kicker" style="color:var(--yellow)">YOUR LEARNING JOURNEY</span>
                <h2 class="section-heading">From Preparation To Progress</h2>
                <p class="section-desc">A structured approach to make learning more effective.</p>
            </div>

            <div class="row g-4">

                <div class="col-md-6 col-lg-3">
                    <div class="process-card">
                        <div class="process-number">01</div>
                        <h5>Understand</h5>
                        <p>Develop clarity in concepts and fundamentals.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="process-card">
                        <div class="process-number">02</div>
                        <h5>Practice</h5>
                        <p>Apply knowledge through questions and exercises.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="process-card">
                        <div class="process-number">03</div>
                        <h5>Evaluate</h5>
                        <p>Review performance and identify improvement areas.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="process-card">
                        <div class="process-number">04</div>
                        <h5>Improve</h5>
                        <p>Build confidence through continuous learning.</p>
                    </div>
                </div>

            </div>
        </div>
    </section> -->

  <!-- FACULTY -->
  <section class="section-space wave-bg-section">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-kicker">OUR FACULTY</span>
        <h2 class="section-heading">Meet Our Faculty</h2>
        <p class="section-desc">
          Learn with dedicated academic guidance and subject-focused support.
        </p>
      </div>

      <div class="row g-4 justify-content-center">
        <!-- Vaishnavi Bharadwaj -->
        <div class="col-md-5 col-lg-4">
          <div class="faculty-card">
            <div class="faculty-photo">
              <img src="" alt="Vaishnavi Bharadwaj" />
            </div>
            <div class="faculty-info">
              <h5>Vaishnavi Bharadwaj</h5>
              <p>Biology Faculty</p>
            </div>
          </div>
        </div>

        <!-- Rohit Kumar Yadav -->
        <div class="col-md-5 col-lg-4">
          <div class="faculty-card">
            <div class="faculty-photo">
              <img src="" alt="Rohit Kumar Yadav" />
            </div>
            <div class="faculty-info">
              <h5>Rohit Kumar Yadav</h5>
              <p>MBBS – 1st Year</p>
              <p>College: PCSGMCH</p>
            </div>
          </div>
        </div>
      </div>

      <div class="text-center mt-5">
        <a href="{{ route('faculty') }}" class="btn btn-view-all">
          View All

          <i class="bi bi-arrow-right ms-2"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- RESULTS / ACHIEVEMENTS
    <section class="section-space results-section" id="results">
        <div class="container">

            <div class="text-center mb-5">
                <span class="section-kicker">ACADEMIC EXCELLENCE</span>
                <h2 class="section-heading">Every Achievement Starts With Effort</h2>
                <p class="section-desc">We focus on building the knowledge and skills students need to progress.</p>
            </div>

            <div class="row g-4">

                <div class="col-6 col-lg-3">
                    <div class="result-card">
                        <i class="bi bi-heart-pulse"></i>
                        <h5>NEET Preparation</h5>
                        <p>Medical entrance learning</p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="result-card">
                        <i class="bi bi-cpu"></i>
                        <h5>JEE Preparation</h5>
                        <p>Engineering entrance learning</p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="result-card">
                        <i class="bi bi-journal-bookmark"></i>
                        <h5>Biology</h5>
                        <p>NEET subject preparation</p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="result-card">
                        <i class="bi bi-trophy"></i>
                        <h5>JEE Advanced</h5>
                        <p>Advanced problem solving</p>
                    </div>
                </div>

            </div>
        </div>
    </section> -->

  <!-- TESTIMONIALS -->
  <section class="section-space testimonial-section">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-kicker">STUDENT VOICES</span>
        <h2 class="section-heading">Experiences That Inspire</h2>
        <p class="section-desc">
          Hear what our students say about their learning journey.
        </p>
      </div>

      <div class="testimonial-slider-wrapper">
        <div class="testimonial-slider" id="testimonialSlider">
          <div class="testimonial-slide">
            <div class="testimonial-card">
              <div class="testimonial-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
              <p>
                "The structured approach to learning helped me understand
                concepts and stay consistent with my preparation."
              </p>
              <div class="testimonial-user">
                <div class="testimonial-avatar">
                  <i class="bi bi-person-fill"></i>
                </div>
                <div>
                  <strong>Student Name</strong>
                  <small>NEET Aspirant</small>
                </div>
              </div>
            </div>
          </div>

          <div class="testimonial-slide">
            <div class="testimonial-card">
              <div class="testimonial-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
              <p>
                "Regular practice and academic guidance helped me improve my
                confidence in problem solving."
              </p>
              <div class="testimonial-user">
                <div class="testimonial-avatar">
                  <i class="bi bi-person-fill"></i>
                </div>
                <div>
                  <strong>Student Name</strong>
                  <small>JEE Aspirant</small>
                </div>
              </div>
            </div>
          </div>

          <div class="testimonial-slide">
            <div class="testimonial-card">
              <div class="testimonial-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
              <p>
                "The learning environment encouraged me to become more
                organised and focused on my studies."
              </p>
              <div class="testimonial-user">
                <div class="testimonial-avatar">
                  <i class="bi bi-person-fill"></i>
                </div>
                <div>
                  <strong>Student Name</strong>
                  <small>Foundation Student</small>
                </div>
              </div>
            </div>
          </div>

          <div class="testimonial-slide">
            <div class="testimonial-card">
              <div class="testimonial-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
              <p>
                "The learning environment encouraged me to become more
                organised and focused on my studies."
              </p>
              <div class="testimonial-user">
                <div class="testimonial-avatar">
                  <i class="bi bi-person-fill"></i>
                </div>
                <div>
                  <strong>Student Name</strong>
                  <small>Foundation Student</small>
                </div>
              </div>
            </div>
          </div>

          <div class="testimonial-slide">
            <div class="testimonial-card">
              <div class="testimonial-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
              <p>
                "The learning environment encouraged me to become more
                organised and focused on my studies."
              </p>
              <div class="testimonial-user">
                <div class="testimonial-avatar">
                  <i class="bi bi-person-fill"></i>
                </div>
                <div>
                  <strong>Student Name</strong>
                  <small>Foundation Student</small>
                </div>
              </div>
            </div>
          </div>

          <div class="testimonial-slide">
            <div class="testimonial-card">
              <div class="testimonial-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
              <p>
                "The learning environment encouraged me to become more
                organised and focused on my studies."
              </p>
              <div class="testimonial-user">
                <div class="testimonial-avatar">
                  <i class="bi bi-person-fill"></i>
                </div>
                <div>
                  <strong>Student Name</strong>
                  <small>Foundation Student</small>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="testimonial-controls">
          <button type="button" class="testimonial-arrow" onclick="moveTestimonial(-1)">
            <i class="bi bi-arrow-left"></i>
          </button>

          <div class="testimonial-dots" id="testimonialDots"></div>

          <button type="button" class="testimonial-arrow" onclick="moveTestimonial(1)">
            <i class="bi bi-arrow-right"></i>
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- BLOG / RESOURCES -->
  <section class="section-space course-section" id="resources">
    <div class="container">
      <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-5">
        <div>
          <span class="section-kicker">KNOWLEDGE CENTRE</span>
          <h2 class="section-heading mb-0">Learning Resources</h2>
        </div>
        <a href="#" class="btn-yellow">VIEW ALL ARTICLES <i class="bi bi-arrow-right"></i></a>
      </div>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="blog-card">
            <img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=700&q=80"
              alt="Study books" />
            <div class="blog-content">
              <small>STUDY TIPS</small>
              <h5>How To Build A Consistent Study Routine</h5>
              <p>
                Explore practical ways to organise your preparation and make
                better use of study time.
              </p>
              <a href="#" class="course-more">READ MORE <i class="bi bi-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="blog-card">
            <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=700&q=80"
              alt="Exam preparation" />
            <div class="blog-content">
              <small>EXAM PREPARATION</small>
              <h5>Smart Ways To Prepare For Competitive Exams</h5>
              <p>
                Understand the importance of planning, practice and regular
                assessment.
              </p>
              <a href="#" class="course-more">READ MORE <i class="bi bi-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="blog-card">
            <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=700&q=80"
              alt="Student learning" />
            <div class="blog-content">
              <small>STUDENT GUIDANCE</small>
              <h5>Why Conceptual Understanding Matters</h5>
              <p>
                Discover how strong fundamentals support long-term academic
                progress.
              </p>
              <a href="#" class="course-more">READ MORE <i class="bi bi-arrow-right"></i></a>
            </div>
          </div>
        </div>
        
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="section-space faq-section">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-kicker">HAVE QUESTIONS?</span>
        <h2 class="section-heading">Frequently Asked Questions</h2>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-9">
          <div class="accordion" id="faqAccordion">
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                  Which courses are available at Medivance?
                </button>
              </h2>
              <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Medivance's planned academic programs include NEET, JEE,
                  Foundation and JEE Advanced preparation. Contact the
                  institute for current batches.
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#faq2">
                  How can I enquire about admission?
                </button>
              </h2>
              <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Submit the admission enquiry form or contact the institute
                  directly for course and batch details.
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#faq3">
                  Can I get information about batch timings?
                </button>
              </h2>
              <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Please contact the admission team for the latest batch
                  schedule and availability.
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#faq4">
                  Where can I get course details?
                </button>
              </h2>
              <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Visit the Courses section or submit an enquiry to receive
                  detailed course information.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ADMISSION ENQUIRY -->
  <section class="enquiry-section" id="contact">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="hero-tag"> ADMISSIONS & COURSE INFORMATION </span>

          <h2>Take The First Step Towards Your Dream Career.</h2>

          <p>
            Planning for NEET or JEE? Share your details and our admission
            team can guide you about available courses and batch information.
          </p>

          <p><i class="bi bi-telephone-fill me-2"></i> @include('partials.phone-numbers')</p>
          <p><i class="bi bi-envelope-fill me-2"></i>info@medivanceedu.in</p>
          <p>
            <i class="bi bi-geo-alt-fill me-2"></i> Your Institute Address
          </p>

          <div class="contact-payment">
            <h5><i class="bi bi-qr-code-scan me-2"></i>Scan to Pay</h5>
            <img src="{{ asset('img/medivance-qr.jpeg') }}" alt="Medivance payment QR code">
            <p>After payment, enter your <strong>Transaction ID</strong> in the form.</p>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="enquiry-box">
            <h4>Admission Enquiry</h4>

            <form id="homeBottomEnquiryForm" method="POST" action="{{ route('enquiries.home-bottom') }}"
              data-terms-consent>
              @csrf
              @include('partials.enquiry-feedback', ['formKey' => 'home'])
              @include('partials.enquiry-honeypot', ['formKey' => 'home'])
              <div class="row g-3">
                <div class="col-md-6">
                  <input type="text" name="home[name]" value="{{ old('home.name') }}"
                    class="form-control" placeholder="Student Name" required />
                </div>

                <div class="col-md-6">
                  <input type="tel" name="home[phone]" value="{{ old('home.phone') }}"
                    class="form-control" placeholder="Mobile Number" required />
                </div>

                <div class="col-12">
                  <input type="email" name="home[email]" value="{{ old('home.email') }}"
                    class="form-control" placeholder="Email Address" />
                </div>

                <div class="col-md-6">
                  <select name="home[course]" class="form-select" required>
                    <option value="">Select Course</option>
                    <option @selected(old('home.course') === 'NEET')>NEET</option>
                    <option @selected(old('home.course') === 'JEE')>JEE</option>
                    <option @selected(old('home.course') === 'Foundation')>Foundation</option>
                    <option @selected(old('home.course') === 'JEE Advanced')>JEE Advanced</option>
                  </select>
                </div>

                <div class="col-md-6">
                  <select name="home[current_class]" class="form-select">
                    <option value="">Select Class</option>
                    <option @selected(old('home.current_class') === 'Class 6')>Class 6</option>
                    <option @selected(old('home.current_class') === 'Class 7')>Class 7</option>
                    <option @selected(old('home.current_class') === 'Class 8')>Class 8</option>
                    <option @selected(old('home.current_class') === 'Class 9')>Class 9</option>
                    <option @selected(old('home.current_class') === 'Class 10')>Class 10</option>
                    <option @selected(old('home.current_class') === 'Class 11')>Class 11</option>
                    <option @selected(old('home.current_class') === 'Class 12')>Class 12</option>
                    <option @selected(old('home.current_class') === 'Dropper')>Dropper</option>
                  </select>
                </div>

                <div class="col-12 transaction-id-field">
                  <label class="form-label" for="home-transaction-id">
                    <i class="bi bi-receipt me-1"></i>Transaction ID (if paid)
                  </label>
                  <p>Paid already? Add your transaction/reference ID here.</p>
                  <input id="home-transaction-id" type="text" name="home[transaction_id]"
                    value="{{ old('home.transaction_id') }}" class="form-control"
                    placeholder="Enter your payment transaction ID" />
                </div>

                <div class="col-12">
                  <textarea name="home[message]" class="form-control" rows="3"
                    placeholder="Your Message">{{ old('home.message') }}</textarea>
                </div>

                @include('partials.terms-consent', ['formKey' => 'home-bottom'])

                <div class="col-12">
                  <button class="enquiry-submit" type="submit">
                    SUBMIT ENQUIRY <i class="bi bi-arrow-right ms-1"></i>
                  </button>
                </div>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('modals')
  @include('partials.admission-popup')
@endpush

