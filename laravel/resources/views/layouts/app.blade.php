<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#8FAF9B">
    <title>@yield('title', 'Everwell Senior Care')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark"><img src="{{ asset('images/everwell-logo.png') }}" alt=""></span>
            <span class="brand-name">Everwell <span>Senior Care</span></span>
        </a>
        <button class="menu-toggle" type="button" data-menu-toggle aria-controls="site-menu" aria-expanded="false" aria-label="Open navigation">Menu</button>
        <nav class="header-navigation" aria-label="Main navigation">@include('layouts.navigation')</nav>
    </header>
    <div class="menu-scrim" data-menu-scrim></div>
    <aside class="menu-panel" id="site-menu" aria-label="Mobile navigation" aria-hidden="true" hidden>
        <button class="menu-close" type="button" data-menu-close>Close menu</button>
        @include('layouts.navigation')
    </aside>

    <main class="main-content">
        @if(session('status')) <div class="alert" role="status">{{ session('status') }}</div> @endif
        @if($errors->any())
            <div class="alert alert-error" role="alert"><strong>Please review the following:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        @yield('content')
    </main>
    <footer class="site-footer"><span>Everwell Senior Care</span><span>Compassionate care, thoughtfully coordinated.</span></footer>
</body>
</html>
