@extends('layouts.app')
@section('title', 'Everwell Senior Care | Welcome')
@section('content')
<section class="hero-panel">
    <div class="hero-content">
        <p class="eyebrow">Care that feels like home</p>
        <h1>Thoughtful support for every day.</h1>
        <p>Everwell brings residents, families, caregivers, and clinicians together around coordinated, personal care.</p>
        <div class="hero-actions"><a class="button" href="{{ route('register') }}">Request an account</a><a class="button button-secondary" href="{{ route('login') }}">Sign in</a></div>
    </div>
    <img class="hero-image" src="{{ asset('images/care-hero.avif') }}" alt="A caregiver sharing a warm moment with an older adult">
</section>
<section class="section-block">
    <div class="page-heading"><div><p class="eyebrow">A connected care team</p><h2>Care, coordinated with kindness</h2><p>Clear schedules and shared updates help everyone stay informed.</p></div></div>
    <div class="card-grid">
        <article class="panel"><h3>Daily support</h3><p>Care teams can follow assigned routines and record completed activities.</p></article>
        <article class="panel"><h3>Family connection</h3><p>Approved family members can keep up with care plans and scheduled visits.</p></article>
        <article class="panel"><h3>Clinical oversight</h3><p>Appointments and doctor-approved prescriptions stay connected to each resident's care.</p></article>
    </div>
</section>
<section class="image-banner"><img src="{{ asset('images/community.jpg') }}" alt="A welcoming senior care community"><div><p class="eyebrow">Everwell Senior Care</p><h2>Support for residents. Confidence for families.</h2></div></section>
@endsection
