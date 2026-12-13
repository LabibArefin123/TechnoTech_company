@extends('adminlte::page')

@section('title', 'Edit SEO Settings')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/seo_page/edit_page/edit_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/seo_page/edit_page/edit_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/seo_page/edit_page/edit_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/seo_page/edit_page/edit_resp.css') }}">
@endsection

@section('content')
    <div class="edit-container-fluid seo-page">
        {{-- SEO PAGE HEADER --}}
        @include('backend.seo_section.partial_pages.edit_page.header_part')

        {{-- EDIT CARD --}}
        <div class="card seo-card seo-edit-card">
            @include('backend.seo_section.partial_pages.edit_page.part_1_a')
            <div class="card-body">
                {{-- INFORMATION --}}
                @include('backend.seo_section.partial_pages.edit_page.part_1_b')

                <form action="{{ route('seo.update') }}" method="POST">
                    @csrf
                    {{-- META INFORMATION --}}
                    <div class="seo-form-section">
                        @include('backend.seo_section.partial_pages.edit_page.part_2')
                    </div>

                    <div class="seo-edit-divider"></div>

                    {{-- OPEN GRAPH INFORMATION --}}
                    @include('backend.seo_section.partial_pages.edit_page.part_3')

                    {{-- ACTIONS --}}
                     @include('backend.seo_section.partial_pages.edit_page.part_4')
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('js/backend/seo_page/edit_page/edit.js') }}"></script>
@endsection
