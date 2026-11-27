<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 - Aplikasi bermasalah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light d-flex align-items-center vh-100">
<div class="container text-center">
    <div class="alert alert-danger d-inline-block">
        <h1 class="h3">500</h1>
        <p class="mb-3">Aplikasi sedang bermasalah. Silakan coba lagi nanti.</p>
        <a href="/" class="btn btn-primary">Kembali ke Beranda</a>
    </div>
</div>
<script>
    Swal.fire({icon: 'error', title: 'Aplikasi bermasalah', text: 'Terjadi kesalahan pada server. Silakan coba lagi nanti.'});
</script>
</body>
</html>
