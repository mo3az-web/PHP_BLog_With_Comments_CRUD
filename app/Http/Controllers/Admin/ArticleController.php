<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArticleController extends Controller
{
    public function articles()
    {
        $data = Article::query()->get();

        return view('admin.articles.index', [
            'articles' => $data,
        ]);
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'   => ['required', 'string', 'between:3,255'],
            'content' => ['required', 'string', 'min:10'],
            'is_active' => ['required', 'boolean'],
        ]);

        // Create new article in database
        Article::query()->create($data);

        return redirect()->route('admin.articles')->with('success', 'Article created successfully.');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', [
            'article' => $article,
        ]);
    }

    public function update(Article $article, Request $request)
    {
        $new_data = $request->validate([
            'title'   => ['required', 'string', 'between:3,255'],
            'content' => ['required', 'string', 'min:10'],
            'is_active' => ['required', 'boolean'],
        ]);

        // Update article in database
        $article->update($new_data);

        return redirect()->route('admin.articles')->with('success', 'Article updated successfully.');
    }

    public function destroy(Article $article)
    {
        // Delete article from database
        $article->delete();

        return redirect()->route('admin.articles')->with('success', 'Article deleted successfully.');
    }
}