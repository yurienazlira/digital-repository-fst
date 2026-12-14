{{-- ============================================================
     DATA PENGGUNA DAN NAVIGASI
     ============================================================ --}}

@php
    $user = auth()->user();
    $userRole = $user?->role;

    $dashboardUrl = match ($userRole) {
        'admin' => route('admin.dashboard'),
        'dosen' => route('dosen.dashboard'),
        'mahasiswa' => route('mahasiswa.dashboard'),
        default => route('dashboard'),
    };

    $uploadUrl = $userRole === 'admin'
        ? route('documents.index')
        : route('documents.create');

    $uploadLabel = $userRole === 'admin'
        ? __('ui.nav.manage_documents')
        : __('ui.nav.upload_work');

    $showUploadAction = in_array($userRole, ['admin', 'dosen', 'mahasiswa'], true);

    $currentLocale = app()->getLocale();
@endphp


{{-- ============================================================
     TOP BAR
     ============================================================ --}}

<div class="topbar">
    <div class="container">

        <div class="topbar-left">
            <span>{{ __('ui.common.university') }}</span>

            <span class="topbar-sep"></span>

            <a href="https://uinjkt.ac.id"
               target="_blank"
               rel="noopener">
                {{ __('ui.nav.portal') }}
            </a>

            <a href="https://fst.uinjkt.ac.id"
               target="_blank"
               rel="noopener">
                {{ __('ui.nav.website') }}
            </a>
        </div>

        <div class="topbar-right">

            <div class="lang-switcher" role="group" aria-label="{{ __('ui.nav.language') }}">
                <form method="POST" action="{{ route('locale.update', 'id') }}">
                    @csrf
                    <button type="submit" class="lang-btn {{ $currentLocale === 'id' ? 'is-active' : '' }}" @if($currentLocale === 'id') aria-current="true" @endif>ID</button>
                </form>
                <span class="lang-sep">|</span>
                <form method="POST" action="{{ route('locale.update', 'en') }}">
                    @csrf
                    <button type="submit" class="lang-btn {{ $currentLocale === 'en' ? 'is-active' : '' }}" @if($currentLocale === 'en') aria-current="true" @endif>EN</button>
                </form>
            </div>

            <span class="topbar-sep"></span>

            <a href="mailto:fst@uinjkt.ac.id">
                fst@uinjkt.ac.id
            </a>

            <span class="topbar-sep"></span>

            <a href="tel:+62217493606">
                (021) 7493606
            </a>

        </div>

    </div>
</div>


{{-- ============================================================
     NAVBAR UTAMA
     ============================================================ --}}

