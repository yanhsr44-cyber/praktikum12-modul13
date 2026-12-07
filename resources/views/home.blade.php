
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    @vite([
        'resources/sass/app.scss',
        'resources/js/app.js'
    ])
</head>
<body>
    <div class="container mt-5 text-center">
        <h1>{{ $title }}</h1>
        <p class="lead">{{ $message }}</p>

        <a href="{{ url('/') }}" class="btn btn-secondary">
            Kembali ke Welcome
        </a>
    </div>
</body>
</html>
