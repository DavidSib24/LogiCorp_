<style>
/* ==========================================================================
   1. CONTENEDOR Y TABLA ESTILO IMAGE_880A25.PNG
   ========================================================================== */
.card-table {
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #e2e8f0 !important;
}

.table-custom-striped {
    border-collapse: collapse !important;
    width: 100%;
}

/* Encabezado Superior Negro */
.table-custom-striped thead th {
    background-color: #1e293b !important; /* Negro Grafito / Slate muy oscuro */
    color: #ffffff !important;
    font-size: 0.85rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 14px 12px;
    border: 1px solid #334155 !important; /* Bordes internos oscuros para el header */
}

/* Celdas del Cuerpo */
.table-custom-striped tbody td {
    padding: 14px 12px;
    font-size: 0.92rem;
    color: #334155;
    border: 1px solid #e2e8f0 !important; /* Cuadrícula gris clara de la imagen */
}

/* Efecto Intercalado (Filas Pares con fondo gris sutil) */
.table-custom-striped tbody tr:nth-child(even) {
    background-color: #f8fafc !important; 
}

/* Efecto Intercalado (Filas Impares Blancas) */
.table-custom-striped tbody tr:nth-child(odd) {
    background-color: #ffffff !important;
}

/* Suave cambio de color al pasar el cursor */
.table-custom-striped tbody tr:hover {
    background-color: #f1f5f9 !important;
}

/* Ajustes de botones de acción basados en el ejemplo */
.table-custom-striped .btn-sm {
    font-size: 0.8rem;
    font-weight: 500;
    padding-top: 5px;
    padding-bottom: 5px;
    transition: all 0.2s ease;
}

.table-custom-striped .btn-dark {
    background-color: #1e293b;
    border-color: #1e293b;
}

.table-custom-striped .btn-dark:hover {
    background-color: #0f172a;
    border-color: #0f172a;
}

.table-custom-striped .btn-danger {
    background-color: #ef4444;
    border-color: #ef4444;
}

.table-custom-striped .btn-danger:hover {
    background-color: #dc2626;
    border-color: #dc2626;
}

/* ==========================================================================
   2. ESTILOS DEL MODAL PERSONALIZADO (COHERENTE CON LA TABLA NEGRA)
   ========================================================================== */
.custom-modal .modal-content {
    border-radius: 16px; 
    padding: 0.5rem;
    background-color: #ffffff;
}

/* Etiquetas del Formulario */
.custom-label {
    font-size: 0.875rem;
    font-weight: 600;
    color: #4a5568;
    margin-bottom: 0.4rem;
}

/* Campos de entrada (Inputs y Selects) */
.custom-input, .custom-input-icon {
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 10px !important;
    padding: 0.6rem 0.75rem;
    font-size: 0.95rem;
    color: #2d3748;
    transition: all 0.2s ease-in-out;
}

/* El enfoque cambia a juego con el tono slate/negro de la tabla */
.custom-input:focus {
    border-color: #1e293b !important; 
    box-shadow: 0 0 0 4px rgba(30, 41, 59, 0.15) !important;
    background-color: #fff;
}

/* Ajustes para los grupos de input con iconos ($ o Qty) */
.input-group .custom-input:focus + .custom-input-icon,
.custom-input-icon {
    color: #718096;
    font-size: 0.9rem;
}

/* Botón de Cancelar */
.btn-light-custom {
    background-color: #f1f5f9;
    color: #475569;
    border: none;
    border-radius: 10px;
    font-weight: 500;
    transition: background 0.2s ease;
}

.btn-light-custom:hover {
    background-color: #e2e8f0;
    color: #334155;
}

/* Botón de Guardar Principal (Negro Grafito a juego) */
.btn-action {
    background-color: #1e293b; 
    color: #ffffff;
    border: none;
    border-radius: 10px;
    font-weight: 500;
    box-shadow: 0 4px 12px rgba(30, 41, 59, 0.25);
    transition: all 0.2s ease;
}

.btn-action:hover {
    background-color: #0f172a;
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.35);
    color: #ffffff;
}

/* Estilo para los mensajes de error dinámicos */
.invalid-feedback {
    font-size: 0.8rem;
    margin-top: 0.3rem;
    font-weight: 500;
}
</style>

<!-- MODAL HTML -->
<div class="modal fade custom-modal" id="productModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg"> <!-- Centrado y más ancho -->
        <div class="modal-content shadow-lg border-0">
            
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="modalTitle">New Product</h5>
                    <p class="text-muted small mb-0">Fill in the information below to manage your inventory.</p>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-4">
                <form id="productForm">
                    @csrf
                    <input type="hidden" id="product_id" name="product_id">

                    <!-- Fila 1: Categoría y Nombre -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category_id" class="form-label custom-label">Category</label>
                            <select class="form-select custom-input" id="category_id" name="category_id">
                                <option value="">Select a category...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="error_category_id"></div>
                        </div>

                        <div class="col-md-6">
                            <label for="name" class="form-label custom-label">Product Name</label>
                            <input type="text" class="form-control custom-input" id="name" name="name" placeholder="e.g. Premium Wireless Headphones">
                            <div class="invalid-feedback" id="error_name"></div>
                        </div>
                    </div>

                    <!-- Fila 2: SKU -->
                    <div class="row g-3 mb-3">
                        <div class="col-12">
                            <label for="sku" class="form-label custom-label">SKU / Code</label>
                            <input type="text" class="form-control custom-input" id="sku" name="sku" placeholder="e.g. PROD-12345">
                            <div class="invalid-feedback" id="error_sku"></div>
                        </div>
                    </div>

                    <!-- Fila 3: Stock y Precio -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="stock" class="form-label custom-label">Stock Availability</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 custom-input-icon">Qty</span>
                                <input type="number" class="form-control custom-input border-start-0" id="stock" name="stock" min="0" placeholder="0">
                            </div>
                            <div class="invalid-feedback" id="error_stock"></div>
                        </div>

                        <div class="col-md-6">
                            <label for="price" class="form-label custom-label">Price</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 custom-input-icon">$</span>
                                <input type="number" class="form-control custom-input border-start-0" step="0.01" id="price" name="price" min="0" placeholder="0.00">
                            </div>
                            <div class="invalid-feedback" id="error_price"></div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer border-0 pt-3 pb-4 px-4 justify-content-end gap-2">
                <button type="button" class="btn btn-light-custom px-4 py-2" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-action px-4 py-2" id="saveProduct">
                    <span>Save Product</span>
                </button>
            </div>

        </div>
    </div>
</div>