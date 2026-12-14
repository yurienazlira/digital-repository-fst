<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard Digital Repository Fakultas Sains dan Teknologi UIN Syarif Hidayatullah Jakarta">
    <meta name="theme-color" content="#1A2E5A">
    <title>@yield('title', 'Dashboard — Digital Repository FST UIN Jakarta')</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    {{-- Stylesheet utama + komponen panel --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/panel.css') }}">

    @stack('styles')
</head>
<body class="panel-page">
    @php
        $currentUser = auth()->user();
        $isDashboard = request()->routeIs('dashboard');
        $isAdminArea = request()->routeIs('admin.dashboard')
            || request()->routeIs('admin.documents.moderation.*');
        $isUsersArea = request()->routeIs('admin.users.*');
        $isDosenArea = request()->routeIs('dosen.*');
        $isMahasiswaArea = request()->routeIs('mahasiswa.*');
        $isDocumentsArea = request()->routeIs('documents.*');
        $canUseDocuments = $currentUser?->isAdmin()
            || $currentUser?->isDosen()
            || $currentUser?->isMahasiswa();
    @endphp

    <header class="panel-header">
        <div class="panel-header-inner">
            <a href="{{ route('home') }}" class="panel-brand">
                @if (file_exists(public_path('images/logo-uin.png')))
                    <img src="{{ asset('images/logo-uin.png') }}" alt="Logo UIN Jakarta" width="36" height="36">
                @endif
                <span class="panel-brand-text">
                    <span class="panel-brand-name">Digital Repository</span>
                    <span class="panel-brand-sub">FST UIN Jakarta</span>
                </span>
            </a>

            <nav class="panel-nav" aria-label="{{ __('ui.nav.main_navigation') }}">
                <a href="{{ route('dashboard') }}"
                   class="panel-nav-link {{ $isDashboard ? 'active' : '' }}"
                   @if ($isDashboard) aria-current="page" @endif>{{ __('ui.nav.dashboard') }}</a>
                <a href="{{ route('bookmarks.index') }}"
                   class="panel-nav-link {{ request()->routeIs('bookmarks.*') ? 'active' : '' }}"
                   @if (request()->routeIs('bookmarks.*')) aria-current="page" @endif>{{ __('ui.nav.favorites') }}</a>
                <a href="{{ route('history.index') }}"
                   class="panel-nav-link {{ request()->routeIs('history.*') ? 'active' : '' }}"
                   @if (request()->routeIs('history.*')) aria-current="page" @endif>{{ __('ui.nav.history') }}</a>

                @if ($currentUser?->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="panel-nav-link {{ $isAdminArea ? 'active' : '' }}"
                       @if ($isAdminArea) aria-current="page" @endif>Admin</a>

                    <a href="{{ route('admin.users.index') }}"
                       class="panel-nav-link {{ $isUsersArea ? 'active' : '' }}"
                       @if ($isUsersArea) aria-current="page" @endif>{{ __('ui.nav.users') }}</a>
                @elseif ($currentUser?->isDosen())
                    <a href="{{ route('dosen.dashboard') }}"
                       class="panel-nav-link {{ $isDosenArea ? 'active' : '' }}"
                       @if ($isDosenArea) aria-current="page" @endif>{{ __('ui.dashboard.lecturer_area') }}</a>
                @elseif ($currentUser?->isMahasiswa())
                    <a href="{{ route('mahasiswa.dashboard') }}"
                       class="panel-nav-link {{ $isMahasiswaArea ? 'active' : '' }}"
                       @if ($isMahasiswaArea) aria-current="page" @endif>{{ __('ui.dashboard.student_area') }}</a>
                @endif

                @if ($canUseDocuments)
                    <a href="{{ route('documents.index') }}"
                       class="panel-nav-link {{ $isDocumentsArea ? 'active' : '' }}"
                       @if ($isDocumentsArea) aria-current="page" @endif>{{ __('ui.common.documents') }}</a>
                @endif
            </nav>

            <div class="panel-user">
                <div class="panel-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($currentUser?->name ?? 'U', 0, 1)) }}</div>
                <div class="panel-user-info">
                    <span class="panel-user-name">{{ $currentUser?->name }}</span>
                    <span class="panel-user-role">{{ ucfirst($currentUser?->role ?? 'pengguna') }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="panel-logout-form">
                    @csrf
                    <button type="submit" class="btn-logout">{{ __('ui.nav.logout') }}</button>
                </form>
            </div>
        </div>
    </header>

    <main class="panel-main">
        @yield('content')
    </main>

    <footer class="panel-footer">
        <div class="panel-footer-inner">
            <span>&copy; {{ date('Y') }} Digital Repository FST UIN Jakarta</span>
            <a href="{{ route('home') }}">Beranda</a>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
