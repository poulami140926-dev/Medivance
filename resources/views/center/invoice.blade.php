<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>{{ $invoice->invoice_number }} | Medivance Education</title>

<style>
@page {
    size: A4 portrait;
    margin: 7mm 8mm 7mm 8mm;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 0;
    font-family: dejavusans, sans-serif;
    font-size: 8pt;
    line-height: 1.3;
    color: #24364d;
}

table {
    width: 100%;
    border-collapse: collapse;
    border-spacing: 0;
}

td, th {
    vertical-align: middle;
}

.blue-bg {
    background-color: #073B70;
    color: #ffffff;
}

.gold-bg {
    background-color: #E9B323;
}

.blue-text {
    color: #073B70;
}

.muted {
    color: #718096;
}

.bold {
    font-weight: bold;
}

/* =====================================
   HEADER
===================================== */

.header-table {
    border-bottom: 3px solid #E9B323;
}

.header-table td {
    padding: 4px 5px 8px;
}

.logo-cell {
    width: 61%;
}

.logo {
    width: 340px;
    height: auto;
}

.contact-cell {
    width: 39%;
    padding-left: 10px !important;
    border-left: 2px solid #073B70;
    font-size: 7pt;
    line-height: 1.7;
}

.contact-title {
    font-size: 9pt;
    font-weight: bold;
    color: #073B70;
}

/* =====================================
   INVOICE TITLE
===================================== */

.title-table {
    margin-top: 9px;
    margin-bottom: 10px;
}

.title-table td {
    padding: 8px 4px;
}

.title-side {
    width: 5%;
    background-color: #E9B323;
}

.title-main {
    background-color: #073B70;
    color: #ffffff;
    text-align: center;
    font-size: 14pt;
    font-weight: bold;
    letter-spacing: .4px;
}

/* =====================================
   INFORMATION CARDS
===================================== */

.details-layout {
    margin-bottom: 9px;
}

.details-layout > tbody > tr > td {
    width: 50%;
    padding: 3px;
    vertical-align: top;
}

.invoice-card {
    border: 1px solid #D7E1EC;
    background-color: #F1F5FA;
}

.student-card {
    border: 1px solid #073B70;
    background-color: #FFFFFF;
}

.card-heading {
    padding: 6px 9px;
    background-color: #073B70;
    color: #FFFFFF;
    font-size: 9pt;
    font-weight: bold;
}

.card-content {
    padding: 7px 8px;
}

.info-table td {
    padding: 3px 1px;
    font-size: 7.5pt;
}

.info-label {
    width: 35%;
    color: #64748B;
}

.info-colon {
    width: 5%;
    text-align: center;
}

.info-value {
    width: 60%;
    color: #173A62;
    font-weight: bold;
}

/* =====================================
   SECTION HEADINGS
===================================== */

.section-heading {
    padding: 6px 9px;
    background-color: #073B70;
    color: #FFFFFF;
    font-size: 9pt;
    font-weight: bold;
}

/* =====================================
   FEE TABLE
===================================== */

.fee-table {
    table-layout: fixed;
    border: 1px solid #AABBCD;
}

.fee-table th {
    padding: 7px 5px;
    background-color: #073B70;
    color: #FFFFFF;
    font-size: 8pt;
    text-align: center;
    border: 1px solid #54799F;
}

.fee-table td {
    padding: 7px 6px;
    font-size: 7.5pt;
    border: 1px solid #D1DCE8;
}

.fee-table .serial {
    width: 10%;
    text-align: center;
}

.fee-table .description {
    width: 50%;
}

.fee-table .duration {
    width: 17%;
    text-align: center;
}

.fee-table .amount {
    width: 23%;
    text-align: right;
}

.currency-icon {
    display: inline-block;
    width: 8px;
    height: 8px;
    vertical-align: -1px;
}

.currency-icon.large {
    width: 14px;
    height: 14px;
    vertical-align: -2px;
}

.fee-table .alternate td {
    background-color: #F3F7FB;
}

.fee-table .discount {
    color: #C62828;
}

.fee-table .total-row td {
    padding: 8px;
    background-color: #DCEBFA;
    color: #073B70;
    font-size: 9pt;
    font-weight: bold;
    border-top: 2px solid #073B70;
}

.fee-table .total-label {
    text-align: right;
}

/* =====================================
   PAYMENT SECTION
===================================== */

.payment-layout {
    margin-top: 10px;
}

.payment-left {
    width: 54%;
    padding-right: 7px;
    vertical-align: top;
}

.payment-right {
    width: 46%;
    padding-left: 8px;
    vertical-align: middle;
    border-left: 1px solid #D5DFEA;
}

