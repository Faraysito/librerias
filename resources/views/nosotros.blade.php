@extends('layouts.app')

@section('titulo', 'Nosotros - Red de Librerías')

@section('content')
    <section class="container py-5">
        <h1>Nosotros</h1>
        <p class="lead">Somos tres librerías de barrio que comparten un solo catálogo.</p>
        <p>Si un libro no está en la librería que te queda cerca, revisamos en las otras dos y te decimos dónde encontrarlo.</p>

        <h2 class="mt-5 mb-4">Dónde estamos</h2>
        <div class="row g-4">
            @foreach($librerias as $libreria)
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="h5">{{ $libreria->nombre }}</h3>
                            <p class="mb-0">
                                <i class="fas fa-location-dot icono"></i>
                                {{ $libreria->direccion }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
