@extends('layouts.app')

@section('titulo', 'Contacto - Red de Librerías')

@section('content')
    <section class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="mb-4">Contacto</h1>
                <div class="card">
                    <div class="card-body">
                        <p>
                            <i class="fas fa-phone icono"></i>
                            <a href="tel:+56932163527">+56 9 3216 3527</a>
                        </p>
                        <p>
                            <i class="fas fa-envelope icono"></i>
                            <a href="mailto:dignaciolink2001@gmail.com">dignaciolink2001@gmail.com</a>
                        </p>
                        <hr>
                        <p class="mb-0">
                            <i class="fas fa-clock icono"></i>
                            Lunes a viernes de 10:00 a 19:00, sábado de 10:00 a 14:00
                        </p>
                    </div>
                </div>
                <p class="mt-3">Las direcciones de cada librería están en <a href="{{ url('/nosotros') }}">Nosotros</a>.</p>
            </div>
        </div>
    </section>
@endsection
