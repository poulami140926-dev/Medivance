@extends('layouts.app')

@section('title', 'Faculty | Medivance Education | NEET JEE Coaching Institute | Best NEET Coaching Centre at Arambagh')

@section('content')
<section class="faculty-page-banner">
        <img src="{{ asset('img/banner.webp') }}" alt="Medivance Education Faculty" width="1600" height="533" fetchpriority="high" decoding="async">
    </section>

    <!-- OUR FACULTY SECTION -->

    <section class="faculty-section">
        <div class="container">

            <div class="text-center mb-5">
                <span class="section-tag">MEET OUR FACULTY</span>
                <h2 class="section-title">Learn From Dedicated Mentors</h2>
                <p class="section-desc mx-auto">
                    Meet our academic team, committed to helping students
                    strengthen their concepts and prepare for competitive examinations.
                </p>
            </div>

            <div class="row g-4 justify-content-center">

                <!-- CHEMISTRY FACULTY -->
                <div class="col-md-6 col-lg-4">
                    <div class="faculty-card">

                        <div class="faculty-image">
                            <div class="faculty-placeholder">
                                <i class="bi bi-person-badge"></i>
                            </div>
                            <span class="faculty-subject chemistry">
                                CHEMISTRY
                            </span>
                        </div>

                        <div class="faculty-content">
                            <span class="faculty-designation">
                                CHEMISTRY FACULTY
                            </span>

                            <h4>Rohit Kumar Yadav</h4>

                            <div class="faculty-qualification">
                                <i class="bi bi-mortarboard"></i>
                                MBBS – 1st Year
                            </div>

                            <div class="faculty-college">
                                <i class="bi bi-bank"></i>
                                PCSGMCH
                            </div>

                            <p>
                                Supporting students in developing a strong
                                foundation in Chemistry through concept-focused
                                academic learning.
                            </p>
                        </div>

                    </div>
                </div>

                <!-- PHYSICS FACULTY -->
                <div class="col-md-6 col-lg-4">
                    <div class="faculty-card">

                        <div class="faculty-image">
                            <div class="faculty-placeholder">
                                <i class="bi bi-person-badge"></i>
                            </div>
                            <span class="faculty-subject physics">
                                PHYSICS
                            </span>
                        </div>

                        <div class="faculty-content">
                            <span class="faculty-designation">
                                PHYSICS FACULTY
                            </span>

                            <h4>Paromita Karan</h4>

                            <div class="faculty-qualification">
                                <i class="bi bi-mortarboard"></i>
                                MBBS – 1st Year
                            </div>

                            <p>
                                Helping students build conceptual understanding
                                and improve their approach to Physics problem-solving.
                            </p>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </section>
@endsection