<nav class="navbar" id="main-navbar">

    <div class="container">

        <div class="navbar-inner">

            {{-- BRAND / LOGO --}}

            <a href="{{ route('home') }}" class="navbar-brand">

                <div class="navbar-logo-wrap">

                    @if(file_exists(public_path('images/logo-uin.png')))

                        <img
                            src="{{ asset('images/logo-uin.png') }}"
                            alt="Logo UIN Jakarta"
                            width="52"
                            height="52"
                        >

                    @else

                        <svg
                            class="logo-placeholder"
                            viewBox="0 0 52 52"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <circle
                                cx="26"
                                cy="26"
                                r="25"
                                fill="#1A2E5A"
                                stroke="#C9A227"
                                stroke-width="2"
                            />

                            <rect
                                x="14"
                                y="17"
                                width="11"
                                height="17"
                                rx="1.5"
                                fill="#C9A227"
                            />

                            <rect
                                x="27"
                                y="17"
                                width="11"
                                height="17"
                                rx="1.5"
                                fill="#fff"
                            />

                            <line
                                x1="26"
                                y1="17"
                                x2="26"
                                y2="34"
                                stroke="#C9A227"
                                stroke-width="1.5"
                            />

                            <polygon
                                points="26,10 27.2,13.5 30.9,13.5 27.9,15.6 29,19 26,16.8 23,19 24.1,15.6 21.1,13.5 24.8,13.5"
                                fill="#C9A227"
                            />

                            <rect
                                x="16"
                                y="36"
                                width="20"
                                height="2.5"
                                rx="1"
                                fill="#C9A227"
                                opacity=".6"
                            />

                        </svg>

                    @endif

                </div>

                <div class="brand-divider"></div>

                <div class="brand-text-wrap">

                    <div class="brand-name">
                        <span class="brand-accent">
                            {{ __('ui.common.app_name') }}
                        </span>
                    </div>

                    <div class="brand-sub">
                        FST UIN Syarif Hidayatullah Jakarta
                    </div>

                </div>

            </a>


            {{-- ====================================================
                 MENU DESKTOP
                 ==================================================== --}}

            <nav class="navbar-nav">

                {{-- BERANDA --}}

                <div class="nav-item">

                    <a
                        href="{{ route('home') }}"
                        class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                    >
                        {{ __('ui.nav.home') }}
                    </a>

                </div>


                {{-- KOLEKSI --}}

                <div class="nav-item">

                    <a href="{{ route('repository.categories') }}"
                       class="nav-link {{ request()->routeIs('repository.categories', 'repository.category') ? 'active' : '' }}">
                        {{ __('ui.nav.collections') }}
                        <span class="nav-caret">▾</span>
                    </a>

                    <div class="nav-dropdown">

                        <a href="{{ route('repository.categories') }}">
                            {{ __('ui.nav.all_collections') }}
                        </a>

                        @foreach ($navCategories as $navCategory)
                            <a href="{{ route('repository.category', $navCategory) }}">
                                {{ $navCategory->nama }}
                            </a>
                        @endforeach

                        <a href="{{ route('repository.program-studi.index') }}">
                            {{ __('ui.common.program_studi') }}
                        </a>

                    </div>

                </div>


                {{-- STATISTIK --}}

                <div class="nav-item">

                    <a href="{{ route('repository.statistics') }}"
                       class="nav-link {{ request()->routeIs('repository.statistics') ? 'active' : '' }}">
                        {{ __('ui.nav.statistics') }}
                    </a>

                </div>


                {{-- TENTANG --}}

                <div class="nav-item">

                    <a href="{{ route('repository.about') }}"
                       class="nav-link {{ request()->routeIs('repository.about') ? 'active' : '' }}">
                        {{ __('ui.nav.about') }}
                    </a>

                </div>

            </nav>


            {{-- ====================================================
                 TOMBOL AKSI DESKTOP
                 ==================================================== --}}

            <div class="navbar-actions">

                @guest

                    <a
                        href="{{ route('login') }}"
                        class="btn-login"
                    >
                        {{ __('ui.nav.login') }}
                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="btn-upload"
                    >
                        {{ __('ui.nav.register') }}
                    </a>

                @else

                    <a
                        href="{{ $dashboardUrl }}"
                        class="btn-login"
                    >
                        {{ __('ui.nav.dashboard') }}
                    </a>

                    @if ($showUploadAction)
                        <a
                            href="{{ $uploadUrl }}"
                            class="btn-upload"
                        >
                            {{ $uploadLabel }}
                        </a>
                    @endif

                @endguest

            </div>


            {{-- HAMBURGER MOBILE --}}

            <button
                class="hamburger"
                id="hamburger-btn"
                type="button"
                aria-label="Buka menu"
                aria-expanded="false"
                aria-controls="mobile-nav"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>

        </div>

    </div>


    {{-- ========================================================
         MOBILE NAVIGATION
         ======================================================== --}}

    <div class="mobile-nav" id="mobile-nav">

        <div class="mobile-nav-inner">

            <a
                href="{{ route('home') }}"
                class="mobile-nav-link"
            >
                {{ __('ui.nav.home') }}
            </a>


            {{-- KOLEKSI MOBILE --}}

            <a href="{{ route('repository.categories') }}" class="mobile-nav-link">
                {{ __('ui.nav.all_collections') }}
            </a>

            @foreach ($navCategories as $navCategory)
                <a href="{{ route('repository.category', $navCategory) }}" class="mobile-nav-link">
                    {{ $navCategory->nama }}
                </a>
            @endforeach


            {{-- MENU LAINNYA --}}

            <a href="{{ route('repository.program-studi.index') }}" class="mobile-nav-link">
                {{ __('ui.common.program_studi') }}
            </a>

            <a href="{{ route('repository.statistics') }}" class="mobile-nav-link">
                {{ __('ui.nav.statistics') }}
            </a>

            <a href="{{ route('repository.about') }}" class="mobile-nav-link">
                {{ __('ui.nav.about') }}
            </a>

            <a href="{{ route('repository.guide') }}" class="mobile-nav-link">
                {{ __('ui.nav.guide') }}
            </a>


            {{-- BAHASA --}}

            <div class="mobile-lang-switcher" role="group" aria-label="{{ __('ui.nav.language') }}">
                <span class="mobile-lang-label">{{ __('ui.nav.language') }}:</span>
                <form method="POST" action="{{ route('locale.update', 'id') }}">
                    @csrf
                    <button type="submit" class="lang-btn {{ $currentLocale === 'id' ? 'is-active' : '' }}" @if($currentLocale === 'id') aria-current="true" @endif>ID</button>
                </form>
                <span class="lang-sep">|</span>
                <form method="POST" action="{{ route('locale.update', 'en') }}">
                    @csrf
                    <button type="submit" class="lang-btn {{ $currentLocale === 'en' ? 'is-active' : '' }}" @if($currentLocale === 'en') aria-current="true" @endif>EN</button>
                </form>
            </div>


            {{-- TOMBOL MOBILE --}}

            <div class="mobile-nav-actions">

                @guest

                    <a
                        href="{{ route('login') }}"
                        class="btn-login"
                    >
                        {{ __('ui.nav.login') }}
                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="btn-upload"
                    >
                        {{ __('ui.nav.register') }}
                    </a>

                @else

                    <a
                        href="{{ $dashboardUrl }}"
                        class="btn-login"
                    >
                        {{ __('ui.nav.dashboard') }}
                    </a>

                    @if ($showUploadAction)
                        <a
                            href="{{ $uploadUrl }}"
                            class="btn-upload"
                        >
                            {{ $uploadLabel }}
                        </a>
                    @endif

                @endguest

            </div>

        </div>

    </div>

</nav>
