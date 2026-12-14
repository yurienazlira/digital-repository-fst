@extends('layouts.app')

@section('title', __('ui.guide.title').' — Digital Repository FST UIN Jakarta')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/repository.css') }}">
@endpush

@section('content')

<section class="repo-hero">
    <div class="container">
        <nav class="repo-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <span>{{ __('ui.nav.guide') }}</span>
        </nav>

        <h1>{{ __('ui.guide.title') }}</h1>

        <p>{{ __('ui.guide.description') }}</p>
    </div>
</section>

<section class="repo-page">
    <div class="container">
        <div class="repo-two-column">

            <div class="repo-panel">
                <h2 class="repo-panel-title">{{ __('ui.guide.steps_title') }}</h2>

                <ol class="repo-steps">
                    <li>
                        <strong>{{ __('ui.guide.step_1_title') }}</strong>
                        <span>{{ __('ui.guide.step_1_description') }}</span>
                    </li>
                    <li>
                        <strong>{{ __('ui.guide.step_2_title') }}</strong>
                        <span>{{ __('ui.guide.step_2_description') }}</span>
                    </li>
                    <li>
                        <strong>{{ __('ui.guide.step_3_title') }}</strong>
                        <span>{{ __('ui.guide.step_3_description') }}</span>
                    </li>
                    <li>
                        <strong>{{ __('ui.guide.step_4_title') }}</strong>
                        <span>{{ __('ui.guide.step_4_description') }}</span>
                    </li>
                    <li>
                        <strong>{{ __('ui.guide.step_5_title') }}</strong>
                        <span>{{ __('ui.guide.step_5_description') }}</span>
                    </li>
                    <li>
                        <strong>{{ __('ui.guide.step_6_title') }}</strong>
                        <span>{{ __('ui.guide.step_6_description') }}</span>
                    </li>
                </ol>
            </div>

            <div class="repo-panel">
                <h2 class="repo-panel-title">{{ __('ui.guide.file_rules_title') }}</h2>

                <ul class="repo-list">
                    <li>{{ __('ui.guide.rule_1') }}</li>
                    <li>{{ __('ui.guide.rule_2') }}</li>
                    <li>{{ __('ui.guide.rule_3') }}</li>
                    <li>{{ __('ui.guide.rule_4') }}</li>
                    <li>{{ __('ui.guide.rule_5') }}</li>
                </ul>

                <h2 class="repo-panel-title" style="margin-top:1.75rem;">{{ __('ui.guide.access_title') }}</h2>

                <ul class="repo-list">
                    <li>{{ __('ui.guide.access_admin') }}</li>
                    <li>{{ __('ui.guide.access_lecturer') }}</li>
                    <li>{{ __('ui.guide.access_student') }}</li>
                    <li>{{ __('ui.guide.access_public') }}</li>
                </ul>

                <div class="repo-center-action" style="margin-top:1.75rem;">
                    @auth
                        @can('create', \App\Models\Document::class)
                            <a href="{{ route('documents.create') }}" class="repo-btn repo-btn-primary">
                                {{ __('ui.guide.upload_now') }}
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="repo-btn repo-btn-primary">
                                {{ __('ui.guide.open_dashboard') }}
                            </a>
                        @endcan
                    @else
                        <a href="{{ route('login') }}" class="repo-btn repo-btn-primary">
                            {{ __('ui.guide.login_to_upload') }}
                        </a>
                    @endauth
                </div>
            </div>

        </div>

        <div class="repo-two-column" style="margin-top:24px;">
            <div class="repo-panel">
                <h2 class="repo-panel-title">{{ __('ui.guide.categories_title') }}</h2>

                <div class="repo-tags">
                    @foreach ($categories as $category)
                        <a href="{{ route('repository.category', $category) }}" class="repo-tag">
                            {{ $category->nama }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="repo-panel">
                <h2 class="repo-panel-title">{{ __('ui.guide.program_studis_title') }}</h2>

                <div class="repo-tags">
                    @foreach ($programStudis as $programStudi)
                        <a href="{{ route('repository.program-studi.show', $programStudi) }}" class="repo-tag">
                            {{ $programStudi->nama }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
