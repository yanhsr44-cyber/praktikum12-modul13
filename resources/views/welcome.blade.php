
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar Controller & View pada Laravel</title>

    @vite([
        'resources/sass/app.scss',
        'resources/js/app.js'
    ])
</head>
<body>
    <div class="container text-center mt-5">
        <h1 class="mb-4">
            Belajar Controller & View pada Laravel
        </h1>

        <img
            src="{{ Vite::asset('resources/images/laravel.png') }}"
            alt="Logo Laravel"
            class="img-fluid mb-4"
            style="max-width: 300px;"
        >

        <p class="lead">
            Selamat datang di praktikum Laravel 13.
        </p>

        <a href="{{ url('/home') }}" class="btn btn-primary">
            Home
        </a>
    </div>
</body>
</html>
