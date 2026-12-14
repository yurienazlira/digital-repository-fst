@php
    /*
    | Foto gedung dideteksi otomatis dari public/images.
    | Nama yang dikenali: gedung-*, rektorat-*, uin-jakarta*, uin-rektorat*, uin-gedung*.
    | Jika ada beberapa file, foto yang paling baru diubah yang dipakai.
    */
    $photoPrefixes = ['gedung-', 'rektorat-', 'uin-jakarta', 'uin-rektorat', 'uin-gedung'];
    $photoFiles = [];

    foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
        foreach (glob(public_path("images/*.{$extension}")) ?: [] as $file) {
            $name = strtolower(basename($file));

            foreach ($photoPrefixes as $prefix) {
                if (str_starts_with($name, $prefix)) {
                    $photoFiles[basename($file)] = filemtime($file) ?: 0;
                    break;
                }
            }
        }
    }

    $buildingPhoto = null;

    if ($photoFiles !== []) {
        arsort($photoFiles);
        $buildingPhoto = 'images/' . array_key_first($photoFiles);
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ __('ui.footer.description') }}">
    <meta name="theme-color" content="#0F1E3D">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', __('ui.auth.login_page_title'))</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    @if ($buildingPhoto)
        <link rel="preload" as="image" href="{{ asset($buildingPhoto) }}">
    @endif

    {{-- Stylesheet utama + komponen auth --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    @stack('styles')
</head>
<body class="auth-page">
    <main class="auth-layout">
        {{-- Panel visual: foto gedung UIN dengan overlay navy --}}
        <aside class="auth-visual">
            <div
                class="auth-visual-photo {{ $buildingPhoto ? '' : 'is-empty' }}"
                role="img"
                aria-label="Gedung utama UIN Syarif Hidayatullah Jakarta"
                @if ($buildingPhoto) style="--auth-photo: url('{{ asset($buildingPhoto) }}')" @endif
            ></div>
            <div class="auth-visual-arch" aria-hidden="true"></div>
            <div class="auth-visual-shade" aria-hidden="true"></div>

            <div class="auth-visual-inner">
                <a href="{{ route('home') }}" class="auth-brand" aria-label="{{ __('ui.auth.back_home') }}">
                    @if (file_exists(public_path('images/logo-uin.png')))
                        <span class="auth-brand-mark">
                            <img src="{{ asset('images/logo-uin.png') }}" alt="" width="32" height="32">
                        </span>
                    @endif
                    <span class="auth-brand-text">
                        <span class="auth-brand-name">{{ __('ui.common.app_name') }}</span>
                        <span class="auth-brand-sub">FST UIN Syarif Hidayatullah</span>
                    </span>
                </a>

                <div class="auth-visual-copy">
                    <span class="auth-visual-eyebrow">{{ __('ui.auth.visual_eyebrow') }}</span>
                    <h2 class="auth-visual-title">{{ __('ui.auth.visual_title') }}</h2>
                    <p class="auth-visual-desc">
                        {{ __('ui.auth.visual_description') }}
                    </p>
                </div>

                <div class="auth-visual-footer">
                    <ul class="auth-visual-tags" aria-label="{{ __('ui.nav.collections') }}">
                        <li>{{ __('ui.auth.thesis') }}</li>
                        <li>{{ __('ui.auth.thesis_master') }}</li>
                        <li>{{ __('ui.auth.dissertation') }}</li>
                        <li>{{ __('ui.auth.article') }}</li>
                    </ul>
                    <span class="auth-visual-location">{{ __('ui.auth.visual_location') }}</span>
                </div>
            </div>
        </aside>

        {{-- Panel form --}}
        <section class="auth-panel">
            <div class="auth-panel-inner">
                @yield('content')

                <p class="auth-copyright">
                    &copy; {{ date('Y') }} Digital Repository &middot; FST UIN Syarif Hidayatullah Jakarta
                </p>
            </div>
        </section>
    </main>

    @stack('scripts')
</body>
</html>
