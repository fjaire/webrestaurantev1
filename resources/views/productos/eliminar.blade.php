@extends('layouts.app')
@section('content')
    <section class="card" style="max-width: 320px">
        <div class="card-body">
            <h4 class="card-title">Eliminar un producto</h4>
            @if (session('success'))
                <div class="alert mb-3" role="alert"
                    style="background-color: #d4f7dc; border-color: #a8e6b3; color: #1e7d34;">
                    {{ session('success') }}
                </div>
            @endif
            <form action="{{ route('productos.destroy') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="IdProducto">Id del producto:</label>
                    <input type="text" id="IdProducto" name="IdProducto" class="form-control" required>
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
                <button type="submit" class="form-control mt-2">Eliminar</button>
            </form>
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
