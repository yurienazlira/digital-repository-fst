@extends('layouts.app')

@section('title', __('ui.about.title').' — Digital Repository FST UIN Jakarta')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/repository.css') }}">
@endpush

@section('content')

<section class="repo-hero">
    <div class="container">
        <nav class="repo-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <span>{{ __('ui.nav.about') }}</span>
        </nav>

        <h1>{{ __('ui.about.title') }}</h1>

        <p>{{ __('ui.about.description') }}</p>
    </div>
</section>

<section class="repo-page">
    <div class="container">
        <div class="repo-two-column">

            <div class="repo-panel">
                <h2 class="repo-panel-title">{{ __('ui.about.purpose_title') }}</h2>

                <p class="repo-abstract">
                    {{ __('ui.about.purpose_text') }}
                </p>

                <ul class="repo-list">
                    <li>{{ __('ui.about.purpose_1') }}</li>
                    <li>{{ __('ui.about.purpose_2') }}</li>
                    <li>{{ __('ui.about.purpose_3') }}</li>
                    <li>{{ __('ui.about.purpose_4') }}</li>
                </ul>
            </div>

            <div class="repo-panel">
                <h2 class="repo-panel-title">{{ __('ui.about.numbers_title') }}</h2>

                <div class="repo-stat-grid repo-stat-grid--compact">
                    <div class="repo-stat-card">
                        <span>📄</span>
                        <strong>{{ number_format($stats['total_documents'], 0, ',', '.') }}</strong>
                        <small>{{ __('ui.about.documents') }}</small>
                    </div>

                    <div class="repo-stat-card">
                        <span>📂</span>
                        <strong>{{ number_format($stats['total_categories'], 0, ',', '.') }}</strong>
                        <small>{{ __('ui.about.categories') }}</small>
                    </div>

                    <div class="repo-stat-card">
                        <span>🏫</span>
                        <strong>{{ number_format($stats['total_program_studis'], 0, ',', '.') }}</strong>
                        <small>{{ __('ui.about.program_studis') }}</small>
                    </div>
                </div>
            </div>

        </div>

        <div class="repo-panel" style="margin-top:24px;">
            <h2 class="repo-panel-title">{{ __('ui.about.flow_title') }}</h2>

            <ol class="repo-steps">
                <li>
                    <strong>{{ __('ui.about.flow_1_title') }}</strong>
                    <span>{{ __('ui.about.flow_1_description') }}</span>
                </li>
                <li>
                    <strong>{{ __('ui.about.flow_2_title') }}</strong>
                    <span>{{ __('ui.about.flow_2_description') }}</span>
                </li>
                <li>
                    <strong>{{ __('ui.about.flow_3_title') }}</strong>
                    <span>{{ __('ui.about.flow_3_description') }}</span>
                </li>
            </ol>
        </div>

        <div class="repo-two-column" style="margin-top:24px;">
            <div class="repo-panel" id="privasi">
                <h2 class="repo-panel-title">{{ __('ui.about.privacy_title') }}</h2>

                <p class="repo-abstract">
                    {{ __('ui.about.privacy_text') }}
                </p>
            </div>

            <div class="repo-panel" id="syarat">
                <h2 class="repo-panel-title">{{ __('ui.about.terms_title') }}</h2>

                <p class="repo-abstract">
                    {{ __('ui.about.terms_text') }}
                </p>
            </div>
        </div>

        <div class="repo-panel" style="margin-top:24px;">
            <h2 class="repo-panel-title">{{ __('ui.about.contact_title') }}</h2>

            <p class="repo-abstract">
                {{ __('ui.common.faculty') }} UIN Syarif Hidayatullah Jakarta<br>
                {{ __('ui.about.address') }}<br>
                Email: <a href="mailto:repository.fst@uinjkt.ac.id">repository.fst@uinjkt.ac.id</a><br>
                Telepon: (021) 7493606
            </p>
        </div>
    </div>
</section>

@endsection
