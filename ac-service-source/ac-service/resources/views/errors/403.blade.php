<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses ditolak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center vh-100">
<div class="container text-center">
    <div class="alert alert-danger d-inline-block">
        <h1 class="h3">403</h1>
        <p class="mb-3">{{ $exception->getMessage() ?: 'Akses ditolak.' }}</p>
        <a href="/" class="btn btn-primary">Kembali ke Beranda</a>
    </div>
</div>
</body>
</html>
