<!-- FOOTER -->
<footer class="footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4 col-md-6">
        <img src="{{ asset('img/medivance.png') }}" class="footer-logo" alt="Medivance Education" />
        <p>
          Medivance Education provides focused preparation support for NEET
          and JEE aspirants through structured learning and practice.
        </p>

        <div class="mt-3">
          <a class="social-link" href="#"><i class="bi bi-facebook"></i></a>
          <a class="social-link" href="#"><i class="bi bi-instagram"></i></a>
          <a class="social-link" href="#"><i class="bi bi-youtube"></i></a>
          <a class="social-link" href="https://wa.me/918697573049" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
            <i class="bi bi-whatsapp"></i>
          </a>
        </div>
      </div>

      <div class="col-lg-2 col-md-6">
        <h5>QUICK LINKS</h5>

        <p><a href="{{ route('about') }}">About Us</a></p>
        <p><a href="{{ route('courses') }}">Courses</a></p>
        <p><a href="{{ route('faculty') }}">Faculty</a></p>
        <p><a href="{{ route('reviews') }}">Reviews</a></p>
        <p>
          <a href="{{ asset('img/Medivance_Education_t&c_2027-28.pdf') }}"
            target="_blank" rel="noopener noreferrer">Terms and Conditions</a>
        </p>
      </div>

      <div class="col-lg-3 col-md-6">
        <h5>OUR PROGRAMS</h5>
        <p><a href="{{ route('courses') }}">NEET Preparation</a></p>
        <p><a href="{{ route('courses') }}">JEE Preparation</a></p>
        <p><a href="{{ route('courses') }}">Foundation Classes</a></p>
        <p><a href="{{ route('courses') }}">JEE Advanced</a></p>
        <p><a href="{{ route('courses') }}">Learning Resources</a></p>
      </div>

      <div class="col-lg-3 col-md-6">
        <h5>CONTACT</h5>
        <p><i class="bi bi-geo-alt me-2"></i>Your Institute Address</p>
        <p><i class="bi bi-telephone me-2"></i> @include('partials.phone-numbers')</p>
        <p>
          <i class="bi bi-envelope me-2"></i>info@medivanceedu.in
        </p>
        <p><i class="bi bi-clock me-2"></i>Monday - Saturday</p>
      </div>
    </div>

    <div class="footer-bottom">
      © {{ date('Y') }} Medivance Education. All Rights Reserved.
    </div>
  </div>
</footer>
