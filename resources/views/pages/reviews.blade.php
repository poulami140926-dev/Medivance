@extends('layouts.app')

@section('title', 'Student Reviews | Medivance Education | NEET JEE Coaching Institute | Best NEET Coaching Centre at Arambagh')

@section('content')
<!-- REVIEWS PAGE -->

    <section class="contact-banner">
        <img src="{{ asset('img/review.webp') }}" alt="Medivance Education Student Reviews" width="1600" height="533" fetchpriority="high" decoding="async">
    </section>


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
                                "The structured approach to learning helped me
                                understand concepts and stay consistent with my preparation."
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
                                "Regular practice and academic guidance helped
                                me improve my confidence in problem solving."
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
                                "The learning environment encouraged me to
                                become more organised and focused on my studies."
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
                                "The learning environment encouraged me to
                                become more organised and focused on my studies."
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
                                "The learning environment encouraged me to
                                become more organised and focused on my studies."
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
                                "The learning environment encouraged me to
                                become more organised and focused on my studies."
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


    <section class="section-space video-testimonial-section">
        <div class="container">

            <div class="text-center mb-5">
                <span class="section-kicker">VIDEO TESTIMONIALS</span>
                <h2 class="section-heading">Stories That Inspire</h2>
                <p class="section-desc">
                    Watch the experiences and success journeys of our students.
                </p>
            </div>

            <div class="testimonial-slider-wrapper">

                <div class="testimonial-slider" id="videoTestimonialSlider">

                    <!-- VIDEO 1 -->
                    <div class="testimonial-slide">
                        <div class="video-testimonial-card">

                            <div class="video-box">
                                <video controls preload="metadata" poster="">
                                    <source src="" type="video/mp4">
                                    Your browser does not support video.
                                </video>
                            </div>

                            <div class="video-user">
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

                    <!-- VIDEO 2 -->
                    <div class="testimonial-slide">
                        <div class="video-testimonial-card">

                            <div class="video-box">
                                <video controls preload="metadata" poster="">
                                    <source src="" type="video/mp4">
                                    Your browser does not support video.
                                </video>
                            </div>

                            <div class="video-user">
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

                    <!-- VIDEO 3 -->
                    <div class="testimonial-slide">
                        <div class="video-testimonial-card">

                            <div class="video-box">
                                <video controls preload="metadata" poster="">
                                    <source src="" type="video/mp4">
                                    Your browser does not support video.
                                </video>
                            </div>

                            <div class="video-user">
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
                        <div class="video-testimonial-card">

                            <div class="video-box">
                                <video controls preload="metadata" poster="">
                                    <source src="" type="video/mp4">
                                    Your browser does not support video.
                                </video>
                            </div>

                            <div class="video-user">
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
                        <div class="video-testimonial-card">

                            <div class="video-box">
                                <video controls preload="metadata" poster="">
                                    <source src="" type="video/mp4">
                                    Your browser does not support video.
                                </video>
                            </div>

                            <div class="video-user">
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

                <!-- VIDEO SLIDER CONTROLS -->
                <div class="testimonial-controls">

                    <button type="button" class="testimonial-arrow" onclick="moveVideoTestimonial(-1)">
                        <i class="bi bi-arrow-left"></i>
                    </button>

                    <div class="testimonial-dots" id="videoTestimonialDots"></div>

                    <button type="button" class="testimonial-arrow" onclick="moveVideoTestimonial(1)">
                        <i class="bi bi-arrow-right"></i>
                    </button>

                </div>

            </div>
        </div>
    </section>
@endsection

