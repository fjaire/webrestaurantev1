@extends('layouts.app')
@section('content')
    <section class="card" style="max-width: 320px">
        <div class="card-body">
            <h4 class="card-title">Anadir un producto</h4>
            @if (session('success'))
                <div class="alert mb-3" role="alert"
                    style="background-color: #d4f7dc; border-color: #a8e6b3; color: #1e7d34;">
                    {{ session('success') }}
                </div>
            @endif
            <form action="{{ route('productos.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nombre">Nombre:</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="descripcion">Descripción:</label>
                    <input type="text" id="descripcion" name="descripcion" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="precio">Precio:</label>
                    <input type="number" step="0.01" min="0" id="precio" name="precio" class="form-control"
                        required>
                </div>
                <div class="form-group">
                    <label for="precio">Descuento:</label>
                    <input type="number" min="0" max="100" id="descuento" name="descuento" class="form-control"
                        placeholder="Opcional">
                </div>
                <div class="form-group">
                    <label for="iva">Iva:</label>
                    <input type="number" min="0" max="100" step="1" id="iva" name="iva"
                        class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="ruta_imagen">Ruta imagen:</label>
                    <input type="text" id="ruta_imagen" name="ruta_imagen" class="form-control"
                        placeholder="ej: productos/pizza.jpg" required>
                </div>
                <div class="form-group">
                    <label for="ingredientes">Ingredientes:</label>
                    <textarea id="ingredientes" name="ingredientes" class="form-control" rows="3"
                        placeholder="ej: harina, tomate, queso mozzarella" required></textarea>
                </div>
                @if (isset($errors) && $errors->any())
                    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090;">
                        <div class="toast align-items-center text-bg-danger border-0" id="toastError" role="alert"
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
        <div class="form-group">
            <label for="created_at">Fecha creación:</label>
            <input type="datetime-local" id="created_at" name="created_at" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="fk_usuario_id">Usuario:</label>
            <input type="number" id="fk_usuario_id" name="fk_usuario_id" class="form-control" min="1" step="1"
                required>
        </div>
        <button type="submit" class="form-control">Guardar</button>
        </form>
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            ['toastSuccess', 'toastError'].forEach(function(id) {
                var toastEl = document.getElementById(id);
                if (toastEl) {
                    new bootstrap.Toast(toastEl).show();
                }
            });
        });
    </script>
@endpush
