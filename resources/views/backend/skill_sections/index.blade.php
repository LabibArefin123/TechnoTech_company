@extends('adminlte::page')

@section('title', 'Skill Management')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/index_page/index_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/index_page/index_stats.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/index_page/index_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/index_page/index_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/skill_page/index_page/index_resp.css') }}">
@stop

@section('content')
    <div class="skill-index-header">
        <div class="skill-header-content">
            <div class="skill-header-icon">
                <i class="fas fa-award"></i>
            </div>

            <div>
                <h3>Skill Management</h3>
                <p>Manage your skills, proficiency levels and display order.</p>
            </div>
        </div>

        <a href="{{ route('skill_sections.create') }}" class="skill-add-btn">
            <i class="fas fa-plus"></i>
            Add New Skill
        </a>
    </div>
    <div class="skill-index-page">
        {{-- Statistics --}}
        <div class="skill-stats-grid">
            <div class="skill-stat-card">
                <div class="skill-stat-icon total">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div>
                    <span>Total Skills</span>
                    <h4>{{ $totalSkills }}</h4>
                </div>
            </div>

            <div class="skill-stat-card">
                <div class="skill-stat-icon active">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <span>Active Skills</span>
                    <h4>{{ $activeSkills }}</h4>
                </div>
            </div>

            <div class="skill-stat-card">
                <div class="skill-stat-icon inactive">
                    <i class="fas fa-eye-slash"></i>
                </div>
                <div>
                    <span>Inactive Skills</span>
                    <h4>{{ $inactiveSkills }}</h4>
                </div>
            </div>

            <div class="skill-stat-card">
                <div class="skill-stat-icon average">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <span>Average Proficiency</span>
                    <h4>{{ $averagePercent }}%</h4>
                </div>
            </div>

        </div>

        {{-- Skill Table --}}
        <div class="skill-table-card">
            <div class="skill-table-header">
                <div class="skill-table-heading">
                    <div class="skill-table-heading-icon">
                        <i class="fas fa-list-ul"></i>
                    </div>

                    <div>
                        <h5>All Skills</h5>
                        <p>View and manage your skill records.</p>
                    </div>
                </div>

                <span class="skill-record-count">
                    {{ $totalSkills }} Records
                </span>
            </div>

            <div class="skill-table-body">
                <div class="table-responsive">
                    <table class="table skill-data-table" id="dataTables">

                        <thead>
                            <tr>
                                <th width="65">#</th>
                                <th>Skill Name</th>
                                <th width="230">Proficiency</th>
                                <th width="110">Serial</th>
                                <th width="130">Status</th>
                                <th width="160" class="text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($skills as $key => $skill)
                                <tr>
                                    <td>
                                        <span class="skill-row-number">
                                            {{ $loop->iteration }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="skill-name-cell">
                                            <div class="skill-name-icon">
                                                <i class="fas fa-code"></i>
                                            </div>

                                            <div>
                                                <span class="skill-name">
                                                    {{ $skill->name }}
                                                </span>
                                                <small>Professional Skill</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="skill-percent-cell">
                                            <div class="skill-percent-heading">
                                                <strong>{{ $skill->percent }}%</strong>
                                            </div>

                                            <div class="skill-progress-track">
                                                <div class="skill-progress-fill"
                                                    style="width: {{ max(0, min(100, (float) $skill->percent)) }}%">
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="skill-serial">
                                            {{ $skill->serial }}
                                        </span>
                                    </td>

                                    <td>
                                        @if ($skill->status)
                                            <span class="skill-status-badge active">
                                                <span></span>
                                                Active
                                            </span>
                                        @else
                                            <span class="skill-status-badge inactive">
                                                <span></span>
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="skill-action-group">
                                            <a href="{{ route('skill_sections.show', $skill->id) }}"
                                                class="skill-action-btn view" title="View Skill">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('skill_sections.edit', $skill->id) }}"
                                                class="skill-action-btn edit" title="Edit Skill">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('skill_sections.destroy', $skill->id) }}" method="POST"
                                                class="skill-delete-form js-delete-confirm d-inline"
                                                data-confirm-title="Delete Skill?"
                                                data-confirm-message="Are you sure you want to delete this skill? This action cannot be undone."
                                                data-confirm-button="Yes, Delete">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="skill-action-btn delete delete-confirm"
                                                    title="Delete Skill">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="skill-empty-state">
                                            <div class="skill-empty-icon">
                                                <i class="fas fa-award"></i>
                                            </div>
                                            <h5>No Skills Found</h5>
                                            <p>Start building your skill collection by adding your first skill.</p>

                                            <a href="{{ route('skill_sections.create') }}">
                                                <i class="fas fa-plus"></i>
                                                Add Your First Skill
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop
