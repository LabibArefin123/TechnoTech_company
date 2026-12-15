{{-- resources/views/setting_management/setting/timeout.blade.php --}}

@extends('adminlte::page')

@section('title', 'Session Timeout / Auto Logout')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/timeout_page/timeout_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/timeout_page/timeout_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/timeout_page/timeout_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/timeout_page/timeout_controls.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/timeout_page/timeout_resp.css') }}">
@stop

@section('content')
    @include('backend.setting_management.setting_menu.partial_pages.timeout_page.header_part')
    <div class="timeout-page">
        {{-- Notifications --}}
        @if (session('success'))
            <div class="timeout-alert timeout-alert-success">
                <div class="timeout-alert-icon">
                    <i class="fas fa-check"></i>
                </div>
                <div>
                    <strong>Settings Updated</strong>
                    <p>{{ session('success') }}</p>
                </div>
                <button type="button" class="timeout-alert-close" data-dismiss="alert" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="timeout-alert timeout-alert-error">
                <div class="timeout-alert-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <strong>Something Went Wrong</strong>
                    <p>{{ session('error') }}</p>
                </div>
                <button type="button" class="timeout-alert-close" data-dismiss="alert" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="timeout-alert timeout-alert-error">
                <div class="timeout-alert-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div>
                    <strong>Please check your selection</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Intro Panel --}}
        @include('backend.setting_management.setting_menu.partial_pages.timeout_page.part_1')

        {{-- Main Content --}}
        <div class="timeout-content-grid">
            @include('backend.setting_management.setting_menu.partial_pages.timeout_page.part_2_a')
            {{-- Sidebar --}}
            @include('backend.setting_management.setting_menu.partial_pages.timeout_page.part_2_b')
        </div>

        <div class="timeout-page-footer">
            <span><i class="fas fa-shield-alt"></i> Session Security Management</span>
            <span>Settings are applied according to your application's session configuration.</span>
        </div>
    </div>
@stop
