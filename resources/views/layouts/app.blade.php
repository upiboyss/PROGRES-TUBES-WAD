<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Modul Instruktur & Coach')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container" @hasSection('narrow') style="max-width:520px" @endif>
    <h1>@yield('heading')</h1>

    @if (session('sukses'))
        <div class="alert alert-ok">{{ session('sukses') }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>
