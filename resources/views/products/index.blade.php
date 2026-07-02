<style>
  /* --- ESTILOS DE LA VISTA PRINCIPAL --- */

/* Botón Principal (Esmeralda Vibrante y Profesional) */
.page-products .btn-action-main {
    background-color: #0d9488;
    color: #ffffff;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(13, 148, 136, 0.2);
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}
.page-products .btn-action-main:hover {
    background-color: #0f766e;
    box-shadow: 0 6px 20px rgba(13, 148, 136, 0.35);
    transform: translateY(-1px);
    color: #ffffff;
}

/* Botón de PDF (Rojo/Coral Profesional) */
.page-products .btn-pdf {
    background-color: #ef4444;
    color: #ffffff;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}
.page-products .btn-pdf:hover {
    background-color: #dc2626;
    box-shadow: 0 6px 20px rgba(239, 68, 68, 0.35);
    transform: translateY(-1px);
    color: #ffffff;
}

/* Tarjeta contenedora de la Tabla */
.card-table {
    border-radius: 16px;
    overflow: hidden;
    background: #ffffff;
    border: 1px solid #f1f5f9 !important;
}

/* Estilización Avanzada de la Tabla */
.table-custom {
    border-collapse: separate;
    border-spacing: 0;
}

.table-custom thead {
    background-color: #f8fafc;
}

.table-custom th {
    color: #475569;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    font-weight: 700;
    padding: 1.1rem 1rem;
    border-bottom: 2px solid #e2e8f0;
}

.table-custom tbody tr {
    transition: background-color 0.2s ease;
}

.table-custom tbody tr:hover {
    background-color: #f1f5f9; /* Hover un poco más marcado y limpio */
}

.table-custom td {
    padding: 1.1rem 1rem;
    border-bottom: 1px solid #e2e8f0;
    font-size: 0.92rem;
}

/* Botones de acción en formato de Bloques Coloridos y Redondeados */
.btn-icon {
    width: 36px;
    height: 36px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    border: none;
    transition: all 0.2s ease;
}

/* Botón Editar (Indigo/Azul Premium) */
.btn-icon-edit {
    background-color: #e0e7ff;
    color: #4338ca; 
}
.btn-icon-edit:hover {
    background-color: #4338ca;
    color: #ffffff;
    transform: scale(1.05);
}

/* Botón Eliminar (Rojo/Rosa Suave a Intenso) */
.btn-icon-delete {
    background-color: #fee2e2;
    color: #dc2626; 
}
.btn-icon-delete:hover {
    background-color: #dc2626;
    color: #ffffff;
    transform: scale(1.05);
}

/* Badges dinámicos estilizados (Categorías y Stock) */
.badge-category {
    background-color: #f0fdf4 !important;
    color: #166534 !important;
    border: 1px solid #bbf7d0 !important;
    font-size: 0.8rem;
}

.badge-stock-low {
    background-color: #fff1f2 !important;
    color: #9f1239 !important;
    border: 1px solid #ffe4e6 !important;
    font-size: 0.8rem;
    font-weight: 600;
}

.badge-stock-normal {
    background-color: #f0f9ff !important;
    color: #0369a1 !important;
    border: 1px solid #e0f2fe !important;
    font-size: 0.8rem;
}
</style>

@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 page-products">
    
    <!-- Encabezado de la página -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Products Inventory</h2>
            <p class="text-muted small mb-0">Monitor stock levels, pricing, and manage your catalog items.</p>
        </div>
        
        <div class="d-flex gap-2 w-100 w-sm-auto">
            <a href="{{ route('report.ruta.pdf') }}" class="btn btn-pdf d-inline-flex align-items-center px-3 py-2">
                <i class="bi bi-file-earmark-pdf me-2"></i> Monthly PDF
            </a>
            <button class="btn btn-action-main d-inline-flex align-items-center px-3 py-2" id="btnCreate">
                <i class="bi bi-plus-lg me-2"></i> New Product
            </button>
        </div>
    </div>

    <!-- Contenedor Principal (Tarjeta) -->
    <div class="card card-table border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Product Details</th>
                        <th>Category</th>
                        <th>SKU</th>
                        <th>Stock</th>
                        <th>Price</th>
                        <th class="text-end pe-4" width="140">Actions</th>
                    </tr>
                </thead>
                <tbody id="tableProducts">
                    @foreach($products as $product)
                    <tr id="row-{{ $product->id }}" class="align-middle">
                        <!-- ID -->
                        <td class="text-muted ps-4" style="font-size: 0.85rem; font-weight: 500;">
                            #{{ $product->id }}
                        </td>
                        
                        <!-- Detalles (Nombre) -->
                        <td>
                            <span class="fw-semibold text-dark d-block text-truncate" style="max-width: 250px;">
                                {{ $product->name }}
                            </span>
                        </td>
                        
                        <!-- Categoría -->
                        <td>
                            <span class="badge badge-category px-2.5 py-1.5 fw-semibold rounded-2">
                                {{ $product->category->name }}
                            </span>
                        </td>
                        
                        <!-- SKU -->
                        <td>
                            <code class="text-secondary small fw-medium">{{ $product->sku }}</code>
                        </td>
                        
                        <!-- Stock dinámico -->
                        <td>
                            @if($product->stock <= 5)
                                <span class="badge badge-stock-low px-2.5 py-1.5 rounded-2">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $product->stock }} left
                                </span>
                            @else
                                <span class="badge badge-stock-normal px-2.5 py-1.5 rounded-2">
                                    {{ $product->stock }} units
                                </span>
                            @endif
                        </td>
                        
                        <!-- Precio -->
                        <td class="fw-bold text-dark">
                            ${{ number_format($product->price, 2) }}
                        </td>
                                                
                        <!-- Acciones Coloridas -->
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <button class="btn btn-icon btn-icon-edit editBtn" data-id="{{ $product->id }}" title="Edit Product">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <button class="btn btn-icon btn-icon-delete deleteBtn" data-id="{{ $product->id }}" title="Delete Product">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

