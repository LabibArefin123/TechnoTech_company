@extends('adminlte::master')

@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')
@inject('preloaderHelper', 'JeroenNoten\LaravelAdminLte\Helpers\PreloaderHelper')
<link rel="icon" type="image/png" href="{{ asset('uploads/images/icon.png') }}">

<link rel="stylesheet" href="{{ asset('css/backend/global_layout/custom_navbar.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/backend-layout.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/backend-color.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/global_components.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/global_datatable.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/global_search.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/global_animations.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/skeleton_loader.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/theme_system.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/footer.css') }}">
{{-- Start of Image Modal CSS --}}
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/image_modal/image_modal_base.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/image_modal/image_modal_content.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/image_modal/image_modal_resp.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/image_modal/image_modal_info.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/image_modal/image_modal_animation.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/image_modal/image_modal_toolbar.css') }}">
{{-- End of Image Modal CSS --}}
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/delete_modal/delete_modal_base.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/delete_modal/delete_modal_header.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/delete_modal/delete_modal_body.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/global_layout/delete_modal/delete_modal_actions.css') }}">

<link rel="stylesheet" href="{{ asset('css/frontend/custom_layout/developer_timer/timer_remain_base.css') }}">
<link rel="stylesheet" href="{{ asset('css/frontend/custom_layout/developer_timer/timer_remain_header.css') }}">
<link rel="stylesheet" href="{{ asset('css/frontend/custom_layout/developer_timer/timer_remain_countdown.css') }}">
<link rel="stylesheet" href="{{ asset('css/frontend/custom_layout/developer_timer/timer_remain_footer.css') }}">
<link rel="stylesheet" href="{{ asset('css/frontend/custom_layout/developer_timer/timer_remain_responsive.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

{{-- @section('classes_body', $layoutHelper->makeBodyClasses()) --}}
@php
    $activeTheme = session('theme_mode', 'light');
    $allowedThemes = ['light', 'dark', 'ocean', 'lavender', 'mint'];

    if (!in_array($activeTheme, $allowedThemes, true)) {
        $activeTheme = 'light';
    }

    $bodyClasses = $layoutHelper->makeBodyClasses() . ' app-theme-' . $activeTheme;
@endphp

@section('classes_body', $bodyClasses)

@section('body_data', $layoutHelper->makeBodyData())

@section('body')
    <div class="wrapper">
        <div id="adminSkeleton">
            @include('backend.skeleton.adminlte_skeleton')
        </div>
        @include('backend.global_modal.confirm')
        @include('backend.global_modal.delete_confirm_modal')
        {{-- Preloader --}}
        @if ($preloaderHelper->isPreloaderEnabled())
            @include('adminlte::partials.common.preloader')
        @endif

        {{-- Top Navbar --}}
        @if ($layoutHelper->isLayoutTopnavEnabled())
            @include('adminlte::partials.navbar.navbar-layout-topnav')
        @else
            @include('adminlte::partials.navbar.navbar')
        @endif

        {{-- Sidebar --}}
        @unless ($layoutHelper->isLayoutTopnavEnabled())
            @include('adminlte::partials.sidebar.left-sidebar')
        @endunless

        {{-- Content --}}
        @empty($iFrameEnabled)
            @include('adminlte::partials.cwrapper.cwrapper-default')
        @else
            @include('adminlte::partials.cwrapper.cwrapper-iframe')
        @endempty

        {{-- Footer --}}
        @include('frontend.layouts.footer')
        @include('frontend.components.timer_remaining_modal')
        @include('backend.global_modal.image_modal')
        @hasSection('footer')
            @yield('footer')
        @endif

        {{-- Right Sidebar --}}
        @if ($layoutHelper->isRightSidebarEnabled())
            @include('adminlte::partials.sidebar.right-sidebar')
        @endif
    </div>
@stop

@section('adminlte_js')
    @stack('js')
    @yield('js')
    <script>
        // Global Search URL
        window.globalSearchUrl = "{{ route('global.search') }}";

        // Notifications
        window.appNotifications = {
            success: @json(session('success')),
            error: @json(session('error')),
            warning: @json(session('warning')),
            info: @json(session('info')),
            login_success: @json(session('login_success')), // For login welcome alert
        };
    </script>
    <script src="{{ asset('js/backend/page/global_search.js') }}"></script>
    <script src="{{ asset('js/backend/page/delete_confirm.js') }}"></script>
    <script src="{{ asset('js/backend/page/login_logout.js') }}"></script>
    <script src="{{ asset('js/backend/page/notification.js') }}"></script>
    <script src="{{ asset('js/backend/page/confirm_leave.js') }}"></script>
    <script src="{{ asset('js/backend/page/skeleton_load.js') }}"></script>
    <script src="{{ asset('js/backend/page/draft.js') }}"></script>

    <script src="{{ asset('js/backend/global_functions/image_modal/image_modal.js') }}"></script>
    <script src="{{ asset('js/backend/global_functions/image_modal/image_modal_info.js') }}"></script>
    <script src="{{ asset('js/backend/global_functions/image_modal/image_modal_load.js') }}"></script>

    <script src="{{ asset('js/backend/developer_timer/timer_remain_format.js') }}"></script>
    <script src="{{ asset('js/backend/developer_timer/timer_remain_template.js') }}"></script>
    <script src="{{ asset('js/backend/developer_timer/timer_remain_countdown.js') }}"></script>
    <script src="{{ asset('js/backend/developer_timer/timer_remain_init.js') }}"></script>
    <!-- start of jquery and bootstrap table -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- end of jquery and bootstrap table -->
    <script>
        $(document).ready(function() {
            $('#dataTables').DataTable();
        });
    </script>
@section('plugins.Datatables', true)
@stop
