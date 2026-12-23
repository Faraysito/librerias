@extends('layouts.app')

@section('titulo', 'Catálogo - Red de Librerías')

@section('content')
    <section class="container py-5">
        <h1 class="mb-4">Catálogo</h1>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            @foreach($libros as $libro)
                <div class="col">
                    <div class="card h-100">
                        <div class="card-body">
                            <h2 class="h5">{{ $libro->titulo }}</h2>
                            <p class="text-muted">{{ $libro->autor }}</p>
                            <p class="fw-bold mb-0">${{ number_format($libro->precio, 0, ',', '.') }}</p>
                        </div>
                        <div class="card-footer">
                            <i class="fas fa-location-dot icono"></i>
                            {{ $libro->libreria->nombre }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
