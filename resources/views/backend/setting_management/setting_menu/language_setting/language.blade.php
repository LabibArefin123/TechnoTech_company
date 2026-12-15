{{-- resources/views/setting_management/setting/language.blade.php --}}
@extends('adminlte::page')

@section('title', 'Language Settings')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/language_page/language_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/language_page/language_intro.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/language_page/language_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/language_page/language_selection.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/language_page/language_resp.css') }}">
@stop

@section('content')
    <div class="language-page-header">
        <div class="language-header-left">
            <div class="language-header-icon">
                <i class="fas fa-globe"></i>
            </div>

            <div>
                <h3>Language Settings</h3>
                <p>Manage your preferred application language and localization settings.</p>
            </div>
        </div>

        <a href="{{ route('settings.index') }}" class="language-back-btn">
            <i class="fas fa-arrow-left"></i>
            <span>Go Back</span>
        </a>
    </div>

    @php
        $currentLanguage = session('app_locale', app()->getLocale());
        $currentLanguage = in_array($currentLanguage, ['en', 'bn']) ? $currentLanguage : 'en';
    @endphp

    <div class="language-page">
        {{-- Introduction --}}
        <div class="language-intro">
            <div class="language-intro-icon">
                <i class="fas fa-globe"></i>
            </div>

            <div class="language-intro-content">
                <span class="language-eyebrow">SYSTEM PREFERENCES</span>
                <h4>Application Language Configuration</h4>

                <p>
                    Choose your preferred language to personalize the system
                    interface and improve your overall experience.
                </p>
            </div>

            <div class="language-intro-label">
                <i class="fas fa-language"></i>
                Multilingual Support
            </div>
        </div>

        {{-- Overview Cards --}}
        <div class="row language-overview-row">
            <div class="col-lg-4 col-md-6">
                <div class="language-overview-card">
                    <div class="language-overview-icon language-blue">
                        <i class="fas fa-globe-americas"></i>
                    </div>

                    <div>
                        <span>Available Languages</span>
                        <h3>02 Languages</h3>
                        <small>Supported system languages</small>
                    </div>

                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="language-overview-card">
                    <div class="language-overview-icon language-purple">
                        <i class="fas fa-check-circle"></i>
                    </div>

                    <div>
                        <span>Current Language</span>
                        <h3>{{ $currentLanguage === 'bn' ? 'বাংলা' : 'English' }}</h3>
                        <small>Currently active language</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="language-overview-card">

                    <div class="language-overview-icon language-green">
                        <i class="fas fa-sync-alt"></i>
                    </div>

                    <div>
                        <span>Language Preference</span>
                        <h3>System Wide</h3>
                        <small>Applies across the application</small>
                    </div>

                </div>
            </div>

        </div>

        {{-- Language Selection --}}
        <div class="language-settings-card">

            <div class="language-settings-header">

                <div>
                    <span class="language-eyebrow">PREFERRED LANGUAGE</span>

                    <h5>Choose System Language</h5>

                    <p>Select the language you want to use throughout the application.</p>
                </div>

                <div class="language-settings-header-icon">
                    <i class="fas fa-language"></i>
                </div>

            </div>

            <div class="language-settings-body">

                @if (session('success'))
                    <div class="language-success-message">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="language-error-message">
                        <i class="fas fa-exclamation-circle"></i>

                        <div>
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form action="{{ route('settings.language.update') }}" method="POST">
                    @csrf

                    <div class="language-selection-heading">
                        <h6>Available Languages</h6>

                        <span>
                            <i class="fas fa-mouse-pointer"></i>
                            Select one language
                        </span>
                    </div>

                    <div class="row language-options">

                        {{-- English --}}
                        <div class="col-md-6">

                            <label class="language-option {{ $currentLanguage === 'en' ? 'selected' : '' }}"
                                for="language_en">

                                <input type="radio" name="app_language" id="language_en" value="en"
                                    {{ $currentLanguage === 'en' ? 'checked' : '' }}>

                                <div class="language-option-top">

                                    <div class="language-flag language-flag-en">
                                        <i class="fas fa-globe"></i>
                                    </div>

                                    <div class="language-option-check">
                                        <i class="fas fa-check"></i>
                                    </div>

                                </div>

                                <div class="language-option-content">

                                    <h5>English</h5>

                                    <span class="language-native">English</span>

                                    <p>
                                        Use English throughout the application
                                        interface and system navigation.
                                    </p>

                                </div>

                                <div class="language-option-footer">

                                    <span class="language-code">EN</span>

                                    <span class="language-current">
                                        {{ $currentLanguage === 'en' ? 'Currently Selected' : 'Select Language' }}
                                    </span>

                                </div>

                            </label>

                        </div>

                        {{-- Bengali --}}
                        <div class="col-md-6">

                            <label class="language-option {{ $currentLanguage === 'bn' ? 'selected' : '' }}"
                                for="language_bn">

                                <input type="radio" name="app_language" id="language_bn" value="bn"
                                    {{ $currentLanguage === 'bn' ? 'checked' : '' }}>

                                <div class="language-option-top">

                                    <div class="language-flag language-flag-bn">
                                        <i class="fas fa-globe-asia"></i>
                                    </div>

                                    <div class="language-option-check">
                                        <i class="fas fa-check"></i>
                                    </div>

                                </div>

                                <div class="language-option-content">

                                    <h5>বাংলা</h5>

                                    <span class="language-native">Bangla (Bengali)</span>

                                    <p>
                                        অ্যাপ্লিকেশনের ইন্টারফেস এবং সিস্টেম
                                        নেভিগেশন বাংলায় ব্যবহার করুন।
                                    </p>

                                </div>

                                <div class="language-option-footer">

                                    <span class="language-code">BN</span>

                                    <span class="language-current">
                                        {{ $currentLanguage === 'bn' ? 'বর্তমানে নির্বাচিত' : 'ভাষা নির্বাচন করুন' }}
                                    </span>

                                </div>

                            </label>

                        </div>

                    </div>

                    {{-- Information --}}
                    <div class="language-notice">

                        <div class="language-notice-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>

                        <div>
                            <h6>Language Preference Information</h6>

                            <p>
                                Your selected language will apply system-wide
                                immediately after saving. Some content may remain
                                unchanged if translations are not yet available.
                            </p>
                        </div>

                    </div>

                    {{-- Footer --}}
                    <div class="language-form-footer">

                        <div class="language-footer-info">
                            <i class="fas fa-shield-alt"></i>
                            Your language preference will be saved securely.
                        </div>

                        <button type="submit" class="language-save-btn">
                            <i class="fas fa-save"></i>
                            Save Language
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@stop
