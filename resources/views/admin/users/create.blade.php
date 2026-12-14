@extends('layouts.panel')

@section('title', __('ui.users.create_title').' — Digital Repository FST UIN Jakarta')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/users.css') }}">
@endpush

@section('content')
    <section class="panel-hero panel-hero-admin">
        <div class="panel-hero-copy">
            <span class="panel-eyebrow">{{ __('ui.users.role') }}</span>
            <h1>{{ __('ui.users.create_title') }}</h1>
            <p>{{ __('ui.users.create_description') }}</p>
        </div>
        <div class="panel-hero-icon" aria-hidden="true">➕</div>
    </section>

    @include('partials.alerts')

    <div class="user-page-head">
        <a href="{{ route('admin.users.index') }}" class="user-back">‹ {{ __('ui.users.back_list') }}</a>
    </div>

    @include('admin.users._form')
@endsection
