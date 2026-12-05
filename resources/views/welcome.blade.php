<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Pet Hotel') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">
    <div class="container text-center">
        <h1 class="h3 mb-2">🐾 Pet Hotel & Grooming</h1>
        <p class="text-muted mb-3">Sistem manajemen penitipan dan grooming hewan.</p>
        <a href="{{ route('login') }}" class="btn btn-success">Masuk ke Aplikasi</a>
    </div>
</body>
</html>