@extends('layouts.app')
@section('title', 'Sign in | Everwell')
@section('content')
<section class="auth-card panel">
    <p class="eyebrow">Welcome back</p><h1>Sign in to Everwell</h1>
    <p>Use your approved account to view your care workspace.</p>
    <form method="post" action="{{ route('login.submit') }}" class="stacked-form">
        @csrf
        <label>Email address<input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus></label>
        <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
        <button class="button" type="submit">Sign in</button>
    </form>
    <p>New to Everwell? <a href="{{ route('register') }}">Request an account</a></p>
</section>
@endsection
