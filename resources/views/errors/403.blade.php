<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses ditolak - Pet Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">
<div class="container text-center" style="max-width: 480px;">
    <div class="display-1">🚫</div>
    <h1 class="h3 mt-2">403 - Akses ditolak</h1>

    @php
        $pesan = $exception->getMessage();
    @endphp

    <p class="text-muted">
        {{ $pesan ?: 'Anda tidak memiliki hak akses ke halaman atau tindakan ini.' }}
    </p>

    <a href="{{ url('/') }}" class="btn btn-success">Kembali ke beranda</a>
</div>
</body>
</html>