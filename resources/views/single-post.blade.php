<div style="max-width:800px;margin:30px auto;font-family:Arial, sans-serif;">

    <!-- Title -->
    <h1 style="font-size:32px;font-weight:bold;color:#222;margin-bottom:10px;">
        {{ $article->title }}
    </h1>

    <!-- Content -->
    <div style="
        background:#ffffff;
        border:1px solid #ddd;
        padding:20px;
        border-radius:8px;
        font-size:18px;
        line-height:1.7;
        color:#333;
        box-shadow:0 2px 6px rgba(0,0,0,0.05);
    ">
        {{ $article->content }}
    </div>

    <hr style="margin:40px 0;">

    <!-- Comments Title -->
    <h3 style="font-size:26px;color:#444;margin-bottom:15px;">💬 Comments</h3>

    <!-- Comments List -->
    @if ($article->comments->count() == 0)
        <p style="color:#777;">No comments yet — be the first to comment!</p>
    @endif

    @foreach ($article->comments as $comment)
        <div style="
            background:#f9f9f9;
            border:1px solid #ddd;
            padding:15px;
            margin:15px 0;
            border-radius:10px;
            box-shadow:0 1px 4px rgba(0,0,0,0.07);
        ">
            <strong style="color:#0077cc;font-size:15px;">
                {{ $comment-> name }}
            </strong>
            <p style="margin:8px 0 0;font-size:16px;color:#333;">
                {{ $comment->content }}
            </p>
        </div>
    @endforeach

    <hr style="margin:40px 0;">

    <!-- Add Comment -->
    <h3 style="font-size:26px;color:#444;margin-bottom:15px;">📝 Add a Comment</h3>

    <form action="{{ route('comment.store', $article->id) }}" method="POST" style="margin-top:20px;">
        @csrf
        
        <input 
            type="text" 
            name="guest_name" 
            placeholder="Your Name" 
            style="
                width:100%;
                padding:12px;
                border:1px solid #ccc;
                border-radius:8px;
                margin-bottom:10px;
                font-size:16px;
            "
        >

        <textarea 
            name="content" 
            placeholder="Write your comment..." 
            style="
                width:100%;
                padding:12px;
                border:1px solid #ccc;
                border-radius:8px;
                height:120px;
                font-size:16px;
                resize:vertical;
                margin-bottom:15px;
            "
        ></textarea>

        <button type="submit" 
            style="
                background:#007bff;
                border:none;
                padding:12px 20px;
                color:white;
                border-radius:8px;
                font-size:17px;
                cursor:pointer;
                transition:0.3s;
            "
            onmouseover="this.style.background='#005fcc'"
            onmouseout="this.style.background='#007bff'"
        >
            Submit Comment
        </button>
    </form>

</div>
