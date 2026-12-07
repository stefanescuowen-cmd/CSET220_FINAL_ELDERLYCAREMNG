@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="page-heading"><div><p class="eyebrow">Your Everwell workspace</p><h1>Welcome, {{ $user->first_name }}</h1><p>{{ $role }} account</p></div></div>
@if(in_array($role, ['Admin','Supervisor']))
<div class="card-grid"><article class="stat-card"><p class="eyebrow">Residents</p><h2>{{ $counts['patients'] }}</h2><p>Registered patients</p></article><article class="stat-card"><p class="eyebrow">Today</p><h2>{{ $counts['appointments'] }}</h2><p>Appointments</p></article><article class="stat-card"><p class="eyebrow">Review</p><h2>{{ $counts['pending'] }}</h2><p>Accounts awaiting approval</p></article></div>
@endif
@if($role === 'Patient' || $role === 'Family Member') <p><a href="{{ route('my-care') }}">View care information</a></p> @endif
@if($role === 'Admin')
<section class="panel"><h2>Generate this month's invoice</h2><p>Invoices include completed care, completed appointments, and active medications. Repeated updates do not create duplicate invoices for the same patient and month.</p><form method="post" action="{{ route('billing.generate') }}" class="filter-form">@csrf<label>Patient ID<input type="number" name="patient_id" required min="1"></label><button class="button" type="submit">Update invoice</button></form></section>
@endif
@if($role === 'Admin' || $role === 'Supervisor') <p><a href="{{ route('reports.activities') }}">Review activity report</a></p> @endif
@endsection
