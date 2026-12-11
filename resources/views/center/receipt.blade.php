<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>{{ $receipt->receipt_number }} | Medivance Education</title>
  <style>
    @page { size: A4 portrait; margin: 7mm 10mm; }
    * { box-sizing: border-box; }
    body { margin: 0; color: #24364d; font-family: dejavusans, sans-serif; font-size: 9px; line-height: 1.35; }
    .receipt { height: 140mm; border: 1px solid #cbd6e2; padding: 5mm 7mm; }
    .header, .title, .meta, .details, .amount, .footer { width: 100%; border-collapse: collapse; }
    .header { border-bottom: 2px solid #e9b323; padding-bottom: 3mm; }
    .header td, .title td, .footer td { vertical-align: middle; }
    .logo { width: 46mm; height: auto; }
    .center { text-align: right; color: #64748b; font-size: 8px; line-height: 1.45; }
    .title { margin: 4mm 0 3mm; }
    .title h1 { margin: 0; color: #073b70; font-size: 19px; line-height: 1.2; }
    .title p { margin: 2px 0 0; color: #718096; font-size: 8px; }
    .tag { display: inline-block; margin-bottom: 3px; border-radius: 12px; padding: 3px 8px; background: #e7f7ed; color: #167447; font-size: 7px; font-weight: bold; letter-spacing: .5px; }
    .receipt-id { text-align: right; }
    .receipt-id .value { color: #073b70; font-size: 10px; }
    .receipt-id .label { text-align: right; }
    .meta, .details { border: 1px solid #dce4ec; }
    .meta { margin-bottom: 3mm; }
    .meta td { width: 50%; padding: 5px 8px; border: 1px solid #e3eaf1; }
    .label { display: block; margin-bottom: 2px; color: #718096; font-size: 7px; text-transform: uppercase; letter-spacing: .35px; }
    .value { color: #24364d; font-weight: bold; font-size: 9px; }
    .details th { padding: 6px 8px; background: #073b70; color: #fff; font-size: 8px; text-align: left; }
    .details td { padding: 8px; border: 1px solid #e3eaf1; }
    .details td:last-child, .details th:last-child { text-align: right; }
    .amount { margin-top: 3mm; }
    .amount td { padding: 8px 10px; background: #f1f6fa; }
    .amount td:first-child { border-left: 3px solid #e9b323; }
    .amount td:last-child { width: 35%; text-align: right; color: #073b70; font-size: 17px; font-weight: bold; white-space: nowrap; }
    .currency-icon { width: 13px; height: 13px; vertical-align: -2px; }
    .note { margin-top: 3mm; padding: 6px 8px; border-left: 2px solid #e9b323; background: #fffaf0; color: #59697a; font-size: 8px; }
    .footer { margin-top: 4mm; }
    .footer td { width: 50%; color: #718096; font-size: 8px; }
    .signature { width: 42mm; margin-left: auto; padding-top: 8mm; border-bottom: 1px solid #8291a1; text-align: center; }
    .small { margin-top: 3mm; padding-top: 2mm; border-top: 1px dashed #cbd6e2; color: #94a3b8; text-align: center; font-size: 7px; }
  </style>
</head>
<body>
  <div class="receipt">
    <table class="header">
      <tr>
        <td><img class="logo" src="{{ public_path('img/medivance.png') }}" alt="Medivance Education"></td>
        <td class="center">
          <strong>{{ $receipt->studyCenter->name }}</strong><br>
          {{ $receipt->studyCenter->address }}<br>
          {{ $receipt->studyCenter->city }}
        </td>
      </tr>
    </table>

    <table class="title">
      <tr>
        <td>
          <span class="tag">PAYMENT RECEIVED</span>
          <h1>Fee Payment Receipt</h1>
          <p>Official confirmation of fee received by the study center.</p>
        </td>
        <td class="receipt-id">
          <span class="label">Receipt Number</span>
          <span class="value">{{ $receipt->receipt_number }}</span>
          <p class="label" style="margin-top: 4px">Issued {{ $receipt->receipt_date->format('d M Y') }}</p>
        </td>
      </tr>
    </table>

    <table class="meta">
      <tr>
        <td><span class="label">Student</span><span class="value">{{ $receipt->student->student_name }}</span></td>
        <td><span class="label">Student ID / Phone</span><span class="value">{{ $receipt->student->student_code }} · {{ $receipt->student->student_phone }}</span></td>
      </tr>
      <tr>
        <td><span class="label">Course</span><span class="value">{{ $receipt->invoice->course_name }}</span></td>
        <td><span class="label">Invoice / Learning Mode</span><span class="value">{{ $receipt->invoice->invoice_number }} · {{ $receipt->invoice->learning_mode }}</span></td>
      </tr>
    </table>

    <table class="details">
      <thead>
        <tr>
          <th>Fee Head</th>
          <th>Payment Mode &amp; Reference</th>
          <th>Amount Received</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>{{ $receipt->fee_head }}</td>
          <td>
            {{ $receipt->payment_mode }}
            @if ($receipt->transaction_reference)
              <br><span class="label">Ref: {{ $receipt->transaction_reference }}</span>
            @endif
          </td>
          <td>
            @include('center.currency-icon')
            {{ number_format($receipt->amount) }}
          </td>
        </tr>
      </tbody>
    </table>

    <table class="amount">
      <tr>
        <td><strong>Total Amount Received</strong><br><span class="label" style="margin: 2px 0 0; text-transform: none">This receipt confirms the amount received on the date shown.</span></td>
        <td>
          @include('center.currency-icon')
          {{ number_format($receipt->amount) }}
        </td>
      </tr>
    </table>

    @if ($receipt->remarks)
      <div class="note"><strong>Remarks:</strong> {{ $receipt->remarks }}</div>
    @endif

    <table class="footer">
      <tr>
        <td><strong style="color: #073b70">Thank you for your payment.</strong><br>Keep this receipt for your records.</td>
        <td>
          <div class="signature">Authorized Signatory</div>
        </td>
      </tr>
    </table>
    <div class="small">MEDIVANCE EDUCATION · Computer-generated receipt · {{ $receipt->receipt_number }}</div>
  </div>
</body>
</html>
