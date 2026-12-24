@extends('layouts.app')

@section('title', 'Terms & Conditions | Medivance Education | NEET JEE Coaching Institute | Best NEET Coaching Centre at Arambagh')
@section('meta_description', 'Medivance Education scholarship, admission, withdrawal, refund and course terms for the 2027–28 academic session.')

@push('styles')
<style>
  .terms-page { background: #f4f7fb; color: #23364a; }
  .terms-hero { background: linear-gradient(120deg, #0b2347, #164b69); color: #fff; padding: 3.5rem 0; }
  .terms-hero h1 { font-weight: 800; letter-spacing: -.03em; }
  .terms-session { color: #f4c84a; font-weight: 700; }
  .terms-card { background: #fff; border: 1px solid #e6ecf2; border-radius: 16px; box-shadow: 0 8px 26px rgba(11, 35, 71, .05); }
  .terms-card h2 { color: #123b58; font-size: 1.25rem; font-weight: 800; }
  .terms-table th { background: #eef2fa; color: #123b58; font-size: .82rem; }
  .terms-table td, .terms-table th { border-color: #e2e8f0; padding: .8rem; vertical-align: top; }
  .terms-table td:first-child { color: #123b58; font-weight: 700; min-width: 150px; }
  .terms-list { counter-reset: terms; list-style: none; padding: 0; margin: 0; }
  .terms-list li { counter-increment: terms; display: grid; grid-template-columns: 2rem 1fr; gap: .65rem; padding: .8rem 0; border-bottom: 1px solid #edf1f5; line-height: 1.65; }
  .terms-list li:last-child { border-bottom: 0; padding-bottom: 0; }
  .terms-list li::before { content: counter(terms) "."; color: #168b91; font-weight: 800; }
  .terms-contact { border-left: 4px solid #f4c84a; }
  @media print {
    .terms-hero { padding: 1.5rem 0; }
    .terms-card { box-shadow: none; break-inside: avoid; }
  }
</style>
@endpush

@section('content')
<div class="terms-page">
  <header class="terms-hero">
    <div class="container">
      <div class="text-uppercase small fw-bold mb-2">Medivance Education</div>
      <h1 class="display-5 mb-2">Terms &amp; Conditions</h1>
      <p class="terms-session mb-0">Academic Session 2027–28</p>
    </div>
  </header>

  <div class="container py-5">
    <section class="terms-card p-4 p-lg-5 mb-4" aria-labelledby="scholarships-heading">
      <h2 id="scholarships-heading" class="mb-3">Scholarships &amp; Student Support</h2>
      <h3 class="h6 fw-bold text-uppercase mb-2" style="color: #168b91;">M-STAR Scholarship</h3>
      <p class="mb-4">Scholarships of up to 100% of eligible tuition fees may be awarded to qualifying students through the M-STAR Scholarship Examination or other officially announced merit / need-based schemes.</p>
      <div class="table-responsive">
        <table class="table table-bordered terms-table mb-0">
          <thead><tr><th scope="col">Scholarship condition</th><th scope="col">Policy</th></tr></thead>
          <tbody>
            <tr><td>Eligibility</td><td>Students must meet the class, course and other eligibility criteria announced for the relevant scholarship examination / scheme.</td></tr>
            <tr><td>Assessment</td><td>Scholarship awards are based on the prescribed examination / assessment and the officially declared merit criteria.</td></tr>
            <tr><td>Award amount</td><td>The percentage or amount awarded will be communicated individually in writing. “Up to 100%” is the maximum possible award, not an automatic entitlement.</td></tr>
            <tr><td>Coverage</td><td>Unless the written award letter states otherwise, scholarship applies to tuition fees only and does not cover registration, admission, optional services or other non-tuition charges.</td></tr>
            <tr><td>Validity</td><td>Scholarship is valid only for the named student, course, academic session and duration specified in the award letter. It is not transferable or redeemable for cash.</td></tr>
            <tr><td>Continuation</td><td>Renewal / continuation, if applicable, is subject to the conditions stated in the award letter and satisfactory compliance with attendance, conduct and academic requirements.</td></tr>
            <tr><td>Misrepresentation</td><td>Any false information or document may result in cancellation of the award after giving the student / parent an opportunity to respond.</td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <section class="terms-card p-4 p-lg-5 mb-4" aria-labelledby="withdrawal-heading">
      <h2 id="withdrawal-heading" class="mb-3">Admission, Withdrawal &amp; Refund</h2>
      <ol class="terms-list">
        <li>Admission is confirmed only after submission of the required application details, verification of eligibility and payment of the applicable amount. A fee receipt will be issued for every payment.</li>
        <li>A student / parent wishing to withdraw must submit a written request to the centre’s office, stating the student’s name, course and reason for withdrawal. The date on which the written request is received will be recorded.</li>
        <li>Where the student has paid the full course fee and withdraws before completion of the prescribed course period, any refund due will be assessed on a proportionate basis for the unexpired period, subject to applicable law and the relevant State rules. Where applicable Government guidelines prescribe a specific refund timeline, that timeline will be followed.</li>
        <li>Any refund calculation, deductions permitted by applicable law, and the expected processing date will be communicated in writing. No term in this brochure overrides any mandatory consumer-protection or Government requirement.</li>
        <li>Instalment payments already due up to the effective withdrawal date remain subject to the signed admission terms and applicable law. The centre will not impose a blanket “no refund in all circumstances” condition.</li>
        <li>If the centre cancels a programme or is unable to provide the enrolled course, the parent / student will be informed and the applicable refund or adjustment will be processed in accordance with law and the written admission terms.</li>
      </ol>
    </section>

    <section class="terms-card p-4 p-lg-5 mb-4" aria-labelledby="course-terms-heading">
      <h2 id="course-terms-heading" class="mb-3">Terms &amp; Conditions</h2>
      <ol class="terms-list">
        <li><strong>Fee confirmation:</strong> This brochure presents the proposed published fee schedule for the 2027–28 session. The final amount payable, selected mode, course duration, instalment dates and any scholarship adjustment will be recorded in the official admission form / fee receipt.</li>
        <li><strong>Fee stability:</strong> The tuition fee accepted for a particular course and duration will not be increased during that course, except where a change is required by law or a written correction is mutually accepted before enrolment.</li>
        <li><strong>Taxes and statutory charges:</strong> Any tax legally applicable to a service will be shown separately on the invoice / receipt. Parents should obtain a written fee breakup before payment.</li>
        <li><strong>Attendance and discipline:</strong> Students are expected to attend scheduled classes, tests and academic activities regularly, follow centre rules, respect faculty and fellow students, and maintain a safe learning environment.</li>
        <li><strong>Academic schedule:</strong> Batch timings, holidays, test dates, course calendar and faculty allocation will be communicated by the academic office. Reasonable timetable changes may be made for academic or operational reasons, with notice to students.</li>
        <li><strong>Learning materials:</strong> Materials included in the course will be specified at enrolment. Any optional books, devices, travel, accommodation or third-party services are not included unless expressly stated in writing.</li>
        <li><strong>Results and representations:</strong> Medivance provides teaching, practice, assessment and mentoring. Admission, rank, marks or selection in NEET/JEE or any other examination cannot be guaranteed. Individual results depend on multiple factors, including student effort and examination conditions.</li>
        <li><strong>Parent communication:</strong> Parents / guardians may contact the academic office for attendance, progress and counselling-related discussions during designated hours.</li>
        <li><strong>Grievances:</strong> Any fee, academic or service-related concern may be submitted in writing to the Branch Office. The centre will acknowledge and review the complaint through its designated management representative.</li>
        <li><strong>Applicable rules:</strong> This brochure and the admission agreement shall be read subject to applicable Central and West Bengal laws, rules, orders and directions. If any term conflicts with a mandatory legal requirement, the legal requirement will prevail.</li>
      </ol>
    </section>

    <section class="terms-card terms-contact p-4 p-lg-5">
      <h2 class="mb-3">Enrolment &amp; Enquiries</h2>
      <p class="fw-bold mb-1">Medivance Education</p>
      <p class="mb-1">Link Road, Arambagh, Hooghly, West Bengal</p>
      <p class="mb-3">Call / Enquire: <a href="tel:+916290197875">62901 97875</a></p>
      <div class="small fw-bold text-uppercase" style="color: #168b91;">NEET · JEE · Board · Olympiad</div>
      <div class="small text-muted">Offline and Online | Hybrid Academic Support</div>
    </section>
  </div>
</div>
@endsection
