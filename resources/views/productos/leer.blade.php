@extends('layouts.app')

@section('content')
    <section class="card" style="max-width: 720px">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="card-title mb-0">Lista de productos</h4>
                <button type="button" class="btn btn-primary" data-bs-toggle="dialog"
                    data-bs-target="#modalCrear">+ Crear</button>
                <a href="{{ route('productos.pdf', request('buscar') ? ['buscar' => request('buscar')] : []) }}"
                    target="_blank" class="btn btn-outline-danger">Ver PDF</a>
            </div>

            @if (session('success'))
                <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090;">
                    <div class="toast align-items-center text-bg-success border-0" id="toastSuccess" role="alert"
                        aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="4000">
                        <div class="d-flex">
                            <div class="toast-body">{{ session('success') }}</div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                                aria-label="Cerrar"></button>
                        </div>
                    </div>
                </div>
            @endif

            @if (request('buscar') && $productos->count() === 0)
                <div class="alert alert-warning">
                    No se encontraron productos para "<strong>{{ request('buscar') }}</strong>".
                    <a href="{{ route('productos.leer') }}" class="alert-link">Limpiar búsqueda</a>
                </div>
            @elseif ($productos->count() === 0)
                <p class="text-muted mb-0">No hay productos registrados.</p>
            @else
                <table class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Precio</th>
                            <th>Descuento</th>
                            <th>IVA</th>
                            <th>Imagen</th>
                            <th>Ingredientes</th>
                            <th>Fecha creación</th>
                            <th>Usuario</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($productos as $producto)
                            <tr>
                                <td>{{ $producto->id }}</td>
                                <td>{{ $producto->nombre }}</td>
                                <td>{{ $producto->descripcion }}</td>
                                <td>${{ number_format($producto->precio, 2) }}</td>
                                <td>{{ $producto->descuento }}%</td>
                                <td>{{ $producto->iva }}%</td>
                                <td>{{ $producto->ruta_imagen }}</td>
                                <td>{{ $producto->ingredientes }}</td>
                                <td>{{ $producto->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $producto->fk_usuario_id }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <form action="{{ route('productos.destroy') }}" method="POST"
                                            class="form-eliminar" data-nombre="{{ $producto->nombre }}">
                                            @csrf
                                            <input type="hidden" name="IdProducto" value="{{ $producto->id }}">
                                            <button type="submit"
                                                class="btn btn-danger btn-sm">Eliminar</button>
                                        </form>
                                        <button type="button" class="btn-solid theme-primary" data-bs-toggle="dialog"
                                            data-bs-target="#modal{{ $producto->id }}">Actualizar</button>
                                    </div>
                                </td>
                                @include('productos.actualizar')
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Paginador elegante con Bootstrap -->
                <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
                    <p class="text-muted mb-0 small">
                        Mostrando <strong>{{ $productos->firstItem() }}</strong> a
                        <strong>{{ $productos->lastItem() }}</strong> de
                        <strong>{{ $productos->total() }}</strong> productos
                    </p>
                    <nav aria-label="Paginación de productos">
                        <ul class="pagination pagination-elegant mb-0">
                            <li class="page-item {{ $productos->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $productos->previousPageUrl() }}" aria-label="Anterior">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                            @foreach ($productos->getUrlRange(1, $productos->lastPage()) as $page => $url)
                                <li class="page-item {{ $productos->currentPage() == $page ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endforeach
                            <li class="page-item {{ $productos->hasMorePages() ? '' : 'disabled' }}">
                                <a class="page-link" href="{{ $productos->nextPageUrl() }}" aria-label="Siguiente">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>

                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
            @endif

            @include('productos.crear_modal')

            @if ($errors->any() && old('nombre') !== null)
                <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090;">
                    <div class="toast align-items-center text-bg-danger border-0" id="toastErrorCrear" role="alert"
                        aria-live="assertive" aria-atomic="true" data-bs-autohide="false">
                        <div class="d-flex">
                            <div class="toast-body">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                                aria-label="Cerrar"></button>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    <style>
        .pagination-elegant .page-link {
            border: none;
            border-radius: 50px !important;
            margin: 0 3px;
            min-width: 40px;
            text-align: center;
            color: #6c757d;
            font-weight: 500;
            background-color: #f8f9fa;
            transition: all 0.3s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .pagination-elegant .page-link:hover {
            background-color: #0d6efd;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.35);
        }

        .pagination-elegant .page-item.active .page-link {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            color: #fff;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.4);
        }

        .pagination-elegant .page-item.disabled .page-link {
            background-color: #e9ecef;
            color: #adb5bd;
            box-shadow: none;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var toastEl = document.getElementById('toastSuccess');
            if (toastEl && window.bootstrap) {
                new bootstrap.Toast(toastEl).show();
            }

            // Reabrir el modal de crear si hubo errores de validación
            var modalCrear = document.getElementById('modalCrear');
            if (modalCrear && document.querySelector('.toast-container #toastErrorCrear')) {
                modalCrear.showModal();
            }

            // Confirmar antes de eliminar un producto
            document.querySelectorAll('.form-eliminar').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    if (!confirm('¿Seguro que deseas eliminar el producto "' + form.dataset.nombre + '"? Esta acción no se puede deshacer.')) {
                        e.preventDefault();
                    }
                });
            });

            // Abrir los <dialog> de actualización de productos
            document.querySelectorAll('[data-bs-toggle="dialog"]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var modal = document.querySelector(btn.getAttribute('data-bs-target'));
                    if (modal && typeof modal.showModal === 'function') {
                        modal.showModal();
                    }
                });
            });

            // Cerrar los <dialog> con el botón de cerrar (X) o "Cerrar"
            document.querySelectorAll('[data-bs-dismiss="dialog"]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var modal = btn.closest('dialog');
                    if (modal && typeof modal.close === 'function') {
                        modal.close();
                    }
                });
            });
        });
    </script>
@endpush
