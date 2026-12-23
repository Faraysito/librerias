@extends('layouts.app')

@section('titulo', 'Red de Librerías - Encuentra tu libro')

@section('css')
    @parent
    <style>
        .portada { background-color: #e9f1fa; }
    </style>
@endsection

@section('content')
    <section class="portada">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-5 fw-bold">Encuentra tu libro</h1>
                    <p class="lead">Revisa el catálogo antes de salir de tu casa. Te decimos el precio y en cuál de nuestras tres librerías lo encuentras.</p>
                    <a href="{{ url('/catalogo') }}" class="btn btn-lg boton-marca">Ver catálogo</a>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0 text-center">
                    <img src="{{ asset('img/portada.svg') }}" alt="Repisa con libros de colores" class="img-fluid">
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5">
        <h2 class="mb-4">Cómo comprar</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-magnifying-glass fa-2x icono mb-3"></i>
                        <h3 class="h5">Busca</h3>
                        <p class="mb-0">El catálogo está completo en línea, con autor y precio.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-location-dot fa-2x icono mb-3"></i>
                        <h3 class="h5">Ubica</h3>
                        <p class="mb-0">Cada libro muestra en qué librería está disponible.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-bag-shopping fa-2x icono mb-3"></i>
                        <h3 class="h5">Retira</h3>
                        <p class="mb-0">Pasas por la librería, lo hojeas y lo pagas ahí mismo.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
