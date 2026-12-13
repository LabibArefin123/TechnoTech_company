
@extends('adminlte::page')

@section('title', 'News Management')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/news_page/index_page/news_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_page/index_page/news_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_page/index_page/news_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_page/index_page/news_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/news_page/index_page/news_resp.css') }}">
@stop

@section('content_header')
    <div class="news-header">
        <div class="news-header-content">
            <div class="news-breadcrumb">
                <span>Content Management</span>
                <span>/</span>
                <strong>News Management</strong>
            </div>

            <h1>News Management</h1>
            <p>Create, organize and manage your latest news and announcements.</p>
        </div>

        <div class="news-header-action">
            <a href="{{ route('news.create') }}" class="news-add-btn">
                + Add New News
            </a>
        </div>
    </div>
@stop

@section('content')

    <div class="news-index-wrapper">

        {{-- News Overview --}}
        <div class="news-overview">

            <div class="news-overview-info">
                <div class="news-overview-icon">N</div>

                <div>
                    <h5>All News</h5>
                    <p>Manage your news articles, categories and publication status.</p>
                </div>
            </div>

            <div class="news-overview-count">
                <span>Total News</span>

                <strong>
                    {{ method_exists($news, 'total') ? $news->total() : $news->count() }}
                </strong>
            </div>

        </div>

        {{-- News Table --}}
        <div class="news-table-card">

            <div class="news-table-header">
                <div>
                    <h5>News Directory</h5>
                    <p>Browse and manage all your published and unpublished news.</p>
                </div>
            </div>

            <div class="news-table-container">

                <table class="table news-table" id="dataTables">

                    <thead>
                        <tr>
                            <th width="65">#</th>
                            <th>Category</th>
                            <th>News Information</th>
                            <th>Author</th>
                            <th width="120">News Date</th>
                            <th width="115">Type</th>
                            <th width="120">Status</th>
                            <th width="190">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($news as $key => $item)
                            <tr>

                                <td class="news-number">
                                    {{ $news instanceof \Illuminate\Pagination\AbstractPaginator
                                        ? $news->firstItem() + $key
                                        : $key + 1 }}
                                </td>

                                <td>
                                    <span class="news-category">
                                        {{ $item->category ?: 'Uncategorized' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="news-title-info">
                                        <strong>{{ $item->title }}</strong>
                                        <span>News #{{ $item->id }}</span>
                                    </div>
                                </td>

                                <td>
                                    <span class="news-author">
                                        {{ $item->author ?: 'Not specified' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="news-date">
                                        @if ($item->news_date)
                                            {{ \Carbon\Carbon::parse($item->news_date)->format('d M Y') }}
                                        @else
                                            Not specified
                                        @endif
                                    </span>
                                </td>

                                <td>
                                    @if ($item->type == 'featured')
                                        <span class="news-type featured">
                                            Featured
                                        </span>
                                    @else
                                        <span class="news-type regular">
                                            List
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if ($item->status)
                                        <span class="news-status active">
                                            <span class="status-dot"></span>
                                            Active
                                        </span>
                                    @else
                                        <span class="news-status inactive">
                                            <span class="status-dot"></span>
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="news-action-group">

                                        <a href="{{ route('news.show', $item->id) }}"
                                            class="news-action-btn view-btn">
                                            View
                                        </a>

                                        <a href="{{ route('news.edit', $item->id) }}"
                                            class="news-action-btn edit-btn">
                                            Edit
                                        </a>

                                        <form action="{{ route('news.destroy', $item->id) }}"
                                            method="POST"
                                            class="news-delete-form" onsubmit="return confirm('Are you sure you want to delete this news?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="button"
                                                class="news-action-btn delete-btn">
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="news-empty-cell">
                                    <div class="news-empty-state">
                                        <div class="news-empty-icon">N</div>
                                        <h5>No News Found</h5>
                                        <p>There are no news articles available yet.</p>

                                        <a href="{{ route('news.create') }}" class="news-empty-btn">
                                            Create Your First News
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
@stop
