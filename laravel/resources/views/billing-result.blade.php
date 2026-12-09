@extends('layouts.app')
@section('title', 'Patient invoice | Everwell')
@section('content')
<div class="page-heading"><div><p class="eyebrow">Cash billing</p><h1>Patient invoice</h1><p>Billing period: {{ $invoice->period_start }} to {{ $invoice->period_end }}</p></div></div>
<section class="panel">
    <div class="panel-heading"><div><h2>Invoice #{{ $invoice->id }}</h2><p>Total due: <strong>${{ number_format($invoice->total_due, 2) }}</strong> · Paid: ${{ number_format($invoice->amount_paid, 2) }} · {{ $invoice->status }}</p></div></div>
    @if($created)<p>Invoice generated. Updating again for this period returns this invoice without adding duplicate charges.</p>@else<p>This period has already been invoiced. No duplicate charges were added.</p>@endif
</section>
@if($invoice->status !== 'Paid')
<section class="panel"><h2>Record a cash payment</h2>
    <form method="post" action="{{ route('billing.payment', $invoice->id) }}" class="form-grid">@csrf
        <label>Payment amount<input type="number" name="amount" min="0.01" step="0.01" max="{{ number_format($invoice->total_due - $invoice->amount_paid, 2, '.', '') }}" required></label>
        <label>Notes<textarea name="notes" rows="2"></textarea></label>
        <button class="button" type="submit">Record payment</button>
    </form>
</section>
@endif
<a class="button button-outline" href="{{ route('dashboard') }}">Return to dashboard</a>
@endsection
