@extends('layouts.app')

@section('title', 'Billing | Everwell')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Financial management</p>
        <h1>Billing</h1>
        <p>Generate monthly patient invoices and record cash payments.</p>
    </div>
</div>

<section class="panel">
    <h2>Generate this month's invoice</h2>
    <p>
        Invoices include completed daily care, completed doctor appointments,
        and approved active medications. Updating an existing billing period
        will not create duplicate charges.
    </p>

    <form method="post" action="{{ route('billing.generate') }}" class="filter-form">
        @csrf

        <label>
            Select patient
            <select name="patient_id" required>
                <option value="">Choose a patient</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}" @selected(old('patient_id') == $patient->id)>
                        {{ $patient->last_name }}, {{ $patient->first_name }}
                        (Patient #{{ $patient->id }})
                    </option>
                @endforeach
            </select>
        </label>

        <button class="button" type="submit" @disabled($patients->isEmpty())>
            Update invoice
        </button>
    </form>

    @if($patients->isEmpty())
        <p>No approved, active patients are currently available.</p>
    @endif
</section>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Invoice history</h2>
            <p>Previously generated patient invoices.</p>
        </div>
    </div>

    @if($invoices->isEmpty())
        <p>No invoices have been generated yet.</p>
    @else
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Patient</th>
                        <th>Billing period</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Record cash payment</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoices as $invoice)
                        @php
                            $balance = (float) $invoice->total_due - (float) $invoice->amount_paid;
                        @endphp
                        <tr>
                            <td>#{{ $invoice->id }}</td>
                            <td>
                                {{ $invoice->patient_first_name }}
                                {{ $invoice->patient_last_name }}
                                <br>
                                <small>Patient #{{ $invoice->patient_id }}</small>
                            </td>
                            <td>
                                {{ $invoice->period_start }}
                                <br>to<br>
                                {{ $invoice->period_end }}
                            </td>
                            <td>${{ number_format($invoice->total_due, 2) }}</td>
                            <td>${{ number_format($invoice->amount_paid, 2) }}</td>
                            <td>${{ number_format($balance, 2) }}</td>
                            <td>{{ $invoice->status }}</td>
                            <td>
                                @if($balance > 0)
                                    <form method="post"
                                          action="{{ route('billing.payment', $invoice->id) }}">
                                        @csrf
                                        <label>
                                            Amount
                                            <input
                                                type="number"
                                                name="amount"
                                                min="0.01"
                                                max="{{ number_format($balance, 2, '.', '') }}"
                                                step="0.01"
                                                required
                                            >
                                        </label>
                                        <label>
                                            Notes
                                            <input type="text" name="notes">
                                        </label>
                                        <button class="button" type="submit">
                                            Record payment
                                        </button>
                                    </form>
                                @else
                                    Paid in full
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $invoices->links() }}
    @endif
</section>
@endsection