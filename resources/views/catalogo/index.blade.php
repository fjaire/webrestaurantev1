@extends('layouts.app')

@section('titulo', 'Inventario de comidas')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h4 class="mb-0"><i class="bi bi-egg-fried me-2 text-primary"></i>Inventario de comidas</h4>
        <a href="{{ route('api.catalogo.index', $seleccion !== 'TODOS' ? ['categoria' => $seleccion] : []) }}" target="_blank"
            class="btn btn-sm btn-outline-secondary" title="Endpoint JSON del catálogo">
            <i class="bi bi-braces"></i> Ver JSON
        </a>
    </div>

    <!-- Barra de categorías -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('catalogo.index') }}"
            class="btn btn-sm rounded-pill px-3 {{ $seleccion === 'TODOS' ? 'btn-primary' : 'btn-outline-primary' }}">
            <i class="bi bi-collection me-1"></i> Todos
            <span class="badge rounded-pill text-bg-light ms-1">{{ $totalTodos }}</span>
        </a>
        @foreach ($categorias as $categoria)
            <a href="{{ route('catalogo.index', ['categoria' => $categoria->id]) }}"
                class="btn btn-sm rounded-pill px-3 {{ (string) $seleccion === (string) $categoria->id ? 'btn-primary' : 'btn-outline-primary' }}">
                {{ $categoria->nombre }}
                <span class="badge rounded-pill text-bg-light ms-1">{{ $categoria->productos()->count() }}</span>
            </a>
        @endforeach
    </div>

    @if ($productos->isEmpty())
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-1"></i>
            No hay productos
            @if ($seleccion !== 'TODOS')
                en la categoría seleccionada.
                <a href="{{ route('catalogo.index') }}" class="alert-link">Ver todos</a>
            @else
                registrados.
            @endif
        </div>
    @else
        <div class="row g-4">
            @foreach ($productos as $producto)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card h-100 shadow-sm catalogo-card">
                        <img src="{{ $producto['imagen'] }}" class="card-img-top catalogo-img"
                            alt="{{ $producto['nombre'] }}">
                        <div class="card-body d-flex flex-column">
                            <span class="badge text-bg-warning align-self-start mb-2">{{ $producto['categoria'] }}</span>
                            <h6 class="card-title mb-1">{{ $producto['nombre'] }}</h6>
                            <p class="card-text small text-muted mb-2">{{ Str::limit($producto['descripcion'], 80) }}</p>

                            <div class="mt-auto">
                                @if ($producto['descuento'] > 0)
                                    <span class="badge text-bg-danger mb-1">-{{ $producto['descuento'] }}%</span>
                                @endif
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-success fs-5">
                                        ${{ number_format($producto['precio'], 2) }}
                                    </span>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                        data-bs-target="#modalProducto{{ $producto['id'] }}">
                                        <i class="bi bi-eye"></i> Detalle
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal detalle -->
                <div class="modal fade" id="modalProducto{{ $producto['id'] }}" tabindex="-1"
                    aria-labelledby="modalProducto{{ $producto['id'] }}Label" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalProducto{{ $producto['id'] }}Label">
                                    {{ $producto['nombre'] }}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body row g-3">
                                <div class="col-md-5">
                                    <img src="{{ $producto['imagen'] }}" class="img-fluid rounded"
                                        alt="{{ $producto['nombre'] }}">
                                </div>
                                <div class="col-md-7">
                                    <span class="badge text-bg-warning mb-2">{{ $producto['categoria'] }}</span>
                                    <p class="mb-2">{{ $producto['descripcion'] }}</p>
                                    <p class="mb-2"><strong>Ingredientes:</strong> {{ $producto['ingredientes'] }}</p>
                                    <p class="mb-1">
                                        <strong>Precio:</strong>
                                        ${{ number_format($producto['precio'], 2) }}
                                        @if ($producto['descuento'] > 0)
                                            <span class="badge text-bg-danger">-{{ $producto['descuento'] }}%</span>
                                        @endif
                                    </p>
                                    <p class="mb-0"><strong>IVA:</strong> {{ $producto['iva'] }}%</p>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                <form action="{{ route('carrito.agregar', $producto['id']) }}" method="POST"
                                    class="d-flex align-items-center gap-2">
                                    @csrf
                                    <input type="number" name="cantidad" value="1" min="1" max="99"
                                        class="form-control form-control-sm text-center" style="width:80px;"
                                        aria-label="Cantidad">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-cart-plus me-1"></i> Agregar al carrito
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Paginador Bootstrap -->
        @if ($productos->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $productos->onEachSide(1)->links('pagination::bootstrap-4') }}
            </div>
        @endif
    @endif
@endsection

@push('scripts')
    <style>
        .catalogo-card {
            transition: transform .2s ease, box-shadow .2s ease;
            border: none;
        }

        .catalogo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
        }

        .catalogo-img {
            height: 170px;
            object-fit: cover;
            background: #e9ecef;
        }
    </style>
@endpush
