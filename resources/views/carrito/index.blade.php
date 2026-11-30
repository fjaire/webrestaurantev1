@extends('layouts.app')

@section('titulo', 'Carrito de compras')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h4 class="mb-0"><i class="bi bi-cart3 me-2 text-primary"></i>Carrito de compras</h4>
        <a href="{{ route('catalogo.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-arrow-left me-1"></i> Seguir comprando
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    @if (empty($items))
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-1"></i>
            Tu carrito está vacío.
            <a href="{{ route('catalogo.index') }}" class="alert-link">Ir al catálogo</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th class="text-center">Precio unit.</th>
                                    <th class="text-center">Cantidad</th>
                                    <th class="text-end">Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    @php
                                        $precioConDescuento = $item['precio'] * (1 - $item['descuento'] / 100);
                                        $subtotalItem = $precioConDescuento * $item['cantidad'];
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ $item['imagen'] ?? asset('images/no-image.png') }}"
                                                    alt="{{ $item['nombre'] }}"
                                                    style="width:56px;height:56px;object-fit:cover;border-radius:8px;background:#e9ecef;">
                                                <div>
                                                    <div class="fw-semibold">{{ $item['nombre'] }}</div>
                                                    @if ($item['descuento'] > 0)
                                                        <span class="badge text-bg-danger">-{{ $item['descuento'] }}%</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @if ($item['descuento'] > 0)
                                                <span class="text-muted text-decoration-line-through small">
                                                    ${{ number_format($item['precio'], 2) }}
                                                </span>
                                                <br>
                                            @endif
                                            ${{ number_format($precioConDescuento, 2) }}
                                        </td>
                                        <td class="text-center" style="width:160px;">
                                            <form action="{{ route('carrito.actualizar', $item['id']) }}" method="POST"
                                                class="d-flex justify-content-center align-items-center gap-1">
                                                @csrf
                                                <input type="number" name="cantidad" value="{{ $item['cantidad'] }}"
                                                    min="1" max="99" class="form-control form-control-sm text-center"
                                                    style="width:70px;">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                    title="Actualizar cantidad">
                                                    <i class="bi bi-arrow-repeat"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-end fw-bold text-success">
                                            ${{ number_format($subtotalItem, 2) }}
                                        </td>
                                        <td class="text-end">
                                            <form action="{{ route('carrito.eliminar', $item['id']) }}" method="POST"
                                                class="form-eliminar-carrito" data-nombre="{{ $item['nombre'] }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    title="Quitar del carrito">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <form action="{{ route('carrito.vaciar') }}" method="POST" class="form-vaciar-carrito">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-x-circle me-1"></i> Vaciar carrito
                            </button>
                        </form>
                        <span class="text-muted small">
                            {{ array_sum(array_column($items, 'cantidad')) }} artículo(s) en el carrito
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-white"><strong>Resumen del pedido</strong></div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">IVA (15%)</span>
                            <span>${{ number_format($iva, 2) }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fs-5 fw-bold">
                            <span>Total</span>
                            <span class="text-success">${{ number_format($total, 2) }}</span>
                        </div>
                        <button type="button" class="btn btn-primary w-100 mt-3" disabled
                            title="Función de pago próximamente">
                            <i class="bi bi-credit-card me-1"></i> Proceder al pago
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.form-eliminar-carrito').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    if (!confirm('¿Quitar "' + form.dataset.nombre + '" del carrito?')) {
                        e.preventDefault();
                    }
                });
            });
            document.querySelectorAll('.form-vaciar-carrito').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    if (!confirm('¿Vaciar todo el carrito?')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
@endpush
