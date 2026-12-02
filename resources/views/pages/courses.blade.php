@extends('layouts.app')

@section('title', 'Courses | Medivance Education')

@section('content')
<!-- ONLINE PROGRAMMES -->
    <section class="programme-section online-programmes">
      <div class="container">
        <!-- PROGRAMME HERO -->
        <div class="programme-hero online-hero">
          <div class="programme-hero-content">
            <span class="programme-tag">
              <i class="fa-solid fa-graduation-cap"></i>
              OUR PROGRAMMES
            </span>

            <h2>Find the Right Course<br />for Your Success</h2>

            <p>
              Medivance offers flexible online learning programmes for school
              students, competitive examination aspirants and professional
              learners.
            </p>

            <div class="programme-feature">
              <span>
                <i class="fa-solid fa-laptop"></i>
                Learn From Anywhere
              </span>

              <span>
                <i class="fa-solid fa-video"></i>
                Online Batches
              </span>
            </div>
          </div>
        </div>

        <!-- ONLINE COURSE CARDS -->
      
        <div class="course-grid offline-grid">
          <!-- NEET ACHIEVER -->
          <div class="course-fee-card offline-card">
            <div class="course-card-top">
              <div class="course-card-icon">
                <i class="fa-solid fa-microscope"></i>
              </div>
              <div>
                <span class="course-level">CLASS XI</span>
                <h4>NEET Achiever</h4>
              </div>
            </div>
            <p>
              Two-year classroom programme for medical entrance preparation.
            </p>
            <div class="course-price">â‚¹30,000 <small>/ Year</small></div>
            <div class="course-duration">
              <i class="fa-regular fa-clock"></i> 2 Years
            </div>
            <a href="{{ route('contact') }}" class="course-enquire-btn">
              Enquire Now <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>

          <!-- NEET TARGET -->
          <div class="course-fee-card offline-card featured-course">
            <div class="course-card-top">
              <div class="course-card-icon yellow-icon">
                <i class="fa-solid fa-dna"></i>
              </div>
              <div>
                <span class="course-level">CLASS XII</span>
                <h4>NEET Target</h4>
              </div>
            </div>
            <p>Focused one-year classroom preparation for NEET examination.</p>
            <div class="course-price">â‚¹35,000 <small>/ Annual</small></div>
            <div class="course-duration">
              <i class="fa-regular fa-clock"></i> 1 Year
            </div>
            <a href="{{ route('contact') }}" class="course-enquire-btn">
              Enquire Now <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>

          <!-- NEET REPEATER -->
          <div class="course-fee-card offline-card">
            <div class="course-card-top">
              <div class="course-card-icon">
                <i class="fa-solid fa-bullseye"></i>
              </div>
              <div>
                <span class="course-level">CLASS XII PASSED</span>
                <h4>NEET Repeater</h4>
              </div>
            </div>
            <p>Dedicated classroom preparation for NEET repeaters.</p>
            <div class="course-price">â‚¹40,000 <small>/ Annual</small></div>
            <div class="course-duration">
              <i class="fa-regular fa-clock"></i> 1 Year
            </div>
            <a href="{{ route('contact') }}" class="course-enquire-btn">
              Enquire Now <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>

          <!-- JEE ACHIEVER -->
          <div class="course-fee-card offline-card">
            <div class="course-card-top">
              <div class="course-card-icon">
                <i class="fa-solid fa-atom"></i>
              </div>
              <div>
                <span class="course-level">CLASS XI</span>
                <h4>JEE Achiever</h4>
              </div>
            </div>
            <p>
              Two-year classroom programme for engineering entrance preparation.
            </p>
            <div class="course-price">â‚¹30,000 <small>/ Year</small></div>
            <div class="course-duration">
              <i class="fa-regular fa-clock"></i> 2 Years
            </div>
            <a href="{{ route('contact') }}" class="course-enquire-btn">
              Enquire Now <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>

          <!-- JEE TARGET -->
          <div class="course-fee-card offline-card">
            <div class="course-card-top">
              <div class="course-card-icon yellow-icon">
                <i class="fa-solid fa-calculator"></i>
              </div>
              <div>
                <span class="course-level">CLASS XII</span>
                <h4>JEE Target</h4>
              </div>
            </div>
            <p>Focused one-year classroom preparation for JEE examination.</p>
            <div class="course-price">â‚¹35,000 <small>/ Annual</small></div>
            <div class="course-duration">
              <i class="fa-regular fa-clock"></i> 1 Year
            </div>
            <a href="{{ route('contact') }}" class="course-enquire-btn">
              Enquire Now <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>

          <!-- JEE REPEATER -->
          <div class="course-fee-card offline-card">
            <div class="course-card-top">
              <div class="course-card-icon">
                <i class="fa-solid fa-bullseye"></i>
              </div>
              <div>
                <span class="course-level">CLASS XII PASSED</span>
                <h4>JEE Repeater</h4>
              </div>
            </div>
            <p>Focused classroom programme for JEE entrance repeaters.</p>
            <div class="course-price">â‚¹40,000 <small>/ Annual</small></div>
            <div class="course-duration">
              <i class="fa-regular fa-clock"></i> 1 Year
            </div>
            <a href="{{ route('contact') }}" class="course-enquire-btn">
              Enquire Now <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>

          <!-- FOUNDATION -->
          <div class="course-fee-card offline-card">
            <div class="course-card-top">
              <div class="course-card-icon">
                <i class="fa-solid fa-book-open"></i>
              </div>
              <div>
                <span class="course-level">CLASSES VIIâ€“X</span>
                <h4>Foundation</h4>
              </div>
            </div>
            <p>
              Build strong academic fundamentals through classroom learning.
            </p>
            <div class="course-price">â‚¹12,000 <small>/ Annual</small></div>
            <div class="course-duration">
              <i class="fa-regular fa-clock"></i> 1 Year
            </div>
            <a href="{{ route('contact') }}" class="course-enquire-btn">
              Enquire Now <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>

          <!-- BOARD EXCELLENCE -->
          <div class="course-fee-card offline-card">
            <div class="course-card-top">
              <div class="course-card-icon">
                <i class="fa-solid fa-graduation-cap"></i>
              </div>
              <div>
                <span class="course-level">CLASSES IXâ€“XII</span>
                <h4>Board Excellence</h4>
              </div>
            </div>
            <p>
              Academic preparation and subject-focused board examination
              support.
            </p>
            <div class="course-price">â‚¹8,000 <small>/ Annual</small></div>
            <div class="course-duration">
              <i class="fa-regular fa-clock"></i> 1 Year
            </div>
            <a href="{{ route('contact') }}" class="course-enquire-btn">
              Enquire Now <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>

          <!-- OLYMPIAD -->
          <div class="course-fee-card offline-card">
            <div class="course-card-top">
              <div class="course-card-icon">
                <i class="fa-solid fa-trophy"></i>
              </div>
              <div>
                <span class="course-level">CLASSES VIIâ€“X</span>
                <h4>Olympiad Excellence</h4>
              </div>
            </div>
            <p>Focused academic preparation for Olympiad examinations.</p>
            <div class="course-price">â‚¹10,000 <small>/ Annual</small></div>
            <div class="course-duration">
              <i class="fa-regular fa-clock"></i> 1 Year
            </div>
            <a href="{{ route('contact') }}" class="course-enquire-btn">
              Enquire Now <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>
        <!-- ONLINE BENEFITS -->
        <div class="online-benefits">
          <div class="benefits-title">
            <i class="fa-solid fa-star"></i>

            <div>
              <strong>What's Included?</strong>
              <small>In Our Online Courses</small>
            </div>
          </div>

          <div class="benefits-items">
            <div class="benefit-item">
              <i class="fa-solid fa-play"></i>
              <span>Live Interactive Classes</span>
            </div>

            <div class="benefit-item">
              <i class="fa-solid fa-video"></i>
              <span>Recorded Lectures</span>
            </div>

            <div class="benefit-item">
              <i class="fa-solid fa-file-lines"></i>
              <span>Daily Practice Problems</span>
            </div>

            <div class="benefit-item">
              <i class="fa-solid fa-chart-column"></i>
              <span>Test Series</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- OFFLINE PROGRAMMES -->
    <section class="programme-section offline-programmes">
      <div class="container">
        <!-- OFFLINE HERO -->
        <div class="programme-hero offline-hero">
          <div class="programme-hero-content">
            <span class="programme-tag">
              <i class="fa-solid fa-school"></i>
              CLASSROOM EXPERIENCE
            </span>

            <h2>Offline Courses</h2>

            <p>
              Structured physical classroom programmes with direct academic
              interaction, expert guidance and focused preparation.
            </p>

            <div class="programme-feature">
              <span>
                <i class="fa-solid fa-users"></i>
                Classroom Learning
              </span>

              <span>
                <i class="fa-solid fa-chalkboard-user"></i>
                Expert Faculty
              </span>
            </div>
          </div>
        </div>

        <!-- COURSE FEE STRUCTURE 2027-28 -->
        <section class="course-fee-section">
          <div class="container">
            <div class="text-center mb-5">
              <span class="course-level">MEDIVANCE EDUCATION</span>
              <h2>Course Fee Structure 2027â€“28</h2>
              <p>
                Building Strong Foundations. Transforming Dreams into Success.
              </p>
            </div>

            <!-- OFFLINE PROGRAMMES -->
            <div class="course-mode-title">
              <i class="fa-solid fa-building-columns"></i>
              Offline Classroom Programmes
            </div>

            <div class="course-grid offline-grid">
              <!-- NEET ACHIEVER -->
              <div class="course-fee-card offline-card">
                <div class="course-card-top">
                  <div class="course-card-icon">
                    <i class="fa-solid fa-microscope"></i>
                  </div>
                  <div>
                    <span class="course-level">CLASS XI</span>
                    <h4>NEET Achiever</h4>
                  </div>
                </div>
                <p>
                  Two-year classroom programme for medical entrance preparation.
                </p>
                <div class="course-price">â‚¹60,000 <small>/ Year</small></div>
                <div class="course-duration">
                  <i class="fa-regular fa-clock"></i> 2 Years
                </div>
                <a href="{{ route('contact') }}" class="course-enquire-btn">
                  Enquire Now <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>

              <!-- NEET TARGET -->
              <div class="course-fee-card offline-card featured-course">
                <div class="course-card-top">
                  <div class="course-card-icon yellow-icon">
                    <i class="fa-solid fa-dna"></i>
                  </div>
                  <div>
                    <span class="course-level">CLASS XII</span>
                    <h4>NEET Target</h4>
                  </div>
                </div>
                <p>
                  Focused one-year classroom preparation for NEET examination.
                </p>
                <div class="course-price">â‚¹70,000 <small>/ Annual</small></div>
                <div class="course-duration">
                  <i class="fa-regular fa-clock"></i> 1 Year
                </div>
                <a href="{{ route('contact') }}" class="course-enquire-btn">
                  Enquire Now <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>

              <!-- NEET REPEATER -->
              <div class="course-fee-card offline-card">
                <div class="course-card-top">
                  <div class="course-card-icon">
                    <i class="fa-solid fa-bullseye"></i>
                  </div>
                  <div>
                    <span class="course-level">CLASS XII PASSED</span>
                    <h4>NEET Repeater</h4>
                  </div>
                </div>
                <p>Dedicated classroom preparation for NEET repeaters.</p>
                <div class="course-price">â‚¹75,000 <small>/ Annual</small></div>
                <div class="course-duration">
                  <i class="fa-regular fa-clock"></i> 1 Year
                </div>
                <a href="{{ route('contact') }}" class="course-enquire-btn">
                  Enquire Now <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>

              <!-- JEE ACHIEVER -->
              <div class="course-fee-card offline-card">
                <div class="course-card-top">
                  <div class="course-card-icon">
                    <i class="fa-solid fa-atom"></i>
                  </div>
                  <div>
                    <span class="course-level">CLASS XI</span>
                    <h4>JEE Achiever</h4>
                  </div>
                </div>
                <p>
                  Two-year classroom programme for engineering entrance
                  preparation.
                </p>
                <div class="course-price">â‚¹60,000 <small>/ Year</small></div>
                <div class="course-duration">
                  <i class="fa-regular fa-clock"></i> 2 Years
                </div>
                <a href="{{ route('contact') }}" class="course-enquire-btn">
                  Enquire Now <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>

              <!-- JEE TARGET -->
              <div class="course-fee-card offline-card">
                <div class="course-card-top">
                  <div class="course-card-icon yellow-icon">
                    <i class="fa-solid fa-calculator"></i>
                  </div>
                  <div>
                    <span class="course-level">CLASS XII</span>
                    <h4>JEE Target</h4>
                  </div>
                </div>
                <p>
                  Focused one-year classroom preparation for JEE examination.
                </p>
                <div class="course-price">â‚¹70,000 <small>/ Annual</small></div>
                <div class="course-duration">
                  <i class="fa-regular fa-clock"></i> 1 Year
                </div>
                <a href="{{ route('contact') }}" class="course-enquire-btn">
                  Enquire Now <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>

              <!-- JEE REPEATER -->
              <div class="course-fee-card offline-card">
                <div class="course-card-top">
                  <div class="course-card-icon">
                    <i class="fa-solid fa-bullseye"></i>
                  </div>
                  <div>
                    <span class="course-level">CLASS XII PASSED</span>
                    <h4>JEE Repeater</h4>
                  </div>
                </div>
                <p>Focused classroom programme for JEE entrance repeaters.</p>
                <div class="course-price">â‚¹75,000 <small>/ Annual</small></div>
                <div class="course-duration">
                  <i class="fa-regular fa-clock"></i> 1 Year
                </div>
                <a href="{{ route('contact') }}" class="course-enquire-btn">
                  Enquire Now <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>

              <!-- FOUNDATION -->
              <div class="course-fee-card offline-card">
                <div class="course-card-top">
                  <div class="course-card-icon">
                    <i class="fa-solid fa-book-open"></i>
                  </div>
                  <div>
                    <span class="course-level">CLASSES VIIâ€“X</span>
                    <h4>Foundation</h4>
                  </div>
                </div>
                <p>
                  Build strong academic fundamentals through classroom learning.
                </p>
                <div class="course-price">â‚¹25,000 <small>/ Annual</small></div>
                <div class="course-duration">
                  <i class="fa-regular fa-clock"></i> 1 Year
                </div>
                <a href="{{ route('contact') }}" class="course-enquire-btn">
                  Enquire Now <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>

              <!-- BOARD EXCELLENCE -->
              <div class="course-fee-card offline-card">
                <div class="course-card-top">
                  <div class="course-card-icon">
                    <i class="fa-solid fa-graduation-cap"></i>
                  </div>
                  <div>
                    <span class="course-level">CLASSES IXâ€“XII</span>
                    <h4>Board Excellence</h4>
                  </div>
                </div>
                <p>
                  Academic preparation and subject-focused board examination
                  support.
                </p>
                <div class="course-price">â‚¹18,000 <small>/ Annual</small></div>
                <div class="course-duration">
                  <i class="fa-regular fa-clock"></i> 1 Year
                </div>
                <a href="{{ route('contact') }}" class="course-enquire-btn">
                  Enquire Now <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>

              <!-- OLYMPIAD -->
              <div class="course-fee-card offline-card">
                <div class="course-card-top">
                  <div class="course-card-icon">
                    <i class="fa-solid fa-trophy"></i>
                  </div>
                  <div>
                    <span class="course-level">CLASSES VIIâ€“X</span>
                    <h4>Olympiad Excellence</h4>
                  </div>
                </div>
                <p>Focused academic preparation for Olympiad examinations.</p>
                <div class="course-price">â‚¹15,000 <small>/ Annual</small></div>
                <div class="course-duration">
                  <i class="fa-regular fa-clock"></i> 1 Year
                </div>
                <a href="{{ route('contact') }}" class="course-enquire-btn">
                  Enquire Now <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>
            </div>

            <!-- ONE TIME CHARGES -->
            <div class="registration-note fee-charge-box">
              <div class="registration-icon">
                <i class="fa-solid fa-file-invoice-dollar"></i>
              </div>

              <div class="registration-content">
                <h5>One-Time Registration & Admission Charges</h5>

                <div class="table-responsive">
                  <table class="table table-bordered fee-charge-table">
                    <thead>
                      <tr>
                        <th>Charge</th>
                        <th>Offline</th>
                        <th>Online</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>Registration Fee</td>
                        <td>â‚¹1,000</td>
                        <td>â‚¹500</td>
                      </tr>
                      <tr>
                        <td>Admission Fee</td>
                        <td>â‚¹4,000</td>
                        <td>â‚¹1,500</td>
                      </tr>
                      <tr class="fw-bold">
                        <td>Total One-Time Charges</td>
                        <td>â‚¹5,000</td>
                        <td>â‚¹2,000</td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <small class="text-muted">
                  Registration fee is payable at application/registration.
                  Admission fee is payable on confirmation of admission. Charges
                  are payable once per admission.
                </small>
              </div>
            </div>

            <!-- INSTALLMENT PLAN -->
            <div class="installment-box">
              <div class="installment-heading">
                <i class="fa-solid fa-calendar-check"></i>
                <div>
                  <h5>Flexible Four-Installment Payment Plan</h5>
                  <p>Example for a â‚¹70,000 annual tuition fee.</p>
                </div>
              </div>

              <div class="row g-3">
                <div class="col-6 col-md-3">
                  <div class="installment-item">
                    <span>1st Instalment</span>
                    <h4>â‚¹17,500</h4>
                    <small>At Admission</small>
                  </div>
                </div>

                <div class="col-6 col-md-3">
                  <div class="installment-item">
                    <span>2nd Instalment</span>
                    <h4>â‚¹17,500</h4>
                    <small>As per academic calendar</small>
                  </div>
                </div>

                <div class="col-6 col-md-3">
                  <div class="installment-item">
                    <span>3rd Instalment</span>
                    <h4>â‚¹17,500</h4>
                    <small>As per academic calendar</small>
                  </div>
                </div>

                <div class="col-6 col-md-3">
                  <div class="installment-item">
                    <span>4th Instalment</span>
                    <h4>â‚¹17,500</h4>
                    <small>As per academic calendar</small>
                  </div>
                </div>
              </div>

              <div class="installment-total">
                Total Annual Tuition: <strong>â‚¹70,000</strong>
              </div>

              <p class="installment-note">
                For courses with different annual tuition fees, instalments will
                be calculated proportionately. Exact payment dates will be
                mentioned on the student's fee receipt/admission form. For
                two-year programmes, instalments apply separately to each
                academic year.
              </p>
            </div>

            <div class="fee-covers-section container">
              <div class="fee-covers-heading">
                <div class="fee-covers-icon">
                  <i class="fa-solid fa-book-open"></i>
                </div>
                <div>
                  <span>PROGRAMME INFORMATION</span>
                  <h4>What the Fee Covers</h4>
                </div>
              </div>

              <div class="fee-covers-list">
                <div class="fee-cover-item">
                  <i class="fa-solid fa-circle-check"></i>
                  <p>
                    Scheduled teaching sessions and academic guidance for the
                    enrolled programme.
                  </p>
                </div>

                <div class="fee-cover-item">
                  <i class="fa-solid fa-circle-check"></i>
                  <p>
                    Regular classroom / online learning as applicable to the
                    selected mode.
                  </p>
                </div>

                <div class="fee-cover-item">
                  <i class="fa-solid fa-circle-check"></i>
                  <p>
                    Scheduled tests, mock examinations and performance feedback
                    as included in the course plan.
                  </p>
                </div>

                <div class="fee-cover-item">
                  <i class="fa-solid fa-circle-check"></i>
                  <p>
                    Doubt-clearing support and academic mentoring as per the
                    published timetable.
                  </p>
                </div>
              </div>
            </div>

            <!-- FEE NOTE -->
            <div class="fee-important-note">
              <i class="fa-solid fa-circle-info"></i>
              <div>
                <strong>Important Fee Information</strong>
                <p>
                  All listed amounts are tuition fees. One-time registration and
                  admission charges are additional. For two-year programmes, the
                  listed annual tuition fee is payable separately for each
                  academic year.
                </p>
              </div>
            </div>
          </div>
        </section>
      </div>
    </section>

    <!-- WHAT THE FEE COVERS -->
@endsection

