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

    <form id="admissionForm" method="POST" action="#">
      @csrf
      <div class="row g-3">
        <div class="col-md-6">
          <input type="text" name="name" class="form-control" placeholder="Full Name" required />
        </div>

        <div class="col-md-6">
          <input type="email" name="email" class="form-control" placeholder="Email Address" required />
        </div>

        <div class="col-md-6">
          <input type="tel" name="phone" class="form-control" placeholder="Phone Number" required />
        </div>

        <div class="col-md-6">
          <input type="text" name="city" class="form-control" placeholder="City" required />
        </div>

        <div class="col-12">
          <select name="course" class="form-select" required>
            <option value="">Select Course</option>
            <option>MEDI-NURTURE</option>
            <option>MEDI-ACHIEVER</option>
            <option>MEDI-ASPIRE NEET</option>
            <option>MEDI-TARGET NEET</option>
            <option>MEDI-RANKER NEET</option>
            <option>MEDI-ASPIRE JEE</option>
            <option>MEDI-TARGET JEE</option>
            <option>MEDI-RANKER JEE</option>
          </select>
        </div>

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
