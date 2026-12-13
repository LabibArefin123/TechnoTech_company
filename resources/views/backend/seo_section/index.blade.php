@extends('adminlte::page')

@section('title', 'SEO Settings')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/seo_page/index_page/index_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/seo_page/index_page/index_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/seo_page/index_page/index_cards.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/seo_page/index_page/index_preview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/seo_page/index_page/index_resp.css') }}">
@stop

@section('content')
    <div class="container-fluid seo-page">
        {{-- CONTENT HEADER --}}
        @include('backend.seo_section.partial_pages.index_page.header_part')

        {{-- SEO INFORMATION --}}
        <div class="card seo-card">
            @include('backend.seo_section.partial_pages.index_page.part_1')

            <div class="card-body">
                <div class="seo-information-grid">
                    @include('backend.seo_section.partial_pages.index_page.part_2_a')
                    {{-- META KEYWORDS --}}
                    @include('backend.seo_section.partial_pages.index_page.part_2_b')
                    {{-- META DESCRIPTION --}}
                    @include('backend.seo_section.partial_pages.index_page.part_3')
                    {{-- OPEN GRAPH PART --}}
                    @include('backend.seo_section.partial_pages.index_page.part_4')
                </div>

                {{-- SEARCH ENGINE PREVIEW PART --}}
                @include('backend.seo_section.partial_pages.index_page.part_5')

                <div class="seo-card-actions">
                    <a href="{{ route('seo.edit') }}" class="btn seo-btn-primary">
                        <i class="fas fa-edit"></i>
                        Edit SEO Settings
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('js/backend/seo_page/index_page/index.js') }}"></script>
@endsection
