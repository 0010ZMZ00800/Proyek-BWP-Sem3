<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403</title>
    <link rel="stylesheet" href="{{ asset('adminlte/css/adminlte.min.css') }}">
</head>
<body class="login-page">
    <h1>403</h1>
    <p>{{ $exception->getMessage() ?: 'Kamu tidak punya akses ke halaman ini.' }}</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Ke dashboard</a>
</body>
</html>
