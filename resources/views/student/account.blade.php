@extends('layouts.app')

@section('title', 'My Account | Medivance Education')

@section('content')
<section class="py-5" style="background: #f5f8fb; min-height: 65vh;">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div>
        <p class="text-uppercase small fw-bold mb-1" style="color: #168b91; letter-spacing: .08em;">Student account</p>
        <h1 class="h3 fw-bold mb-1" style="color: #123b58;">Welcome, {{ $student->student_name }}</h1>
        <p class="text-muted mb-0"><i class="bi bi-telephone me-1"></i>{{ $student->student_phone }}</p>
      </div>
      <form method="POST" action="{{ route('student.logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-right me-1"></i>Sign out</button>
      </form>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
          <div class="small text-muted">Total course fees</div>
          <div class="h4 fw-bold mb-0">₹{{ number_format($totalFee) }}</div>
        </div></div>
      </div>
      <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
          <div class="small text-muted">Paid</div>
          <div class="h4 fw-bold text-success mb-0">₹{{ number_format($totalPaid) }}</div>
        </div></div>
      </div>
      <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
          <div class="small text-muted">Due</div>
          <div class="h4 fw-bold text-danger mb-0">₹{{ number_format($totalDue) }}</div>
        </div></div>
      </div>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        <h2 class="h5 fw-bold mb-3" style="color: #123b58;">My courses, invoices &amp; receipts</h2>
        @forelse ($student->invoices as $invoice)
          <div class="border rounded-3 p-3 mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
              <div>
                <h3 class="h6 fw-bold mb-1">{{ $invoice->course_name }}</h3>
                <div class="small text-muted">
                  {{ $invoice->learning_mode }}
                  @if ($invoice->batch)
                    · {{ $invoice->batch->name }}
                  @endif
                  · Admitted {{ $invoice->invoice_date?->format('d M Y') ?? '—' }}
                </div>
                <div class="small mt-2">
                  Invoice {{ $invoice->invoice_number }}
                  <a class="ms-2" href="{{ route('student.invoices.show', $invoice) }}" target="_blank" rel="noopener">
                    View invoice PDF
                  </a>
                </div>
              </div>
              <div class="text-md-end small">
                <div>Total: <strong>₹{{ number_format($invoice->total_fee) }}</strong></div>
                <div>Paid: <strong class="text-success">₹{{ number_format($invoice->paid_amount) }}</strong></div>
                <div>Due: <strong class="text-danger">₹{{ number_format($invoice->balance_amount) }}</strong></div>
              </div>
            </div>

            @if ($invoice->receipts->isNotEmpty())
              <div class="table-responsive mt-3">
                <table class="table table-sm align-middle mb-0">
                  <thead><tr><th>Receipt</th><th>Date</th><th>Payment</th><th></th></tr></thead>
                  <tbody>
                    @foreach ($invoice->receipts->sortByDesc('receipt_date') as $receipt)
                      <tr>
                        <td>{{ $receipt->receipt_number }}</td>
                        <td>{{ $receipt->receipt_date?->format('d M Y') ?? '—' }}</td>
                        <td>₹{{ number_format($receipt->amount) }} · {{ $receipt->payment_mode }}</td>
                        <td class="text-end">
                          <a href="{{ route('student.receipts.show', $receipt) }}" target="_blank" rel="noopener">View PDF</a>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @else
              <p class="small text-muted mb-0 mt-3">No payments have been recorded for this course yet.</p>
            @endif
          </div>
        @empty
          <p class="text-muted mb-0">No course admissions are linked to your account yet.</p>
        @endforelse
      </div>
    </div>
  </div>
</section>
@endsection
