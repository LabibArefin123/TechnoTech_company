
@extends('frontend.layouts.shared')

@section('title', 'Secure Login | TechnoTech Engineering Ltd')

@section('auth-right-panel')
    @include('auth.custom_login_page.right')
@endsection

@section('auth-switch')
    {{-- Enables the shared company-information panel switcher --}}
@endsection

@section('auth-extra')
    @include('auth.custom_login_page.modal.problem')
@endsection