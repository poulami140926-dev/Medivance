@extends('layouts.student')

@section('title', 'Courses & Fees | MEDIVANCE')

@section('content')
<div class="page-heading mb-4">
  <h3>Courses, Invoices &amp; Receipts</h3>
  <p>View your enrolled courses, fee summary, and download PDF receipts.</p>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="dashboard-card h-100">
      <div class="small text-muted">Total course fees</div>
      <div class="h4 fw-bold mb-0 mt-1">₹{{ number_format($totalFee) }}</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="dashboard-card h-100">
      <div class="small text-muted">Paid</div>
      <div class="h4 fw-bold text-success mb-0 mt-1">₹{{ number_format($totalPaid) }}</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="dashboard-card h-100">
      <div class="small text-muted">Due</div>
      <div class="h4 fw-bold text-danger mb-0 mt-1">₹{{ number_format($totalDue) }}</div>
    </div>
  </div>
</div>

<div class="dashboard-card">
  <h5 class="mb-3">My Admissions</h5>
  @forelse ($student->invoices as $invoice)
    <div class="border rounded-3 p-3 mb-3">
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
          <h6 class="fw-bold mb-1">{{ $invoice->course_name }}</h6>
          <div class="small text-muted">
            {{ $invoice->learning_mode }}
            @if ($invoice->batch)
              · {{ $invoice->batch->name }}
            @endif
            · Admitted {{ $invoice->invoice_date?->format('d M Y') ?? '—' }}
          </div>
          <div class="small mt-2">
            Invoice {{ $invoice->invoice_number }}
            <a class="ms-2 fw-semibold" href="{{ route('student.invoices.show', $invoice) }}" target="_blank" rel="noopener">
              <i class="bi bi-file-earmark-pdf me-1"></i>View invoice PDF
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
            <thead>
              <tr>
                <th>Receipt</th>
                <th>Date</th>
                <th>Payment</th>
                <th class="text-end">PDF</th>
              </tr>
            </thead>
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
@endsection
