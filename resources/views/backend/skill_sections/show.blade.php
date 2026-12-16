@extends('adminlte::page')

@section('title', 'Skill Details')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/show_page/show_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/show_page/show_information.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/show_page/show_image.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/show_page/show_resp.css') }}">
@stop

@section('content')
    <div class="skill-show-header">
        <div class="skill-show-header-content">
            <div class="skill-show-header-icon">
                <i class="fas fa-award"></i>
            </div>

            <div>
                <h3>Skill Details</h3>
                <p>View skill information and proficiency details.</p>
            </div>
        </div>

        <div class="skill-show-header-actions">
            <a href="{{ route('skill_sections.index') }}" class="skill-show-back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Skills
            </a>

            <a href="{{ route('skill_sections.edit', $skill->id) }}" class="skill-show-edit-btn">
                <i class="fas fa-edit"></i>
                Edit Skill
            </a>
        </div>
    </div>
    <div class="skill-show-page">

        {{-- Overview --}}
        <div class="skill-show-overview">

            <div class="skill-show-profile">
                <div class="skill-show-profile-icon">
                    <i class="fas fa-code"></i>
                </div>

                <div>
                    <span class="skill-show-eyebrow">SKILL NAME</span>
                    <h4>{{ $skill->name ?: 'Untitled Skill' }}</h4>

                    @if ($skill->status)
                        <span class="skill-show-status active">
                            <span></span> Active
                        </span>
                    @else
                        <span class="skill-show-status inactive">
                            <span></span> Inactive
                        </span>
                    @endif
                </div>
            </div>

            <div class="skill-show-proficiency">
                <span>Proficiency Level</span>
                <strong>{{ $skill->percent }}<small>%</small></strong>

                <div class="skill-show-progress-track">
                    <div class="skill-show-progress-fill" style="width: {{ max(0, min(100, (float) $skill->percent)) }}%">
                    </div>
                </div>
            </div>

        </div>

        {{-- Information --}}
        <div class="skill-show-card">

            <div class="skill-show-card-heading">
                <div class="skill-show-card-icon">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div>
                    <h5>General Information</h5>
                    <p>Details configured for this skill section.</p>
                </div>
            </div>

            <div class="skill-show-information-grid">

                <div class="skill-show-information-item">
                    <span>Section Title</span>
                    <h6>{{ $skill->title ?: 'Not Provided' }}</h6>
                </div>

                <div class="skill-show-information-item">
                    <span>Subtitle</span>
                    <h6>{{ $skill->subtitle ?: 'Not Provided' }}</h6>
                </div>

                <div class="skill-show-information-item">
                    <span>Skill Name</span>
                    <h6>{{ $skill->name ?: 'Not Provided' }}</h6>
                </div>

                <div class="skill-show-information-item">
                    <span>Proficiency</span>
                    <h6>{{ $skill->percent }}%</h6>
                </div>

                <div class="skill-show-information-item">
                    <span>Display Serial</span>
                    <h6>{{ $skill->serial }}</h6>
                </div>

                <div class="skill-show-information-item">
                    <span>Status</span>
                    <h6>
                        @if ($skill->status)
                            <span class="skill-show-status active">
                                <span></span> Active
                            </span>
                        @else
                            <span class="skill-show-status inactive">
                                <span></span> Inactive
                            </span>
                        @endif
                    </h6>
                </div>

                <div class="skill-show-information-item full-width">
                    <span>Description</span>
                    <p>{{ $skill->description ?: 'No description has been added.' }}</p>
                </div>

            </div>
        </div>

        {{-- Image --}}
        <div class="skill-show-card">

            <div class="skill-show-card-heading">
                <div class="skill-show-card-icon image">
                    <i class="fas fa-image"></i>
                </div>
                <div>
                    <h5>Skill Image</h5>
                    <p>Image associated with this skill.</p>
                </div>
            </div>

            @if ($skill->image)
                <div class="skill-show-image-wrapper">
                    <img src="{{ asset($skill->image) }}" alt="{{ $skill->name ?: 'Skill Image' }}"
                        data-global-image="{{ asset($skill->image) }}" data-caption="{{ $skill->name ?: 'Skill Image' }}">
                </div>
            @else
                <div class="skill-show-no-image">
                    <i class="far fa-image"></i>
                    <h6>No Image Available</h6>
                    <p>No image has been uploaded for this skill.</p>
                </div>
            @endif

        </div>

        {{-- Footer --}}
        <div class="skill-show-footer">
            <a href="{{ route('skill_sections.index') }}" class="skill-show-footer-back">
                <i class="fas fa-arrow-left"></i>
                Back to Skills
            </a>

            <a href="{{ route('skill_sections.edit', $skill->id) }}" class="skill-show-footer-edit">
                <i class="fas fa-edit"></i>
                Update Skill
            </a>
        </div>

    </div>
@stop
