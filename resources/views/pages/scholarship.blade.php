@extends('layouts.app')
@section('title', 'Scholarship | Medivance Education | NEET JEE Coaching Institute | Best NEET Coaching Centre at Arambagh')
@section('content')
    <div class="mstar-page">
        <section class="contact-banner">
            <img src="{{ asset('img/schl.webp') }}" alt="M-STAR Scholarship Test" width="1600" height="666" fetchpriority="high" decoding="async">
        </section>
        <!-- QUICK DETAILS -->
        <div class="quick-details">
            <div class="container">
                <div class="row g-3">

                    <div class="col-6 col-lg-3">
                        <div class="quick-card">
                            <i class="bi bi-calendar3"></i>
                            <h5>15 Dec 2026</h5>
                            <p>Exam Starts</p>
                        </div>
                    </div>

                    <div class="col-6 col-lg-3">
                        <div class="quick-card">
                            <i class="bi bi-laptop"></i>
                            <h5>Online & Offline</h5>
                            <p>Examination Mode</p>
                        </div>
                    </div>

                    <div class="col-6 col-lg-3">
                        <div class="quick-card">
                            <i class="bi bi-currency-rupee"></i>
                            <h5><i class="bi bi-currency-rupee"></i>50 Only</h5>
                            <p>Registration Fee</p>
                        </div>
                    </div>

                    <div class="col-6 col-lg-3">
                        <div class="quick-card">
                            <i class="bi bi-award"></i>
                            <h5>Up to 100%</h5>
                            <p>Scholarship Opportunity</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- EXAM DETAILS -->
        <section class="mstar-section details-section">
            <div class="container">

                <div class="text-center mb-5">
                    <span class="section-tag">EXAMINATION INFORMATION</span>
                    <h2 class="section-title">Scholarship Test Details</h2>
                    <p class="section-desc">
                        Everything you need to know before registering
                        for M-STAR Scholarship Test 2026.
                    </p>
                </div>

                <div class="row g-4 align-items-stretch">

                    <div class="col-lg-7">
                        <div class="details-card">
                            <div class="details-heading">
                                <i class="bi bi-calendar-check"></i>
                                Examination Details
                            </div>

                            <div class="detail-row">
                                <span>Examination Dates</span>
                                <strong>15 December 2026 – 15 January 2027</strong>
                            </div>

                            <div class="detail-row">
                                <span>Timing</span>
                                <strong>11:00 AM – 8:00 PM</strong>
                            </div>

                            <div class="detail-row">
                                <span>Examination Mode</span>
                                <strong>Online & Offline</strong>
                            </div>

                            <div class="detail-row">
                                <span>Eligibility</span>
                                <strong>Class VII to XII, Passed-out, Dropper & Repeater Students</strong>
                            </div>

                            <div class="detail-row">
                                <span>Registration Fee</span>
                                <strong class="fee"><i class="bi bi-currency-rupee"></i>50</strong>
                            </div>

                            <div class="detail-row">
                                <span>Medium</span>
                                <strong>English & Bengali</strong>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="scholarship-box">
                            <div class="trophy">
                                <i class="bi bi-trophy"></i>
                            </div>

                            <div class="percentage">100%</div>

                            <h3>Scholarship Opportunity</h3>

                            <p>
                                Earn up to 100% scholarship on eligible
                                Medivance NEET coaching courses based on
                                performance and applicable scholarship criteria.
                            </p>

                            <div class="note">
                                Scholarships are subject to eligibility,
                                merit ranking and officially published
                                terms and conditions.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- REWARDS -->
        <section class="mstar-section rewards-section">
            <div class="container">

                <div class="text-center mb-5">
                    <span class="section-tag">EXCITING REWARDS</span>
                    <h2 class="section-title">Your Talent Deserves Recognition</h2>
                    <p class="section-desc">
                        Participate and explore scholarship and merit-based
                        reward opportunities.
                    </p>
                </div>

                <div class="row g-4">

                    <div class="col-md-6 col-lg-3">
                        <div class="reward-card">
                            <div class="reward-icon">
                                <img src="{{ asset('img/schol.gif') }}" alt="Scholarship reward" loading="lazy" decoding="async">
                            </div>
                            <h5>100% Scholarship</h5>
                            <p>
                                Scholarship on eligible NEET coaching courses.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="reward-card">
                            <div class="reward-icon">
                                <img src="{{ asset('img/medel.gif') }}" alt="Merit medal" loading="lazy" decoding="async">
                            </div>
                            <h5>Merit Recognition</h5>
                            <p>
                                Recognition for outstanding performers.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="reward-card">
                            <div class="reward-icon">
                                <img src="{{ asset('img/prize.gif') }}" alt="Exciting prizes" loading="lazy" decoding="async">
                            </div>
                            <h5>Exciting Prizes</h5>
                            <p>
                                Including laptops for selected top-ranking students.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="reward-card">
                            <div class="reward-icon">
                                <img src="{{ asset('img/cap.gif') }}" alt="Expert guidance" loading="lazy" decoding="async">
                            </div>
                            <h5>Expert Guidance</h5>
                            <p>
                                Guidance from experienced doctors, NEET achievers
                                and qualified faculty.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- EXAM PATTERN -->
        <section class="mstar-section pattern-section">
            <div class="container">

                <div class="text-center mb-5">
                    <span class="section-tag">TEST STRUCTURE</span>
                    <h2 class="section-title">Examination Pattern</h2>
                </div>

                <div class="pattern-table table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Questions / Marks / Duration</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>Class VII</td>
                                <td>10 Questions | 40 Marks | 15 Minutes</td>
                            </tr>

                            <tr>
                                <td>Classes VIII–XII & Droppers</td>
                                <td>20–50 Questions (depending on category)</td>
                            </tr>

                            <tr>
                                <td>Marking Scheme</td>
                                <td>+4 for correct answers | −1 for incorrect answers</td>
                            </tr>

                            <tr>
                                <td>Results</td>
                                <td>Expected within 1–6 days after examination</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <p class="pattern-note">
                    * Marking scheme is subject to the selected test pattern.
                </p>

            </div>
        </section>

        <!-- WHY PARTICIPATE -->
        <section class="mstar-section">
            <div class="container">

                <div class="row g-4 align-items-stretch">

                    <div class="col-lg-6">
                        <div class="why-participate">
                            <h3>
                                <i class="bi bi-bullseye me-2"></i>
                                WHY PARTICIPATE?
                            </h3>

                            <ul class="why-list">
                                <li>
                                    <i class="bi bi-check-circle"></i>
                                    Discover your academic potential.
                                </li>

                                <li>
                                    <i class="bi bi-check-circle"></i>
                                    Evaluate your competitive examination readiness.
                                </li>

                                <li>
                                    <i class="bi bi-check-circle"></i>
                                    Earn scholarships based on merit.
                                </li>

                                <li>
                                    <i class="bi bi-check-circle"></i>
                                    Take your first step towards NEET success.
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="details-card h-100">
                            <div class="details-heading">
                                <i class="bi bi-mortarboard"></i>
                                Who Can Participate?
                            </div>

                            <div class="p-4">
                                <h5 class="fw-bold" style="color:#092b63;">
                                    Open to Eligible Students
                                </h5>

                                <p class="section-desc mt-3">
                                    Students from Class VII to XII, Class XII
                                    passed-out students, droppers and repeaters
                                    can participate according to the applicable
                                    test category.
                                </p>

                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    <span class="badge text-bg-primary p-2">Class VII</span>
                                    <span class="badge text-bg-primary p-2">Class VIII</span>
                                    <span class="badge text-bg-primary p-2">Class IX</span>
                                    <span class="badge text-bg-primary p-2">Class X</span>
                                    <span class="badge text-bg-primary p-2">Class XI</span>
                                    <span class="badge text-bg-primary p-2">Class XII</span>
                                    <span class="badge text-bg-warning p-2">Droppers</span>
                                    <span class="badge text-bg-warning p-2">Repeaters</span>
                                </div>

                                <hr>

                                <p class="mb-0 fw-bold" style="color:#092b63;">
                                    Examination Medium: English & Bengali
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- REGISTRATION CTA -->
        <section class="mstar-section registration-section" id="registration">
            <div class="container text-center">

                <span class="hero-label">LIMITED-TIME SCHOLARSHIP OPPORTUNITY</span>

                <h2>Register for M-STAR Scholarship Test 2026</h2>

                <p class="mx-auto mt-3" style="max-width:700px;">
                    Take your first step towards academic excellence.
                    Contact Medivance Education for registration details
                    and examination guidance.
                </p>

                <div class="registration-fee">
                    <small>REGISTRATION FEE</small>
                    <strong><i class="bi bi-currency-rupee"></i>50</strong>
                </div>

                <div>
                    <a href="https://wa.me/918697573049?text=Hello%20Medivance%2C%20I%20want%20to%20register%20for%20M-STAR%20Scholarship%20Test%202026."
                        target="_blank" rel="noopener noreferrer" class="registration-button">
                        <i class="bi bi-whatsapp me-2"></i>
                        REGISTER / ENQUIRE NOW
                    </a>
                </div>

                <div class="mt-4">
                    <p class="mb-1">For Admission & Enquiry</p>
                    @include('partials.phone-numbers', [
                        'phoneLinkClass' => 'contact-number text-decoration-none',
                    ])
                </div>

                <div class="mt-4">
                    <i class="bi bi-geo-alt me-2" style="color:#ffc928;"></i>
                    Link Road, Arambagh, Hooghly, West Bengal
                </div>

            </div>
        </section>


        <div class="mstar-bottom">
            MEDIVANCE EDUCATION – WHERE DREAMS MEET OPPORTUNITY.
        </div>

    </div>
@endsection