.payment-card {
    border: 1px solid #D4DFEA;
}

.payment-content {
    padding: 6px;
}

.payment-content .info-table td {
    padding: 3px 1px;
}

.paid-card {
    background-color: #E3F0FC;
    border: 1px solid #B6D2EC;
}

.paid-card td {
    padding: 9px 5px;
    text-align: center;
}

.paid-label {
    color: #355C85;
    font-size: 9pt;
    font-weight: bold;
}

.paid-amount {
    margin-top: 3px;
    color: #073B70;
    font-size: 18pt;
    font-weight: bold;
}

.due-card {
    margin-top: 7px;
    background-color: #073B70;
}

.due-card td {
    padding: 9px 8px;
    color: #FFFFFF;
    font-size: 9pt;
    font-weight: bold;
}

.due-amount {
    text-align: right;
    font-size: 11pt !important;
}

/* =====================================
   PAYMENT REMARKS
===================================== */

.remarks-table {
    margin-top: 7px;
    border: 1px solid #D5DFEA;
    background-color: #F3F7FB;
}

.remarks-table td {
    padding: 6px 8px;
    font-size: 7.5pt;
}

/* =====================================
   TERMS AND SIGNATURE
===================================== */

.bottom-layout {
    margin-top: 10px;
}

.terms-cell {
    width: 56%;
    padding-right: 7px;
    vertical-align: top;
}

.signature-cell {
    width: 44%;
    padding-left: 7px;
    vertical-align: middle;
    text-align: center;
}

.terms-card {
    border: 1px solid #CFDCE9;
    background-color: #F1F5FA;
}

.terms-content {
    padding: 6px 7px;
}

.terms-table td {
    padding: 2px 1px;
    font-size: 7pt;
    vertical-align: top;
}

.bullet {
    width: 14px;
    color: #073B70;
    font-weight: bold;
}

.stamp-table {
    width: 110px;
    margin: 0 auto;
    border: 3px double #173B75;
    color: #173B75;
    text-align: center;
}

.stamp-table td {
    padding: 7px 4px;
    font-size: 7pt;
    font-weight: bold;
}

.stamp-symbol {
    padding: 3px;
    font-size: 18pt;
}

.signature-space {
    height: 30px;
}

.signature-line {
    border-top: 1px solid #173B75;
    padding-top: 5px;
    font-size: 7pt;
    font-weight: bold;
}

.company-name {
    margin-top: 4px;
    font-size: 7pt;
    font-weight: bold;
}

/* =====================================
   FOOTER
===================================== */

.footer-table {
    margin-top: 10px;
    border-top: 3px solid #E9B323;
    background-color: #EDF3F9;
}

.footer-table td {
    padding: 7px;
    text-align: center;
    font-size: 7pt;
    color: #345577;
}

.footer-title {
    color: #073B70;
    font-size: 8pt;
    font-weight: bold;
}

</style>
</head>

<body>

<!-- =====================================
     HEADER
====================================== -->

<table class="header-table">
<tr>

    <td class="logo-cell">
        <img
            class="logo"
            src="{{ public_path('img/medivance.png') }}"
            alt="Medivance Education">
    </td>

    <td class="contact-cell">

        <div class="contact-title">
            {{ $invoice->studyCenter->name }}
        </div>

        {{ $invoice->studyCenter->address }}

        @if($invoice->studyCenter->city)
            <br>{{ $invoice->studyCenter->city }}
        @endif

        @if($invoice->studyCenter->state)
            , {{ $invoice->studyCenter->state }}
        @endif

        @if($invoice->studyCenter->phone)
            <br>{{ $invoice->studyCenter->phone }}
        @endif

        @if($invoice->studyCenter->email)
            <br>{{ $invoice->studyCenter->email }}
        @endif

        @if($invoice->studyCenter->code)
            <br>Center Code: {{ $invoice->studyCenter->code }}
        @endif

    </td>

</tr>
</table>


<!-- =====================================
     TITLE
====================================== -->

<table class="title-table">
<tr>

    <td class="title-side" width="5%"></td>

    <td class="title-main">
        COURSE ENROLLMENT INVOICE
    </td>

    <td class="title-side" width="5%"></td>

</tr>
</table>


<!-- =====================================
     INVOICE AND STUDENT DETAILS
====================================== -->

