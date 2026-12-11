<div class="col-12 terms-consent">
  <div class="form-check">
    <input class="form-check-input" type="checkbox" id="terms-{{ $formKey }}"
      required data-terms-checkbox>
    <label class="form-check-label" for="terms-{{ $formKey }}">I accept the</label>
    <a href="{{ route('terms') }}" target="_blank" rel="noopener noreferrer">Terms and Conditions</a>.
  </div>
</div>
