<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <style>
        body { background: #f7f7f7; }

        .article-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            margin-bottom: 25px;
            transition: 0.2s;
        }

        .article-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.12);
        }

        .article-title { font-size: 26px; font-weight: bold; }
        .article-content { color: #555; line-height: 1.7; }
        .stats { font-size: 15px; color: #777; margin-bottom: 15px; }

        form input, form textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        form button {
            background: #0d6efd;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            cursor: pointer;
        }

        form button:hover { background: #084298; }
    </style>
</head>
<body>

<div class="container py-5">
    <h1 class="mb-5 text-center">Latest Articles</h1>

    @foreach ($articles as $article)
        <div class="article-card">

            <div class="article-title">{{ $article->title }}</div>

            <p class="article-content">{{ Str::limit($article->content, 200, '...') }}</p>

            <div class="stats">
                ❤️ {{ $article->likes ?? 0 }} Likes |
                💬 {{ $article->comments_count ?? 0 }} Comments
            </div>

            <!-- Comment form -->
            <a href="{{ route('post', $article->id) }}" class="btn btn-sm btn-outline-primary">
                                        read more
            </a>

        </div>
    @endforeach
</div>

</body>
</html>












