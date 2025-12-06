@extends('admin.layouts.layout')

@section('content')
    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="m-0">Articles</h2>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> New Article
                </a>

                <input id="searchBox" type="search" class="form-control" placeholder="Search articles..." style="width: 220px;">
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">

                <table class="table table-hover table-striped m-0 align-middle">
                    <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Content</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th style="width: 150px;">Actions</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php $articles = App\Models\Article::get(); ?>

                    @forelse ($articles as $article)
                        <tr>
                            <td>{{ $article->id }}</td>
                            <td>{{ $article->title }}</td>
                            <td>{{ $article->content }}</td>
                            <td>
                                <span class="badge {{ $article->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $article->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>{{ $article->created_at->format('Y-m-d') }}</td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('admin.articles.destroy', $article->id) }}" onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-outline-danger">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-3 text-muted">
                                No Data Exists
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>

            </div>
        </div>

    </div>
@endsection