<table class="details-layout">
<tr>

    <!-- INVOICE INFORMATION -->

    <td>

        <table class="invoice-card">
        <tr>
            <td class="card-content">

                <table class="info-table">

                    <tr>
                        <td class="info-label">Invoice No.</td>
                        <td class="info-colon">:</td>
                        <td class="info-value">
                            {{ $invoice->invoice_number }}
                        </td>
                    </tr>

                    <tr>
                        <td class="info-label">Invoice Date</td>
                        <td class="info-colon">:</td>
                        <td class="info-value">
                            {{ $invoice->invoice_date->format('d M Y') }}
                        </td>
                    </tr>

                    <tr>
                        <td class="info-label">Student ID</td>
                        <td class="info-colon">:</td>
                        <td class="info-value">
                            {{ $invoice->student->student_code }}
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
        </table>

    </td>


    <!-- STUDENT INFORMATION -->

    <td>

        <table class="student-card">

            <tr>
                <td class="card-heading">
                    STUDENT DETAILS
                </td>
            </tr>

            <tr>
                <td class="card-content">

                    <table class="info-table">

                        <tr>
                            <td class="info-label">Student Name</td>
                            <td class="info-colon">:</td>
                            <td class="info-value">
                                {{ $invoice->student->student_name }}
                            </td>
                        </tr>

                        <tr>
                            <td class="info-label">Course</td>
                            <td class="info-colon">:</td>
                            <td class="info-value">
                                {{ $invoice->course_name }}
                            </td>
                        </tr>

                        <tr>
                            <td class="info-label">Category</td>
                            <td class="info-colon">:</td>
                            <td class="info-value">
                                {{ $invoice->course_category }}
                            </td>
                        </tr>

                        <tr>
                            <td class="info-label">Batch</td>
                            <td class="info-colon">:</td>
                            <td class="info-value">
                                {{ $invoice->preferred_batch }}
                                @if ($invoice->batch)
                                    <br>Batch Code: {{ $invoice->batch->batch_code }}
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <td class="info-label">Contact No.</td>
                            <td class="info-colon">:</td>
                            <td class="info-value">
                                {{ $invoice->student->student_phone }}
                            </td>
                        </tr>

                    </table>

                </td>
            </tr>

        </table>

    </td>

</tr>
</table>


<!-- =====================================
     FEE BREAKDOWN
====================================== -->

<table>
<tr>
    <td class="section-heading">
        COURSE FEE BREAKDOWN
    </td>
</tr>
</table>

<table class="fee-table">

<thead>
<tr>
    <th class="serial">SL. NO.</th>
    <th class="description">COURSE / PARTICULARS</th>
    <th class="duration">DURATION</th>
    <th class="amount">AMOUNT (@include('center.currency-icon', ['color' => '#FFFFFF']))</th>
</tr>
</thead>

<tbody>

<tr>
    <td class="serial">01</td>

    <td class="description">
        <strong>{{ $invoice->course_name }}</strong>
        <br>
        <span class="muted">
            {{ $invoice->course_category }}
            - {{ $invoice->learning_mode }}
        </span>
    </td>

    <td class="duration">
        {{ $invoice->preferred_batch }}
    </td>

    <td class="amount">
        @include('center.currency-icon')
        {{ number_format($invoice->course_fee, 2) }}
    </td>
</tr>

<tr class="alternate">

    <td class="serial">02</td>

    <td class="description">
        Admission / Registration Fee
    </td>

    <td class="duration">
        One Time
    </td>

    <td class="amount">
        @include('center.currency-icon')
        {{ number_format($invoice->admission_fee, 2) }}
    </td>

</tr>

<tr>

    <td class="serial">03</td>

    <td class="description">
        Scholarship / Discount
    </td>

    <td class="duration">—</td>

    <td class="amount discount">
        @include('center.currency-icon', ['color' => '#C62828'])
        -{{ number_format($invoice->discount_amount, 2) }}
    </td>

</tr>

<tr class="total-row">

    <td colspan="3" class="total-label">
        TOTAL COURSE FEE
    </td>

    <td class="amount">
        @include('center.currency-icon', ['color' => '#073B70'])
        {{ number_format($invoice->total_fee, 2) }}
    </td>

</tr>

</tbody>
</table>


<!-- =====================================
     PAYMENT DETAILS AND SUMMARY
====================================== -->

