<!-- Admission Popup -->
<div class="admission-popup-overlay" id="admissionPopup">
  <div class="admission-popup">
    <button type="button" class="popup-close" onclick="closeAdmissionPopup()">
      &times;
    </button>

    <h2>Start Your NEET Journey Today!</h2>
    <p class="popup-subtitle">
      Get expert guidance for NEET & JEE preparation.
    </p>

    <form id="popupEnquiryForm" method="POST" action="{{ route('enquiries.home-popup') }}"
      data-terms-consent>
      @csrf
      @include('partials.enquiry-feedback', ['formKey' => 'popup'])
      @include('partials.enquiry-honeypot', ['formKey' => 'popup'])
      <div class="row g-3">
        <div class="col-md-6">
          <input type="text" name="popup[name]" value="{{ old('popup.name') }}"
            class="form-control" placeholder="Full Name" required />
        </div>

        <div class="col-md-6">
          <input type="email" name="popup[email]" value="{{ old('popup.email') }}"
            class="form-control" placeholder="Email Address" required />
        </div>

        <div class="col-md-6">
          <input type="tel" name="popup[phone]" value="{{ old('popup.phone') }}"
            class="form-control" placeholder="Phone Number" required />
        </div>

        <div class="col-md-6">
          <input type="text" name="popup[city]" value="{{ old('popup.city') }}"
            class="form-control" placeholder="City" required />
        </div>

        <div class="col-12">
          <select name="popup[course]" class="form-select" required>
            <option value="">Select Course</option>
            <option @selected(old('popup.course') === 'MEDI-NURTURE')>MEDI-NURTURE</option>
            <option @selected(old('popup.course') === 'MEDI-ACHIEVER')>MEDI-ACHIEVER</option>
            <option @selected(old('popup.course') === 'MEDI-ASPIRE NEET')>MEDI-ASPIRE NEET</option>
            <option @selected(old('popup.course') === 'MEDI-TARGET NEET')>MEDI-TARGET NEET</option>
            <option @selected(old('popup.course') === 'MEDI-RANKER NEET')>MEDI-RANKER NEET</option>
            <option @selected(old('popup.course') === 'MEDI-ASPIRE JEE')>MEDI-ASPIRE JEE</option>
            <option @selected(old('popup.course') === 'MEDI-TARGET JEE')>MEDI-TARGET JEE</option>
            <option @selected(old('popup.course') === 'MEDI-RANKER JEE')>MEDI-RANKER JEE</option>
          </select>
        </div>

        @include('partials.terms-consent', ['formKey' => 'popup'])

        <div class="col-12">
          <button type="submit" class="popup-submit">
            Submit Enquiry
            <i class="bi bi-arrow-right"></i>
          </button>
        </div>
      </div>
    </form>

    <div class="popup-footer">
      <i class="bi bi-mortarboard-fill"></i>
      Medivance Education Pvt. Ltd.
    </div>
  </div>
</div>
