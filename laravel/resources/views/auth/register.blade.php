@extends('layouts.app')
@section('title', 'Request an account | Everwell')
@section('content')
<section class="form-page panel">
    <p class="eyebrow">Join the care community</p><h1>Request an account</h1>
    <p>New accounts are reviewed by an Admin or Supervisor before sign in.</p>
    <form method="post" action="{{ route('register.submit') }}" class="stacked-form">
        @csrf
        <div class="form-grid">
            <label>First name<input name="first_name" value="{{ old('first_name') }}" required maxlength="60" autocomplete="given-name"></label>
            <label>Last name<input name="last_name" value="{{ old('last_name') }}" required maxlength="60" autocomplete="family-name"></label>
            <label>Email<input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></label>
            <label>Phone<input name="phone" value="{{ old('phone') }}" autocomplete="tel"></label>
            <label>Date of birth<input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" max="{{ today()->subDay()->toDateString() }}"></label>
            <label>Account type<select name="role" required data-registration-role><option value="Patient" @selected(old('role', 'Patient') === 'Patient')>Patient</option><option value="Family Member" @selected(old('role') === 'Family Member')>Family Member</option><option value="Caregiver" @selected(old('role') === 'Caregiver')>Caregiver</option></select></label>
        </div>
        <fieldset data-patient-fields><legend>Patient details</legend><div class="form-grid">
            <label>Admission date<input type="date" name="admission_date" value="{{ old('admission_date') }}" data-required-for-patient></label>
            <label>Emergency contact<input name="emergency_contact_name" value="{{ old('emergency_contact_name') }}" maxlength="120" data-required-for-patient></label>
            <label>Relationship<input name="emergency_contact_relationship" value="{{ old('emergency_contact_relationship') }}" maxlength="60"></label>
            <label>Emergency contact phone<input name="emergency_contact_phone" value="{{ old('emergency_contact_phone') }}" maxlength="25" data-required-for-patient></label>
        </div></fieldset>
        <fieldset data-family-fields hidden><legend>Family access</legend><div class="form-grid">
            <label>Patient ID<input type="number" name="patient_id" value="{{ old('patient_id') }}" min="1" data-required-for-family></label>
            <label>Invitation code<input name="invitation_code" value="{{ old('invitation_code') }}" autocomplete="off" data-required-for-family></label>
        </div><p>Ask an Admin or Supervisor to issue a one-time invitation for the patient.</p></fieldset>
        <div class="form-grid"><label>Password<input type="password" name="password" required minlength="8" autocomplete="new-password"></label><label>Confirm password<input type="password" name="password_confirmation" required autocomplete="new-password"></label></div>
        <div class="hero-actions"><button class="button" type="submit">Submit request</button><a class="button button-outline" href="{{ route('login') }}">Cancel</a></div>
    </form>
</section>
@endsection
