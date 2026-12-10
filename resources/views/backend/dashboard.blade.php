@extends('adminlte::page')

@section('title', 'Techno-Tech Dashboard')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/dashboard/dashboard_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/dashboard/dashboard_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/dashboard/dashboard_stats.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/dashboard/dashboard_cards.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/dashboard/dashboard_animations.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/dashboard/dashboard_resp.css') }}">
@stop

@section('content_header')
    <div class="dashboard-page-heading">
        <div>
            <span class="dashboard-heading-label">
                <i class="bi bi-grid-1x2-fill"></i>
                ADMINISTRATION
            </span>
            <h1>Dashboard Overview</h1>
            <p>Manage your engineering business from one place.</p>
        </div>

        <div class="dashboard-date">
            <div class="dashboard-date-icon">
                <i class="bi bi-calendar3"></i>
            </div>
            <div>
                <span id="dashboardCurrentDate">Loading date...</span>
                <strong id="dashboardCurrentTime">--:--:--</strong>
            </div>
        </div>
    </div>
@stop

@section('content')

    <div class="dashboard-wrapper">
        {{-- Welcome Header --}}
        <section class="dashboard-welcome">
            <div class="dashboard-welcome-content">
                <div class="dashboard-welcome-badge">
                    <span class="dashboard-status-dot"></span>
                    MANAGEMENT PORTAL
                </div>

                <h2>
                    Welcome back to
                    <span>Techno-Tech Engineering Ltd.</span>
                </h2>

                <p>
                    Your central workspace for managing projects,
                    monitoring progress and overseeing engineering operations.
                </p>

                <div class="dashboard-welcome-meta">
                    <div>
                        <i class="bi bi-shield-check"></i>
                        Secure Administration
                    </div>
                    <div>
                        <i class="bi bi-buildings"></i>
                        Engineering Management
                    </div>
                </div>
            </div>

            <div class="dashboard-welcome-decoration">
                <div class="dashboard-decoration-circle circle-one"></div>
                <div class="dashboard-decoration-circle circle-two"></div>
                <i class="bi bi-buildings dashboard-building-icon"></i>

                <div class="dashboard-decoration-label">
                    <span>ENGINEERING</span>
                    <strong>BUILDING THE FUTURE</strong>
                </div>
            </div>
        </section>

        {{-- Section Heading --}}
        <div class="dashboard-section-heading">
            <div>
                <span class="dashboard-section-subtitle">BUSINESS PERFORMANCE</span>
                <h3>Overview & Statistics</h3>
                <p>A quick overview of your engineering projects.</p>
            </div>

            <div class="dashboard-live-indicator">
                <span></span>
                Live Overview
            </div>
        </div>

        {{-- Statistics --}}
        <div class="row dashboard-stat-row">
            <div class="col-xl-3 col-md-6 col-12">
                <a href="{{ route('project_sections.index') }}" class="dashboard-stat-card dashboard-stat-green">
                    <div class="dashboard-stat-top">
                        <div class="dashboard-stat-icon">
                            <i class="bi bi-buildings"></i>
                        </div>

                        <span class="dashboard-stat-label">
                            PROJECT PORTFOLIO
                        </span>
                    </div>

                    <div class="dashboard-stat-content">
                        <span class="dashboard-stat-title">
                            Total Active Projects
                        </span>

                        <h2 class="dashboard-counter" data-count="{{ $totalActiveProject }}">
                            {{ $totalActiveProject }}
                        </h2>

                        <div class="dashboard-stat-footer">
                            <span>View project details</span>
                            <i class="bi bi-arrow-up-right"></i>
                        </div>
                    </div>

                    <i class="bi bi-buildings dashboard-stat-watermark"></i>
                </a>
            </div>
        </div>

        {{-- Bottom Information --}}
        <section class="dashboard-bottom-panel">
            <div class="dashboard-bottom-icon">
                <i class="bi bi-lightbulb"></i>
            </div>

            <div class="dashboard-bottom-content">
                <h4>Engineering Excellence Starts Here</h4>
                <p>
                    Keep your projects organized, maintain operational visibility
                    and manage your business efficiently through your administration panel.
                </p>
            </div>

            <div class="dashboard-bottom-decoration">
                <i class="bi bi-buildings"></i>
            </div>
        </section>
    </div>
@stop

@section('js')
    <script src="{{ asset('js/backend/dashboard/dashboard_clock.js') }}"></script>
    <script src="{{ asset('js/backend/dashboard/dashboard_cards.js') }}"></script>
    <script src="{{ asset('js/backend/dashboard/dashboard_animations.js') }}"></script>
    <script src="{{ asset('js/backend/dashboard/dashboard.js') }}"></script>
@stop
