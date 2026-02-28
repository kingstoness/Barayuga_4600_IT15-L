<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Laravel Posts</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('build/assets/home.css') }}">
</head>
<body>
<div class="container mt-5">
    <h1 class="mb-4">Posts</h1>
    <div class="row">
        @foreach($posts as $post)
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $post->title }}</h5>
                        <p class="card-text">{{ $post->content }}</p>
                        <small class="text-muted">Created at: {{ $post->created_at->format('d M Y') }}</small>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
</body>
</html>