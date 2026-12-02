@if (session('enquiry_success_'.$formKey))
  <div class="alert alert-success" role="status">
    {{ session('enquiry_success_'.$formKey) }}
  </div>
@endif

@php($formErrors = $errors->getBag($formKey))
@if ($formErrors->any())
  <div class="alert alert-danger" role="alert">
    <ul class="mb-0">
      @foreach ($formErrors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
