<!-- Dialog Crear -->
<dialog class="dialog" id="modalCrear" tabindex="-1" aria-labelledby="modalCrearTitle">
    <div class="dialog-header">
        <h1 class="dialog-title fs-5" id="modalCrearTitle">Crear producto</h1>
        <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
    </div>
    <div class="dialog-body">
        <form action="{{ route('productos.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="crear-nombre">Nombre:</label>
                <input type="text" id="crear-nombre" name="nombre" value="{{ old('nombre') }}" class="form-control"
                    required>
            </div>
            <div class="form-group">
                <label for="crear-descripcion">Descripción:</label>
                <input type="text" id="crear-descripcion" name="descripcion" value="{{ old('descripcion') }}"
                    class="form-control" required>
            </div>
            <div class="form-group">
                <label for="crear-precio">Precio:</label>
                <input type="number" step="0.01" min="0" id="crear-precio" name="precio"
                    value="{{ old('precio') }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="crear-descuento">Descuento:</label>
                <input type="number" min="0" max="100" id="crear-descuento" name="descuento"
                    value="{{ old('descuento') }}" class="form-control" placeholder="Opcional">
            </div>
            <div class="form-group">
                <label for="crear-iva">Iva:</label>
                <input type="number" min="0" max="100" step="1" id="crear-iva" name="iva"
                    value="{{ old('iva') }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="crear-ruta_imagen">Ruta imagen:</label>
                <input type="text" id="crear-ruta_imagen" name="ruta_imagen" value="{{ old('ruta_imagen') }}"
                    class="form-control" placeholder="ej: productos/pizza.jpg" required>
            </div>
            <div class="form-group">
                <label for="crear-ingredientes">Ingredientes:</label>
                <textarea id="crear-ingredientes" name="ingredientes" class="form-control" rows="3"
                    placeholder="ej: harina, tomate, queso mozzarella" required>{{ old('ingredientes') }}</textarea>
            </div>
            <div class="form-group">
                <label for="crear-created_at">Fecha creación:</label>
                <input type="datetime-local" id="crear-created_at" name="created_at"
                    value="{{ old('created_at', now()->format('Y-m-d\TH:i')) }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="crear-fk_usuario_id">Usuario:</label>
                <input type="number" id="crear-fk_usuario_id" name="fk_usuario_id"
                    value="{{ old('fk_usuario_id', auth()->id()) }}" class="form-control" min="1" step="1"
                    required>
            </div>
            <div class="d-flex gap-2 justify-content-end mt-2">
                <button type="button" class="btn-solid theme-secondary" data-bs-dismiss="dialog">Cerrar</button>
                <button type="submit" class="btn-solid theme-primary">Crear</button>
            </div>
        </form>
    </div>
</dialog>
