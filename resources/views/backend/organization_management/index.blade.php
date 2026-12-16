
@extends('adminlte::page')

@section('title', 'Organizations')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/index_page/index_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/index_page/index_summary.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/index_page/index_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/index_page/index_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/index_page/index_resp.css') }}">
@stop

@section('content')
 <div class="organization-index-header">
        <div class="organization-header-content">
            <div class="organization-header-icon">
                <i class="fas fa-building"></i>
            </div>

            <div>
                <h1>Organization Management</h1>
                <p>Manage your organization information, logos and contact details.</p>
            </div>
        </div>

        <a href="{{ route('organizations.create') }}" class="organization-add-btn">
            <i class="fas fa-plus"></i>
            <span>Add Organization</span>
        </a>
    </div>
    {{-- Summary --}}
    <div class="organization-summary">
        <div class="organization-summary-card">
            <div class="organization-summary-info">
                <span>Total Organizations</span>
                <h3>{{ $totalOrganizations }}</h3>
                <small>Registered organizations</small>
            </div>

            <div class="organization-summary-icon">
                <i class="fas fa-building"></i>
            </div>
        </div>

        <div class="organization-summary-card">
            <div class="organization-summary-info">
                <span>Displayed Records</span>
                <h3>{{ $organizations->count() }}</h3>
                <small>Organizations on this page</small>
            </div>

            <div class="organization-summary-icon secondary">
                <i class="fas fa-list-alt"></i>
            </div>
        </div>
    </div>

    {{-- Organization Table --}}
    <div class="organization-table-card">

        <div class="organization-table-header">
            <div>
                <h5>
                    <i class="fas fa-sitemap"></i>
                    Organization Directory
                </h5>
                <p>Overview of registered organization details.</p>
            </div>

            <div class="organization-record-count">
                {{ $organizations->total() }} Records
            </div>
        </div>

        <div class="organization-table-wrapper">
            <table class="table organization-table text-nowrap" id="dataTables">

                <thead>
                    <tr>
                        <th class="text-center">SL</th>
                        <th class="text-center">Organization Logo</th>
                        <th>Logo Name</th>
                        <th>Organization</th>
                        <th>Phone 1</th>
                        <th>Phone 2</th>
                        <th>Land Phone 1</th>
                        <th>Land Phone 2</th>
                        <th>Location</th>
                        <th>Slogan</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($organizations as $key => $organization)

                        <tr>
                            <td class="text-center organization-serial">
                                {{ $organizations->firstItem() + $key }}
                            </td>

                            {{-- Wide Logo --}}
                            <td class="text-center">
                                <div class="organization-logo-wrapper">

                                    @if ($organization->logo_file_path)

                                        @if ($organization->logo_file_type === 'pdf')
                                            <a href="{{ $organization->logo_file_path }}"
                                                target="_blank"
                                                class="organization-pdf-link">
                                                <i class="fas fa-file-pdf"></i>
                                                View PDF
                                            </a>
                                        @else
                                            <a href="{{ $organization->logo_file_path }}"
                                                target="_blank"
                                                class="organization-logo-link">
                                                <img
                                                    src="{{ $organization->logo_file_path }}"
                                                    alt="{{ $organization->name }} Logo"
                                                    class="organization-logo">
                                            </a>
                                        @endif

                                    @else
                                        <div class="organization-no-logo">
                                            <i class="fas fa-image"></i>
                                            <span>No File</span>
                                        </div>
                                    @endif

                                </div>
                            </td>

                            <td>
                                <span class="organization-logo-name">
                                    {{ $organization->organization_logo_name ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <div class="organization-name-cell">
                                    <div class="organization-name-icon">
                                        <i class="fas fa-building"></i>
                                    </div>

                                    <span>
                                        {{ $organization->name ?: '—' }}
                                    </span>
                                </div>
                            </td>

                            <td>{{ $organization->phone_1 ?: '—' }}</td>
                            <td>{{ $organization->phone_2 ?: '—' }}</td>
                            <td>{{ $organization->land_phone_1 ?: '—' }}</td>
                            <td>{{ $organization->land_phone_2 ?: '—' }}</td>

                            <td>
                                <span class="organization-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ $organization->organization_location ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="organization-slogan">
                                    {{ $organization->organization_slogan ?: '—' }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="organization-action-group">

                                    <a href="{{ route('organizations.show', $organization->id) }}"
                                        class="organization-action-btn show"
                                        title="View Organization">
                                        <i class="fas fa-eye"></i>
                                        <span>View</span>
                                    </a>

                                    <a href="{{ route('organizations.edit', $organization->id) }}"
                                        class="organization-action-btn edit"
                                        title="Edit Organization">
                                        <i class="fas fa-edit"></i>
                                        <span>Edit</span>
                                    </a>

                                    <form action="{{ route('organizations.destroy', $organization->id) }}"
                                        method="POST"
                                        class="organization-delete-form"
                                        onsubmit="return confirm('Are you sure you want to delete this organization?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="organization-action-btn delete"
                                            title="Delete Organization">
                                            <i class="fas fa-trash-alt"></i>
                                            <span>Delete</span>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11">
                                <div class="organization-empty-state">
                                    <div class="organization-empty-icon">
                                        <i class="fas fa-building"></i>
                                    </div>

                                    <h5>No Organizations Found</h5>
                                    <p>There are currently no organizations registered.</p>

                                    <a href="{{ route('organizations.create') }}"
                                        class="organization-add-btn">
                                        <i class="fas fa-plus"></i>
                                        Add First Organization
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($organizations->hasPages())
            <div class="organization-pagination">
                <div class="organization-pagination-info">
                    Showing
                    <strong>{{ $organizations->firstItem() }}</strong>
                    to
                    <strong>{{ $organizations->lastItem() }}</strong>
                    of
                    <strong>{{ $organizations->total() }}</strong>
                    organizations
                </div>

                <div>
                    {{ $organizations->links() }}
                </div>
            </div>
        @endif
    </div>
@stop