@include('products.modal')

@endsection

@section('scripts')

<script>

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
    }
});

let modal = new bootstrap.Modal(
    document.getElementById('productModal')
);

//
// =========================
// CREAR (abrir modal limpio)
// =========================
//
$('#btnCreate').click(function () {

    $('#productForm')[0].reset();
    $('#product_id').val('');
    $('.text-danger').html('');

    modal.show();
});


//
// =========================
// GUARDAR (CREATE + UPDATE)
// =========================
//
$('#saveBtn').click(function () {

    let id = $('#product_id').val();

    let url = id ? `/products/${id}` : `/products`;
    let type = id ? 'PUT' : 'POST';

    $.ajax({
        url: url,
        type: type,
        data: {
            name: $('#name').val(),
            sku: $('#sku').val(),
            stock: $('#stock').val(),
            price: $('#price').val(),
            category_id: $('#category_id').val(),
        },
        success: function (res) {

            modal.hide();

            location.reload(); // válido para prueba técnica

        },
        error: function (xhr) {

            let errors = xhr.responseJSON.errors;

            $('.text-danger').html('');

            $.each(errors, function (key, value) {
                $('#' + key + '_error').html(value[0]);
            });

        }
    });

});

$('#saveProduct').click(function () {

    let id = $('#product_id').val();

    let url = id ? `/products/${id}` : `/products`;

    let formData = {
        _token: '{{ csrf_token() }}',
        name: $('#name').val(),
        sku: $('#sku').val(),
        stock: $('#stock').val(),
        price: $('#price').val(),
        category_id: $('#category_id').val(),
    };

    if (id) {
        formData._method = 'PUT';
    }

    $.ajax({
        url: url,
        type: 'POST', 
        data: formData,

        success: function (res) {
            location.reload();
        },

        error: function (xhr) {
            console.log(xhr.responseJSON);
        }
    });

});

//
// =========================
// EDITAR
// =========================
//
$(document).on('click', '.editBtn', function () {

    let id = $(this).data('id');

    $.get(`/products/${id}`, function (data) {

        $('#product_id').val(data.id);
        $('#name').val(data.name);
        $('#sku').val(data.sku);
        $('#stock').val(data.stock);
        $('#price').val(data.price);
        $('#category_id').val(data.category_id);

        modal.show();
    });

});


//
// =========================
// ELIMINAR
// =========================
//
$(document).on('click', '.deleteBtn', function () {

    let id = $(this).data('id');

    if (!confirm('Are you sure?')) return;

    $.ajax({
        url: `/products/${id}`,
        type: 'DELETE',
        success: function () {
            $('#row-' + id).remove();
        }
    });

});

</script>

@endsection