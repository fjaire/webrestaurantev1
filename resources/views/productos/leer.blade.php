@extends('layouts.app')

@section('content')
    <section class="card" style="max-width: 720px">
        <div class="card-body">
            <h4 class="card-title mb-3">Lista de productos</h4>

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

            @if ($productos->isEmpty())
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
                                <td>{{ optional($producto->fecha_creacion)->format('d/m/Y H:i') }}</td>
                                <td>{{ $producto->fk_usuario_id }}</td>
                                <td><button type="button" class="btn-solid theme-primary" data-bs-toggle="dialog"
                                        data-bs-target="#modal{{ $producto->id }}">Actualizar</button></td>
                                @include('productos.actualizar')
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var toastEl = document.getElementById('toastSuccess');
            if (toastEl) {
                new bootstrap.Toast(toastEl).show();
            }
        });
    </script>
@endpush
