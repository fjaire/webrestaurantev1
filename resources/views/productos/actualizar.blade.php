<!-- Dialog -->
<dialog class="dialog" id="modal{{ $producto->id }}" tabindex="-1" aria-labelledby="modalTitle{{ $producto->id }}">
    <div class="dialog-header">
        <h1 class="dialog-title fs-5" id="modalTitle{{ $producto->id }}">Actualizar producto</h1>
        <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
    </div>
    <div class="dialog-body">
        <form action="{{ route('productos.update', $producto) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" value="{{ $producto->nombre }}" class="form-control"
                    required>
            </div>
            <div class="form-group">
                <label for="descripcion">Descripción:</label>
                <input type="text" id="descripcion" name="descripcion" value="{{ $producto->descripcion }}"
                    class="form-control" required>
            </div>
            <div class="form-group">
                <label for="precio">Precio:</label>
                <input type="number" step="0.01" min="0" id="precio" name="precio"
                    value="{{ $producto->precio }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="descuento">Descuento:</label>
                <input type="number" min="0" max="100" id="descuento" name="descuento"
                    value="{{ $producto->descuento }}" class="form-control" placeholder="Opcional">
            </div>
            <div class="form-group">
                <label for="iva">Iva:</label>
                <input type="number" min="0" max="100" step="1" id="iva" name="iva"
                    value="{{ $producto->iva }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="ruta_imagen">Ruta imagen:</label>
                <input type="text" id="ruta_imagen" name="ruta_imagen" value="{{ $producto->ruta_imagen }}"
                    class="form-control" placeholder="ej: productos/pizza.jpg" required>
            </div>
            <div class="form-group">
                <label for="ingredientes">Ingredientes:</label>
                <textarea id="ingredientes" name="ingredientes" class="form-control" rows="3"
                    placeholder="ej: harina, tomate, queso mozzarella" required>{{ $producto->ingredientes }}</textarea>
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
            <div class="form-group">
                <label for="created_at">Fecha creación:</label>
                <input type="datetime-local" id="created_at" name="created_at"
                    value="{{ $producto->created_at?->format('Y-m-d\TH:i') }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="fk_usuario_id">Usuario:</label>
                <input type="number" id="fk_usuario_id" name="fk_usuario_id" value="{{ $producto->fk_usuario_id }}"
                    class="form-control" min="1" step="1" required>
            </div>
            <div class="d-flex gap-2 justify-content-end mt-2">
                <button type="button" class="btn-solid theme-secondary" data-bs-dismiss="dialog">Cerrar</button>
                <button type="submit" class="btn-solid theme-primary">Actualizar</button>
            </div>
        </form>
    </div>
</dialog>
