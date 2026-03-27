
<!DOCTYPE html>
<html>
<head>
    <title>YouTube Scraper</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Course Scraper</h2>

    <form method="POST" action="/fetch">
        @csrf
        <textarea name="categories" class="form-control" rows="5"
            placeholder="Enter categories (one per line)"></textarea>

        <button class="btn btn-primary mt-3">Start Fetching</button>
    </form>

    <hr>

    <div class="row">
        @foreach($playlists as $playlist)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="{{ $playlist->thumbnail }}" class="card-img-top">
                    <div class="card-body">
                        <h5>{{ $playlist->title }}</h5>
                        <p>{{ $playlist->channel_name }}</p>
                        <small>{{ $playlist->category }}</small>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>

</body>
</html>