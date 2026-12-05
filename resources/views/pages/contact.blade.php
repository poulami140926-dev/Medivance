@extends('layouts.app')

@section('title', 'Contact Us | Medivance Education')

@section('content')
<div class="contact-page">

        <!-- HERO -->
        <section class="contact-banner">
            <img src="{{ asset('img/contact.png') }}" alt="Contact Medivance Education">
        </section>

        <!-- CONTACT INFORMATION -->
        <section class="contact-section">
            <div class="container">

                <div class="text-center mb-5">
                    <span class="section-tag">CONTACT MEDIVANCE</span>
                    <h2 class="section-title">We're Here to Help You</h2>
                    <p class="section-desc">
                        Connect with our team for admissions, courses,
                        scholarship details and academic guidance.
                    </p>
                </div>

                <div class="row g-4">

                    <!-- LEFT CONTACT DETAILS -->
                    <div class="col-lg-5">
                        <div class="contact-info-card">

                            <h3>Contact Information</h3>
                            <p class="info-intro">
                                Get in touch with Medivance Education.
                                We would be happy to assist you.
                            </p>

                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="bi bi-geo-alt"></i>
                                </div>
                                <div>
                                    <h5>Our Address</h5>
                                    <p>
                                        Link Road, Arambagh,<br>
                                        Hooghly, West Bengal
                                    </p>
                                </div>
                            </div>

                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="bi bi-telephone"></i>
                                </div>
                                <div>
                                    <h5>Call For Admission</h5>
                                    <p>
                                        @include('partials.phone-numbers')
                                    </p>
                                </div>
                            </div>

                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="bi bi-whatsapp"></i>
                                </div>
                                <div>
                                    <h5>WhatsApp Enquiry</h5>
                                    <p>
                                        <a href="https://wa.me/918697573049" target="_blank" rel="noopener noreferrer">
                                            8697573049
                                        </a>
                                    </p>
                                </div>
                            </div>

                            <div class="contact-info-item">
                                <div class="contact-icon">
                                    <i class="bi bi-mortarboard"></i>
                                </div>
                                <div>
                                    <h5>Academic Enquiry</h5>
                                    <p>
                                        NEET | JEE | Foundation | Board |
                                        M-STAR Scholarship
                                    </p>
                                </div>
                            </div>

                            <div class="contact-payment">
                                <h5><i class="bi bi-qr-code-scan me-2"></i>Scan to Pay</h5>
                                <img src="{{ asset('img/medivance-qr.jpeg') }}" alt="Medivance payment QR code">
                                <p>After payment, enter your <strong>Transaction ID</strong> in the form.</p>
                            </div>

                            <div class="contact-social">
                                <h5>Connect With Us</h5>

                                <div class="social-icons">
                                    <a href="#" aria-label="Facebook">
                                        <i class="bi bi-facebook"></i>
                                    </a>
                                    <a href="#" aria-label="Instagram">
                                        <i class="bi bi-instagram"></i>
                                    </a>
                                    <a href="https://wa.me/918697573049" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
                                        <i class="bi bi-whatsapp"></i>
                                    </a>
                                    <a href="#" aria-label="YouTube">
                                        <i class="bi bi-youtube"></i>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- RIGHT ENQUIRY FORM -->
                    <div class="col-lg-7">
                        <div class="contact-form-card">

                            <span class="section-tag">ADMISSION ENQUIRY</span>
                            <h3>Send Us Your Enquiry</h3>
                            <p class="form-intro">
                                Please provide your details. Our team can
                                assist you with the right programme.
                            </p>

                            <form id="contact-enquiry-form" method="POST" action="{{ route('enquiries.contact') }}"
                                data-terms-consent>
                                @csrf
                                @include('partials.enquiry-feedback', ['formKey' => 'contact'])
                                @include('partials.enquiry-honeypot', ['formKey' => 'contact'])

                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="form-label">Student Name *</label>
                                        <input type="text" class="form-control" name="contact[name]"
                                            value="{{ old('contact.name') }}" placeholder="Enter student name" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Parent / Guardian Name</label>
                                        <input type="text" class="form-control" name="contact[parent_name]"
                                            value="{{ old('contact.parent_name') }}" placeholder="Enter parent name">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Mobile Number *</label>
                                        <input type="tel" class="form-control" name="contact[phone]"
                                            value="{{ old('contact.phone') }}"
                                            placeholder="10 digit mobile number" pattern="[0-9]{10}" maxlength="10"
                                            inputmode="numeric" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Email Address</label>
                                        <input type="email" class="form-control" name="contact[email]"
                                            value="{{ old('contact.email') }}" placeholder="Enter email address">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Current Class *</label>
                                        <select class="form-select" name="contact[current_class]" required>
                                            <option value="">Select Class</option>
                                            <option @selected(old('contact.current_class') === 'Class VII')>Class VII</option>
                                            <option @selected(old('contact.current_class') === 'Class VIII')>Class VIII</option>
                                            <option @selected(old('contact.current_class') === 'Class IX')>Class IX</option>
                                            <option @selected(old('contact.current_class') === 'Class X')>Class X</option>
                                            <option @selected(old('contact.current_class') === 'Class XI')>Class XI</option>
                                            <option @selected(old('contact.current_class') === 'Class XII')>Class XII</option>
                                            <option @selected(old('contact.current_class') === 'Class XII Passed')>Class XII Passed</option>
                                            <option @selected(old('contact.current_class') === 'Graduate')>Graduate</option>
                                            <option @selected(old('contact.current_class') === 'Other')>Other</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Interested Course *</label>
                                        <select class="form-select" name="contact[course]" required>
                                            <option value="">Select Course</option>
                                            <option @selected(old('contact.course') === 'NEET-UG')>NEET-UG</option>
                                            <option @selected(old('contact.course') === 'JEE Main & Advanced')>JEE Main & Advanced</option>
                                            <option @selected(old('contact.course') === 'Foundation Programme')>Foundation Programme</option>
                                            <option @selected(old('contact.course') === 'CBSE & Board Excellence')>CBSE & Board Excellence</option>
                                            <option @selected(old('contact.course') === 'Olympiad Excellence')>Olympiad Excellence</option>
                                            <option @selected(old('contact.course') === 'GATE Engineering Prep')>GATE Engineering Prep</option>
                                            <option @selected(old('contact.course') === 'UPSC Civil Services')>UPSC Civil Services</option>
                                            <option @selected(old('contact.course') === 'M-STAR Scholarship Test 2026')>M-STAR Scholarship Test 2026</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Learning Mode</label>
                                        <select class="form-select" name="contact[learning_mode]">
                                            <option value="">Select Mode</option>
                                            <option @selected(old('contact.learning_mode') === 'Offline')>Offline</option>
                                            <option @selected(old('contact.learning_mode') === 'Online')>Online</option>
                                            <option @selected(old('contact.learning_mode') === 'Hybrid')>Hybrid</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Enquiry Type</label>
                                        <select class="form-select" name="contact[enquiry_type]">
                                            <option value="">Select Enquiry</option>
                                            <option @selected(old('contact.enquiry_type') === 'New Admission')>New Admission</option>
                                            <option @selected(old('contact.enquiry_type') === 'Course Fees')>Course Fees</option>
                                            <option @selected(old('contact.enquiry_type') === 'M-STAR Scholarship')>M-STAR Scholarship</option>
                                            <option @selected(old('contact.enquiry_type') === 'Test Series')>Test Series</option>
                                            <option @selected(old('contact.enquiry_type') === 'Other')>Other</option>
                                        </select>
                                    </div>

                                    <div class="col-12 transaction-id-field">
                                        <label class="form-label" for="contact-transaction-id">
                                            <i class="bi bi-receipt me-1"></i>Transaction ID (if paid)
                                        </label>
                                        <p>Paid already? Add your transaction/reference ID here.</p>
                                        <input id="contact-transaction-id" type="text" class="form-control"
                                            name="contact[transaction_id]" value="{{ old('contact.transaction_id') }}"
                                            placeholder="Enter your payment transaction ID">
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Your Message</label>
                                        <textarea class="form-control" name="contact[message]" rows="4"
                                            placeholder="Write your message here...">{{ old('contact.message') }}</textarea>
                                    </div>

                                    @include('partials.terms-consent', ['formKey' => 'contact'])

                                    <div class="col-12">
                                        <button type="submit" class="contact-submit-btn">
                                            Submit Enquiry
                                            <i class="bi bi-arrow-right ms-2"></i>
                                        </button>
                                    </div>

                                </div>
                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- GOOGLE MAP -->
        <section class="contact-map-section">
            <div class="container">

                <div class="text-center mb-4">
                    <span class="section-tag">OUR LOCATION</span>
                    <h2 class="section-title">Visit Medivance Education</h2>
                    <p class="section-desc">
                        Find us at Link Road, Arambagh, Hooghly, West Bengal.
                    </p>
                </div>

                <div class="map-card">
                    <iframe
                        src="https://maps.google.com/maps?q=Link%20Road%2C%20Arambagh%2C%20Hooghly%2C%20West%20Bengal&t=&z=14&ie=UTF8&iwloc=&output=embed"
                        width="100%" height="420" style="border:0;" loading="lazy" allowfullscreen>
                    </iframe>
                </div>

            </div>
        </section>

        <!-- BOTTOM CTA -->
        <section class="contact-cta">
            <div class="container text-center">
                <span class="contact-tag">YOUR FUTURE STARTS HERE</span>

                <h2>Dream Big. Learn Better. Achieve More.</h2>

                <p>
                    Take the first step towards NEET, JEE and academic excellence
                    with Medivance Education.
                </p>

                <div class="contact-call-btn">
                    <i class="bi bi-telephone me-2"></i>
                    <span>Call: </span>@include('partials.phone-numbers')
                </div>
            </div>
        </section>

    </div>
@endsection

