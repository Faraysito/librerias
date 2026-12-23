<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1e3757">
    <meta name="description" content="Tres librerías en Punta Mira y Peñuelas, Coquimbo. Revisa el catálogo y en cuál está cada libro.">
    <title>@yield('titulo', 'Red de Librerías')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/logo.svg') }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    @section('css')
        <style>
            .barra { background-color: #1e3757; }
            .boton-marca {
                --bs-btn-color: #fff;
                --bs-btn-bg: #1e3757;
                --bs-btn-hover-color: #fff;
                --bs-btn-hover-bg: #2c4f7c;
                --bs-btn-active-color: #fff;
                --bs-btn-active-bg: #162a43;
                --bs-btn-focus-shadow-rgb: 30, 55, 87;
            }
            .icono { color: #1e3757; }
        </style>
    @show
</head>
<body class="d-flex flex-column min-vh-100">
    @include('layouts.top_bar')

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @include('layouts.footer')

    @section('javascript')
    @show
</body>
</html>
