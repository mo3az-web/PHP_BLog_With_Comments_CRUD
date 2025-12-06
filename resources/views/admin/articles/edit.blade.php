@extends('admin.layouts.layout')

@section('content')
    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="m-0">Edit Article</h2>

            <a href="{{ route('admin.articles') }}" class="btn btn-secondary">
                ← Back to Articles
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('admin.articles.update', $article->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Title -->
                    <div class="mb-3">
                        <label class="form-label">Article Title</label>
                        <input
                            type="text"
                            name="title"
                            value="{{ old('title', $article->title) }}"
                            class="form-control"
                            placeholder="Enter article title"
                            required
                        >
                    </div>

                    <!-- Content -->
                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea
                            name="content"
                            class="form-control"
                            rows="5"
                            placeholder="Write your article..."
                            required
                        >{{ old('content', $article->content) }}</textarea>
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-select" required>
                            <option value="1" {{ old('is_active', $article->is_active) == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active', $article->is_active) == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn btn-primary px-4">
                        Update Article
                    </button>

                </form>

            </div>
        </div>

    </div>
@endsection