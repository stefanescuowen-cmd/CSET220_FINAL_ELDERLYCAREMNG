@extends('layouts.app')
@section('title', 'Appointments | Everwell')
@section('content')
<div class="page-heading"><div><p class="eyebrow">Care coordination</p><h1>Appointments</h1><p>Find visits, review meetings, and manage doctor-approved prescriptions.</p></div></div>
<section class="panel">
    <form class="filter-form" method="get" action="{{ route('appointments.index') }}">
        <label>Search patient<input name="q" value="{{ request('q') }}" placeholder="Name or patient ID"></label>
        <label>Date<input type="date" name="date" value="{{ request('date') }}"></label>
        <button class="button" type="submit">Filter appointments</button>
    </form>
</section>
@if(in_array(auth()->user()->role->name, ['Admin', 'Supervisor']))
<section class="panel">
    <div class="panel-heading"><div><p class="eyebrow">Schedule a visit</p><h2>New appointment</h2></div></div>
    <form method="post" action="{{ route('appointments.store') }}" data-appointment-form data-patient-lookup-url="{{ route('patients.lookup', ['patient' => '__PATIENT__']) }}" data-doctors-url="{{ route('appointments.doctors') }}">
        @csrf
        <div class="form-grid">
            <label>Patient ID<input name="patient_id" type="number" min="1" required data-patient-id></label>
            <label>Patient name<input type="text" readonly placeholder="Enter a patient ID" data-patient-name></label>
            <label>Date<input name="appointment_date" type="date" min="{{ today()->toDateString() }}" required data-appointment-date></label>
            <label>Time<input name="appointment_time" type="time" required data-appointment-time></label>
            <label>Available doctor<select name="doctor_user_id" required data-doctor-select data-doctors-url="{{ route('appointments.doctors') }}"><option value="">Choose patient, date, and time</option></select></label>
            <label class="form-grid-wide">Notes<textarea name="notes" rows="3">{{ old('notes') }}</textarea></label>
        </div>
        <button class="button" type="submit">Schedule appointment</button>
    </form>
</section>
@endif
<section class="panel">
    <div class="panel-heading"><div><p class="eyebrow">Visit schedule</p><h2>Appointments</h2></div></div>
    <div class="table-scroll"><table class="data-table"><thead><tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th><th>Meeting</th></tr></thead><tbody>
    @forelse($appointments as $appointment)
        <tr><td>{{ $appointment->patient_first_name }} {{ $appointment->patient_last_name }}<small>Patient #{{ $appointment->patient_id }}</small></td><td>{{ $appointment->doctor_first_name }} {{ $appointment->doctor_last_name }}</td><td>{{ $appointment->appointment_date }}</td><td>{{ \Illuminate\Support\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</td><td>{{ $appointment->status }}</td><td>
            @if(auth()->user()->role->name === 'Doctor' && $appointment->appointment_date === today()->toDateString() && ! $appointment->meeting_confirmed)
                <form method="post" action="{{ route('appointments.meeting', $appointment->id) }}">@csrf<button class="button button-secondary" type="submit">Record meeting</button></form>
            @elseif($appointment->meeting_confirmed) Meeting recorded @else — @endif
        </td></tr>
        @if(auth()->user()->role->name === 'Doctor' && $appointment->meeting_confirmed && $appointment->appointment_date === today()->toDateString())
        <tr><td colspan="6"><details><summary>Prescription for {{ $appointment->patient_first_name }} {{ $appointment->patient_last_name }}</summary>
            <form class="prescription-form" method="post" action="{{ route('prescriptions.store') }}">@csrf<input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                <label>Doctor comments<textarea name="doctor_comments" rows="2"></textarea></label>
                <div class="medication-rows" data-medication-rows><fieldset class="medication-row" data-medication-row><legend>Medication</legend>
                    <label>Time slot<select name="medications[0][time_slot]" required><option>Morning</option><option>Afternoon</option><option>Night</option></select></label>
                    <label>Name<input name="medications[0][medication_name]" maxlength="120" required></label>
                    <label>Dosage<input name="medications[0][dosage]" maxlength="120" required></label>
                    <label>Active from<input type="date" name="medications[0][active_from]" value="{{ today()->toDateString() }}" required></label>
                    <label>Instructions<input name="medications[0][instructions]" maxlength="255"></label>
                </fieldset></div>
                <button class="button button-secondary" type="button" data-add-medication>Add another time slot</button> <button class="button" type="submit">Save prescription draft</button>
            </form>
        </details></td></tr>
        @endif
    @empty<tr><td colspan="6">No appointments match this search.</td></tr>@endforelse
    </tbody></table></div>
    {{ $appointments->links() }}
</section>
@if(auth()->user()->role->name === 'Doctor' && $drafts->isNotEmpty())
<section class="panel"><div class="panel-heading"><div><p class="eyebrow">Doctor review</p><h2>Prescription drafts</h2></div></div>
    @foreach($drafts as $draft)<div class="list-row"><span>Patient #{{ $draft->patient_id }} · Appointment #{{ $draft->appointment_id }}</span><form method="post" action="{{ route('prescriptions.approve', $draft->id) }}">@csrf<button class="button" type="submit">Approve and activate</button></form></div>@endforeach
</section>
@endif
@if(auth()->user()->role->name === 'Doctor' && $medicationRows->isNotEmpty())
<section class="panel"><div class="panel-heading"><div><p class="eyebrow">Medication history</p><h2>Prescribed medications</h2></div></div>
    <div class="table-scroll"><table class="data-table"><thead><tr><th>Patient</th><th>Time slot</th><th>Medication</th><th>Active dates</th><th>Status</th><th>Action</th></tr></thead><tbody>
    @foreach($medicationRows as $medication)<tr><td>#{{ $medication->patient_id }}</td><td>{{ $medication->time_slot }}</td><td>{{ $medication->medication_name }} · {{ $medication->dosage }}</td><td>{{ $medication->active_from }} to {{ $medication->active_until ?? 'ongoing' }}</td><td>{{ $medication->is_active ? 'Active' : 'Inactive' }}</td><td>@if($medication->is_active)<form method="post" action="{{ route('medications.discontinue', $medication->id) }}">@csrf<button class="button button-outline" type="submit">Discontinue</button></form>@else — @endif</td></tr>@endforeach
    </tbody></table></div>
</section>
@endif
@endsection