<table class="payment-layout">
<tr>

    <!-- PAYMENT DETAILS -->

    <td class="payment-left">

        <table class="payment-card">

            <tr>
                <td class="card-heading">
                    PAYMENT DETAILS
                </td>
            </tr>

            <tr>
                <td class="payment-content">

                    <table class="info-table">

                        <tr>
                            <td class="info-label">Payment Mode</td>
                            <td class="info-colon">:</td>
                            <td class="info-value">
                                {{ $invoice->payment_mode }}
                            </td>
                        </tr>

                        <tr>
                            <td class="info-label">Transaction ID</td>
                            <td class="info-colon">:</td>
                            <td class="info-value">
                                {{ $invoice->transaction_reference ?: '—' }}
                            </td>
                        </tr>

                        <tr>
                            <td class="info-label">Payment Plan</td>
                            <td class="info-colon">:</td>
                            <td class="info-value">
                                {{ $invoice->payment_plan }}
                            </td>
                        </tr>

                        <tr>
                            <td class="info-label">Total Fee</td>
                            <td class="info-colon">:</td>
                            <td class="info-value">
                                @include('center.currency-icon', ['color' => '#173A62'])
                                {{ number_format($invoice->total_fee, 2) }}
                            </td>
                        </tr>

                        <tr>
                            <td class="info-label">Amount Paid</td>
                            <td class="info-colon">:</td>
                            <td class="info-value">
                                @include('center.currency-icon', ['color' => '#173A62'])
                                {{ number_format($invoice->paid_amount, 2) }}
                            </td>
                        </tr>

                        <tr>
                            <td class="info-label">Balance Due</td>
                            <td class="info-colon">:</td>
                            <td class="info-value">
                                @include('center.currency-icon', ['color' => '#173A62'])
                                {{ number_format($invoice->balance_amount, 2) }}
                            </td>
                        </tr>

                    </table>

                </td>
            </tr>

        </table>

    </td>


    <!-- PAYMENT AMOUNTS -->

    <td class="payment-right">

        <table class="paid-card">

            <tr>
                <td>

                    <div class="paid-label">
                        AMOUNT PAID
                    </div>

                    <div class="paid-amount">
                        @include('center.currency-icon', ['color' => '#073B70', 'size' => 'large'])
                        {{ number_format($invoice->paid_amount, 2) }}
                    </div>

                </td>
            </tr>

        </table>


        <table class="due-card">

            <tr>

                <td>
                    BALANCE DUE
                </td>

                <td class="due-amount">
                    @include('center.currency-icon', ['color' => '#FFFFFF'])
                    {{ number_format($invoice->balance_amount, 2) }}
                </td>

            </tr>

        </table>

    </td>

</tr>
</table>

<!-- =====================================
     PAYMENT REMARKS
====================================== -->

@if($invoice->payment_remarks)

<table class="remarks-table">

    <tr>
        <td>
            <strong>Payment Remarks:</strong>
            {{ $invoice->payment_remarks }}
        </td>
    </tr>

</table>

@endif


<!-- =====================================
     TERMS AND SIGNATURE
====================================== -->

<table class="bottom-layout">
<tr>

    <!-- TERMS -->

    <td class="terms-cell">

        <table class="terms-card">

            <tr>
                <td class="card-heading">
                    TERMS &amp; CONDITIONS
                </td>
            </tr>

            <tr>
                <td class="terms-content">

                    <table class="terms-table">

                        <tr>
                            <td class="bullet">●</td>
                            <td>
                                Withdrawal and refund requests are handled under the written admission terms and applicable law.
                            </td>
                        </tr>

                        <tr>
                            <td class="bullet">●</td>
                            <td>
                                Balance fees are due according to the agreed payment schedule.
                            </td>
                        </tr>

                        <tr>
                            <td class="bullet">●</td>
                            <td>
                                Admission is confirmed after application review, eligibility verification and payment of the applicable amount.
                            </td>
                        </tr>

                        <tr>
                            <td class="bullet">●</td>
                            <td>
                                <a href="{{ route('terms') }}">Read the full Terms &amp; Conditions online.</a>
                            </td>
                        </tr>

                    </table>

                </td>
            </tr>

        </table>

    </td>


    <!-- AUTHORIZED SIGNATURE -->

    <td class="signature-cell">

        <table class="stamp-table">

            <tr>
                <td>

                    MEDIVANCE EDUCATION

                    <div class="stamp-symbol">
                        ME
                    </div>

                    PRIVATE LIMITED

                </td>
            </tr>

        </table>

        <table>

            <tr>
                <td class="signature-space"></td>
            </tr>

            <tr>
                <td class="signature-line">
                    AUTHORIZED SIGNATORY
                </td>
            </tr>

            <tr>
                <td class="company-name">
                    Medivance Education Private Limited
                </td>
            </tr>

        </table>

    </td>

</tr>
</table>


<!-- =====================================
     FOOTER
====================================== -->

<table class="footer-table">
<tr>
    <td>

        <div class="footer-title">
            MEDIVANCE EDUCATION
        </div>

        Learning Today. Leading Tomorrow.

        <br>

        This is a computer-generated invoice.
        Please retain it for your records.

    </td>
</tr>
</table>

</body>
</html>
