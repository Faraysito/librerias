@extends('layouts.app')

@section('titulo', 'Administrar libros - Red de Librerías')

@section('content')
    <section class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">Libros</h1>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#agregarLibro">
                Agregar libro
            </button>
        </div>

        <!-- Filtros -->
        <form method="GET" action="{{ url('/libros') }}" class="row g-3 align-items-end mb-4">
            <div class="col-md-6 col-xl-3">
                <label for="filtroTitulo" class="form-label">Título</label>
                <input type="text" class="form-control" id="filtroTitulo" name="titulo" value="{{ request('titulo') }}">
            </div>
            <div class="col-md-6 col-xl-3">
                <label for="filtroLibreria" class="form-label">Librería</label>
                <select class="form-select" id="filtroLibreria" name="libreria">
                    <option value="">Todas</option>
                    @foreach($librerias as $lib)
                        <option value="{{ $lib->id }}" @selected(request('libreria') == $lib->id)>{{ $lib->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <label for="filtroDesde" class="form-label">Ingreso desde</label>
                <input type="date" class="form-control" id="filtroDesde" name="desde" value="{{ request('desde') }}">
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <label for="filtroHasta" class="form-label">Hasta</label>
                <input type="date" class="form-control" id="filtroHasta" name="hasta" value="{{ request('hasta') }}">
            </div>
            <div class="col-md-4 col-xl-2">
                <button type="submit" class="btn boton-marca">Filtrar</button>
                <a href="{{ url('/libros') }}" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>

        <!-- Tabla -->
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Título</th>
                        <th scope="col">Autor</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Librería</th>
                        <th scope="col">Ingreso</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($libros as $libro)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $libro->titulo }}</td>
                            <td>{{ $libro->autor }}</td>
                            <td>${{ number_format($libro->precio, 0, ',', '.') }}</td>
                            <td>{{ $libro->libreria->nombre }}</td>
                            <td>{{ $libro->created_at?->format('d/m/Y') }}</td>
                            <td class="text-nowrap">
                                <button type="button" class="btn edit-libro" data-id="{{ $libro->id }}" aria-label="Editar">
                                    <i class="fas fa-edit text-warning"></i>
                                </button>
                                <button type="button" class="btn delete-libro" data-id="{{ $libro->id }}" aria-label="Eliminar">
                                    <i class="fas fa-trash-alt text-danger"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No hay libros con esos filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- ========== Modales ========== -->

    <!-- Modal agregar libro -->
    <div class="modal fade" id="agregarLibro" tabindex="-1" aria-labelledby="agregarLibroLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="agregarLibroLabel">Agregar libro</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tituloLibroInput">Título</label>
                        <input type="text" class="form-control" id="tituloLibroInput" maxlength="255" required>
                    </div>
                    <div class="mb-3">
                        <label for="autorLibroInput">Autor</label>
                        <input type="text" class="form-control" id="autorLibroInput" maxlength="255"
                            pattern="[^0-9]+" title="El autor no lleva números" required>
                    </div>
                    <div class="mb-3">
                        <label for="precioLibroInput">Precio</label>
                        <input type="number" class="form-control" id="precioLibroInput" min="0" max="9999999" required>
                    </div>
                    <div class="mb-3">
                        <label for="libreriaLibroInput">Librería</label>
                        <select class="form-select" id="libreriaLibroInput" required>
                            <option value="" selected disabled>Selecciona una</option>
                            @foreach($librerias as $lib)
                                <option value="{{ $lib->id }}">{{ $lib->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-info" id="btn_guardar_libro">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal editar libro -->
    <div class="modal fade" id="editarLibro" tabindex="-1" aria-labelledby="editarLibroLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="editarLibroLabel">Editar libro</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tituloLibroEditarInput">Título</label>
                        <input type="text" class="form-control" id="tituloLibroEditarInput" maxlength="255" required>
                    </div>
                    <div class="mb-3">
                        <label for="autorLibroEditarInput">Autor</label>
                        <input type="text" class="form-control" id="autorLibroEditarInput" maxlength="255"
                            pattern="[^0-9]+" title="El autor no lleva números" required>
                    </div>
                    <div class="mb-3">
                        <label for="precioLibroEditarInput">Precio</label>
                        <input type="number" class="form-control" id="precioLibroEditarInput" min="0" max="9999999" required>
                    </div>
                    <div class="mb-3">
                        <label for="libreriaLibroEditarInput">Librería</label>
                        <select class="form-select" id="libreriaLibroEditarInput" required>
                            @foreach($librerias as $lib)
                                <option value="{{ $lib->id }}">{{ $lib->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-info" id="btn_editar_libro">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal que confirma que se guardó -->
    <div class="modal fade" id="modalMensaje" tabindex="-1" aria-labelledby="textoMensaje" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center py-4">
                    <i class="fas fa-circle-check fa-3x text-success mb-3"></i>
                    <p class="fs-5" id="textoMensaje"></p>
                    <button type="button" class="btn boton-marca" data-bs-dismiss="modal">Aceptar</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    @parent
    <script>
        $(document).ready(function () {
            // manda el token CSRF en todas las peticiones
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            console.log('Listo para trabajar');

            // ---------- Mensajes ----------
            // cierra el modal del formulario (si hay uno abierto) y muestra el de confirmación
            function mostrarMensaje(mensaje, modalAbierto) {
                $('#textoMensaje').text(mensaje);

                if (modalAbierto) {
                    $(modalAbierto).one('hidden.bs.modal', function () {
                        $('#modalMensaje').modal('show');
                    }).modal('hide');
                } else {
                    $('#modalMensaje').modal('show');
                }
            }

            // al cerrar la confirmación recién se recarga la tabla
            $('#modalMensaje').on('hidden.bs.modal', function () {
                location.reload();
            });

            // 422 = no pasó la validación, 401 y 419 = se venció la sesión
            function mostrarError(jqXHR) {
                var mensaje = 'Ocurrió un error. Intenta de nuevo.';

                if (jqXHR.status === 422) {
                    mensaje = Object.values(jqXHR.responseJSON.errors)[0][0];
                } else if (jqXHR.status === 401 || jqXHR.status === 419) {
                    mensaje = 'Se venció tu sesión. Recarga la página y vuelve a entrar.';
                }

                alert(mensaje);
            }

            // ---------- Agregar ----------
            $('#btn_guardar_libro').on('click', function (event) {
                event.preventDefault();
                if (!$(this).closest('form')[0].reportValidity()) return;

                // apaga el botón para que un doble clic no guarde dos veces
                var boton = $(this).prop('disabled', true);
                var argumentos = {
                    titulo: $('#tituloLibroInput').val(),
                    autor: $('#autorLibroInput').val(),
                    precio: $('#precioLibroInput').val(),
                    libreria: $('#libreriaLibroInput').val()
                };

                $.ajax({
                    url: '{{ url("/libros/add_libro") }}',
                    type: 'POST',
                    dataType: 'json',
                    data: argumentos
                })
                .done(function () {
                    mostrarMensaje('Libro agregado.', '#agregarLibro');
                })
                .fail(function (jqXHR) {
                    boton.prop('disabled', false);
                    mostrarError(jqXHR);
                });
            });

            // ---------- Editar, parte 1: abrir el modal con los datos ----------
            $('.edit-libro').on('click', function (event) {
                event.preventDefault();
                var idLibro = $(this).data('id');

                $.ajax({
                    url: '{{ url("/libros/editar_libro") }}/' + idLibro,
                    type: 'GET',
                    dataType: 'json'
                })
                .done(function (respuesta) {
                    $('#tituloLibroEditarInput').val(respuesta.libro.titulo);
                    $('#autorLibroEditarInput').val(respuesta.libro.autor);
                    $('#precioLibroEditarInput').val(respuesta.libro.precio);
                    $('#libreriaLibroEditarInput').val(respuesta.libro.id_libreria);

                    // le paso el ID al botón Guardar del modal
                    $('#btn_editar_libro').data('id', idLibro);
                    $('#editarLibro').modal('show');
                })
                .fail(mostrarError);
            });

            // ---------- Editar, parte 2: guardar ----------
            $('#btn_editar_libro').on('click', function (event) {
                event.preventDefault();
                if (!$(this).closest('form')[0].reportValidity()) return;

                var boton = $(this).prop('disabled', true);
                var argumentos = {
                    id: $(this).data('id'),
                    titulo: $('#tituloLibroEditarInput').val(),
                    autor: $('#autorLibroEditarInput').val(),
                    precio: $('#precioLibroEditarInput').val(),
                    libreria: $('#libreriaLibroEditarInput').val()
                };

                $.ajax({
                    url: '{{ url("/libros/guardar_edit_libro") }}',
                    type: 'POST',
                    dataType: 'json',
                    data: argumentos
                })
                .done(function () {
                    mostrarMensaje('Cambios guardados.', '#editarLibro');
                })
                .fail(function (jqXHR) {
                    boton.prop('disabled', false);
                    mostrarError(jqXHR);
                });
            });

            // ---------- Eliminar ----------
            $('.delete-libro').on('click', function (event) {
                event.preventDefault();
                var idLibro = $(this).data('id');

                if (confirm('¿Seguro que quieres eliminar este libro?')) {
                    $.ajax({
                        url: '{{ url("/libros/eliminar") }}/' + idLibro,
                        type: 'DELETE',
                        dataType: 'json'
                    })
                    .done(function (respuesta) {
                        mostrarMensaje(respuesta.mensaje);
                    })
                    .fail(mostrarError);
                }
            });
        });
    </script>
@endsection
