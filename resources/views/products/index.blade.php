<!DOCTYPE html>
<html lang="en">
    @include('layouts.head')
    <body>
        <div id="global-loader">
            <div class="whirly-loader"> </div>
        </div>

        <div class="main-wrapper">
            @include('layouts.header')
            @include('layouts.sidebar')
            <div class="page-wrapper">
                <div class="content">
                    <div class="page-header">
                        <div class="page-title">
                            <h4>Liste des Produits</h4>
                            <h6>Gerer vos Produits</h6>
                        </div>
                        <div class="page-btn">
                            <a href="{{ route('produits.create') }}" class="btn btn-added">
                                <img src="assets/img/icons/plus.svg" alt="img" class="me-2">Ajouter Produit
                            </a>
                        </div>
                    </div>
                    @include('layouts.flash')
                    <div class="card">
                        <div class="card-body">
                            <div class="table-top">
                                <div class="search-set">
                                    <div class="search-path">
                                        <a class="btn btn-filter" id="filter_search">
                                            <img src="assets/img/icons/filter.svg" alt="img">
                                            <span><img src="assets/img/icons/closes.svg" alt="img"></span>
                                        </a>
                                    </div>
                                    <div class="search-input">
                                        <a class="btn btn-searchset"><img src="assets/img/icons/search-white.svg" alt="img"></a>
                                    </div>
                                </div>
                                <div class="export-buttons" style="margin: 20px 0;">
                                    <div class="btn-group" role="group" style="display: flex; gap: 8px; flex-wrap: wrap;">
                                        <a href="{{ route('new.products.csv') }}" class="btn btn-info" target="_blank" style="display: inline-flex; align-items: center; gap: 5px;">
                                            <i class="fas fa-file-csv"></i> CSV (Ultra léger)
                                        </a>
                                        
                                        <a href="{{ route('new.products.excel') }}" class="btn btn-success" target="_blank" style="display: inline-flex; align-items: center; gap: 5px;">
                                            <i class="fas fa-file-excel"></i> Excel
                                        </a>
                                        
                                        <a href="{{ route('new.products.pdf-simple') }}" class="btn btn-warning" target="_blank" style="display: inline-flex; align-items: center; gap: 5px;">
                                            <i class="fas fa-file-pdf"></i> PDF Simple (Sans images)
                                        </a>
                                        
                                        <a href="{{ route('exports.products.html') }}" class="btn btn-danger" target="_blank" style="display: inline-flex; align-items: center; gap: 5px;">
                                            <i class="fas fa-file-pdf"></i> PDF Complet (Avec images)
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- BULK ACTIONS SECTION -->
                            <div class="bulk-actions-section" style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px; display: none;">
                                <div class="row align-items-center">
                                    <div class="col-md-4">
                                        <div class="selected-count">
                                            <strong id="selectedCount">0</strong> produit(s) sélectionné(s)
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="bulk-actions-buttons d-flex gap-3 align-items-center">
                                            <select id="bulkActionSelect" class="form-control" style="width: 250px;">
                                                <option value="">Action en masse...</option>
                                                <option value="change_images">Changer les images des produits sélectionnés</option>
                                                <option value="delete">Supprimer sélection</option>
                                            </select>
                                            <button id="applyBulkAction" class="btn btn-primary" disabled>
                                                Appliquer
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- MODAL FOR BULK IMAGE UPLOAD (Individual for each product) -->
                            <div class="modal fade" id="bulkImageModal" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Changer les images en masse</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form id="bulkImageForm" enctype="multipart/form-data">
                                                @csrf
                                                <div class="alert alert-info">
                                                    <i class="fas fa-info-circle"></i> Sélectionnez une image pour chaque produit ci-dessous
                                                </div>
                                                <div id="productsImageList" style="max-height: 500px; overflow-y: auto;">
                                                    <!-- Products will be listed here dynamically -->
                                                </div>
                                            </form>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                            <button type="button" class="btn btn-primary" id="submitBulkImages">Mettre à jour les images</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body border-top" id="filter_inputs" style="display: none;">
                                <form action="{{ route('produits.index') }}" method="GET">
                                    @csrf
                                    <div class="row">
                                        <div class="col-lg-4 col-sm-6 col-12">
                                            <div class="form-group">
                                                <input type="text" name="libelle" value="{{ request('libelle') }}" placeholder="libelle" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-sm-6 col-12">
                                            <div class="form-group">
                                                <select name="category_id" id="category_id" class="form-control">
                                                    <option value="">Selectionner Category</option>
                                                    @foreach ($categories as $item)
                                                    <option value="{{ $item->id }}" {{ request('category_id') == $item->id ? 'selected' : '' }}>{{ $item->slug }} </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-sm-6 col-12 d-flex align-items-center">
                                            <div class="form-group d-flex">
                                                <button type="submit" class="btn btn-filters me-2"><img src="assets/img/icons/search-whites.svg" alt="img"></button>
                                                <a href="{{ route('produits.index') }}" class="btn btn-secondary">Reset</a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="table-responsive">
                                <table class="table datanew" id="productsTable">
                                    <thead>
                                        <tr>
                                            <th>
                                                <input type="checkbox" id="selectAll" style="width: 20px; height: 20px; cursor: pointer;">
                                            </th>
                                            <th>Date d'ajout</th>
                                            <th>Nom Produit</th>
                                            <th>Identifiant Stock</th>
                                            <th>Category</th>
                                            <th>Qtité en Stock</th>
                                            <th>Prix Achat (FG)</th>
                                            <th>Prix Revient (FG)</th>
                                            <th>Prix Vente (FG)</th>
                                            <th>Image</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($allProducts as $dataItem)
                                            @php
                                                if ($userStoreId) {
                                                    $store = $dataItem->stores()->where('store_id', $userStoreId)->first();
                                                    $quantity = $store ? $store->pivot->quantity : 0;
                                                } else {
                                                    $quantity = $dataItem->stores->sum('pivot.quantity');
                                                }
                                            @endphp
                                            <tr data-product-id="{{ $dataItem->id }}" data-product-name="{{ $dataItem->libelle }}">
                                                <td style="text-align: center;">
                                                    <input type="checkbox" class="product-checkbox" value="{{ $dataItem->id }}" style="width: 18px; height: 18px; cursor: pointer;">
                                                </td>
                                                <td style="min-width: 120px;">
                                                    {{ $dataItem->updated_at }}
                                                </td>
                                                <td style="font-weight: 500;">{{ $dataItem->libelle }}</td>
                                                <td><span class="badge bg-secondary">{{ $dataItem->sku }}</span></td>
                                                <td>
                                                    @foreach ($dataItem->categories as $category)
                                                        <span class="badge bg-info">{{ $category->slug }}</span>
                                                    @endforeach
                                                </td>
                                                <td>
                                                    @php
                                                        $stockClass = $quantity <= 0 ? 'text-danger fw-bold' : ($quantity <= 10 ? 'text-warning fw-bold' : 'text-success fw-bold');
                                                    @endphp
                                                    <span class="{{ $stockClass }}">
                                                        {{ number_format($quantity, 0, ',', ' ') }} 
                                                        <span style="font-size: 10px;">PCS</span>
                                                    </span>
                                                </td>
                                                <td class="amount">
                                                    {{ number_format($dataItem->price, 0, ',', ' ') }} FG
                                                </td>
                                                <td class="amount">
                                                    @if($dataItem->price_sale)
                                                        {{ number_format($dataItem->price_sale, 0, ',', ' ') }} FG
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="amount">
                                                    @if($dataItem->price_vente)
                                                        {{ number_format($dataItem->price_vente, 0, ',', ' ') }} FG
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="product-image-cell">
                                                    @if($dataItem->image && file_exists(public_path('products/' . $dataItem->image)))
                                                        <img src="{{ asset('products/' . $dataItem->image) }}" alt="product" class="product-image" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                                    @else
                                                        <div class="no-image-placeholder" style="width: 60px; height: 60px; background: #f5f5f5; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                            <i class="fas fa-image text-muted" style="font-size: 20px;"></i>
                                                        </div>
                                                    @endif
                                                </td>
                                                <td style="min-width: 100px;">
                                                    <a class="me-2" href="{{ route('produits.edit', $dataItem->id) }}" title="Modifier">
                                                        <img src="{{ asset('assets/img/icons/edit.svg') }}" alt="edit">
                                                    </a>
                                                    <a
                                                        type="button"
                                                        class="deleteButtionItem"
                                                        data-bs-toggle="modal"
                                                        data-slug="{{ $dataItem->sku }}"
                                                        data-bs-target="#confirmDeleteModal"
                                                        onclick="setDeleteFormAction('{{ route('produits.destroy', $dataItem->id) }}')"
                                                        title="Supprimer">
                                                        <img src="assets/img/icons/delete.svg" alt="delete">
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <style>
            /* Table styling improvements */
            .table thead th {
                background-color: #f8f9fa;
                font-weight: 600;
                font-size: 12px;
                padding: 12px 10px;
                white-space: nowrap;
            }
            
            .table tbody td {
                vertical-align: middle;
                padding: 12px 10px;
                font-size: 12px;
            }
            
            /* Amount columns */
            .amount {
                font-weight: 600;
                color: #2c3e50;
            }
            
            /* Badge styling */
            .badge {
                padding: 5px 10px;
                font-weight: 500;
                font-size: 11px;
                border-radius: 20px;
            }
            
            .badge-secondary {
                background-color: #6c757d;
                color: white;
            }
            
            .badge-info {
                background-color: #17a2b8;
                color: white;
            }
            
            /* Stock colors */
            .text-success {
                color: #28a745 !important;
            }
            
            .text-warning {
                color: #ffc107 !important;
            }
            
            .text-danger {
                color: #dc3545 !important;
            }
            
            /* Image styling */
            .product-image {
                width: 60px;
                height: 60px;
                object-fit: cover;
                border-radius: 8px;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                transition: transform 0.2s ease;
            }
            
            .product-image:hover {
                transform: scale(1.5);
                z-index: 10;
                position: relative;
                box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            }
            
            /* Action buttons */
            .table tbody td a {
                display: inline-block;
                transition: transform 0.2s ease;
            }
            
            .table tbody td a:hover {
                transform: scale(1.1);
            }
            
            /* Row hover effect */
            .table tbody tr:hover {
                background-color: #f5f5f5;
                transition: background-color 0.2s ease;
            }
            
            /* Button group styling */
            .btn-group {
                display: flex;
                gap: 10px;
                flex-wrap: wrap;
            }
            
            .btn-group .btn {
                padding: 8px 16px;
                font-size: 12px;
                border-radius: 6px;
            }
            
            /* Responsive table */
            @media (max-width: 768px) {
                .table-responsive {
                    overflow-x: auto;
                }
                
                .table thead th,
                .table tbody td {
                    white-space: nowrap;
                }
            }
            
            .bulk-actions-section {
                transition: all 0.3s ease;
            }
            
            .product-checkbox {
                cursor: pointer;
            }
            
            #selectAll {
                cursor: pointer;
            }
            
            .selected-row {
                background-color: #e7f3ff !important;
            }
            
            .product-image-upload-item {
                padding: 15px;
                border: 1px solid #dee2e6;
                border-radius: 8px;
                margin-bottom: 15px;
                background: #fff;
            }
            
            .product-image-upload-item img {
                width: 80px;
                height: 80px;
                object-fit: cover;
                border-radius: 8px;
            }
            
            .image-preview {
                margin-top: 10px;
                max-width: 150px;
            }
            
            .image-preview img {
                width: 100%;
                height: auto;
                border-radius: 8px;
                border: 2px solid #ddd;
            }
        </style>
        
        @include('layouts.scripts')
        @include('layouts.delete')
        @include('products.delete')
        
        <script>
            $(document).ready(function() {
                let selectedProducts = [];
                
                function updateSelectedProducts() {
                    selectedProducts = [];
                    $('.product-checkbox:checked').each(function() {
                        let productId = $(this).val();
                        let productName = $(this).closest('tr').data('product-name');
                        let currentImage = $(this).closest('tr').find('.product-image').attr('src') || null;
                        selectedProducts.push({
                            id: productId,
                            name: productName,
                            currentImage: currentImage
                        });
                    });
                    
                    let count = selectedProducts.length;
                    $('#selectedCount').text(count);
                    
                    if (count > 0) {
                        $('.bulk-actions-section').slideDown();
                        $('#applyBulkAction').prop('disabled', false);
                        
                        $('.product-checkbox').each(function() {
                            if($(this).is(':checked')) {
                                $(this).closest('tr').addClass('selected-row');
                            } else {
                                $(this).closest('tr').removeClass('selected-row');
                            }
                        });
                    } else {
                        $('.bulk-actions-section').slideUp();
                        $('#applyBulkAction').prop('disabled', true);
                        $('tr').removeClass('selected-row');
                    }
                    
                    let totalCheckboxes = $('.product-checkbox').length;
                    let checkedCheckboxes = $('.product-checkbox:checked').length;
                    $('#selectAll').prop('checked', totalCheckboxes === checkedCheckboxes);
                    $('#selectAll').prop('indeterminate', checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes);
                }
                
                $('#selectAll').change(function() {
                    $('.product-checkbox').prop('checked', $(this).prop('checked'));
                    updateSelectedProducts();
                });
                
                $(document).on('change', '.product-checkbox', function() {
                    updateSelectedProducts();
                });
                
                $('#applyBulkAction').click(function() {
                    let action = $('#bulkActionSelect').val();
                    
                    if (!action) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Attention',
                            text: 'Veuillez sélectionner une action',
                            confirmButtonText: 'OK'
                        });
                        return;
                    }
                    
                    if (selectedProducts.length === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Attention',
                            text: 'Veuillez sélectionner au moins un produit',
                            confirmButtonText: 'OK'
                        });
                        return;
                    }
                    
                    if (action === 'change_images') {
                        // Build the product list with individual image inputs
                        let productsHtml = '';
                        selectedProducts.forEach((product, index) => {
                            productsHtml += `
                                <div class="product-image-upload-item" data-product-id="${product.id}">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <strong>${product.name}</strong>
                                            <div class="mt-2">
                                                ${product.currentImage ? 
                                                    `<img src="${product.currentImage}" alt="Current image" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">` : 
                                                    `<div class="no-image-placeholder" style="width: 80px; height: 80px; background: #f5f5f5; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-image text-muted"></i>
                                                    </div>`
                                                }
                                                <small class="d-block text-muted mt-1">Image actuelle</small>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <label>Nouvelle image</label>
                                            <input type="file" class="form-control product-image-input" name="images[${product.id}]" accept="image/*" data-product-id="${product.id}">
                                            <div class="image-preview mt-2" id="preview-${product.id}"></div>
                                            <small class="text-muted">Laissez vide pour conserver l'image actuelle</small>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        
                        $('#productsImageList').html(productsHtml);
                        
                        // Add preview functionality for each file input
                        $(document).off('change', '.product-image-input').on('change', '.product-image-input', function() {
                            const file = this.files[0];
                            const productId = $(this).data('product-id');
                            const previewDiv = $(`#preview-${productId}`);
                            
                            if (file) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    previewDiv.html(`
                                        <div class="alert alert-success" style="padding: 8px;">
                                            <i class="fas fa-check-circle"></i> Image sélectionnée: ${file.name}
                                            <br>
                                            <img src="${e.target.result}" style="max-width: 100px; margin-top: 5px; border-radius: 5px;">
                                        </div>
                                    `);
                                };
                                reader.readAsDataURL(file);
                            } else {
                                previewDiv.html('');
                            }
                        });
                        
                        $('#bulkImageModal').modal('show');
                    } else if (action === 'delete') {
                        Swal.fire({
                            title: 'Confirmation',
                            text: `Êtes-vous sûr de vouloir supprimer ${selectedProducts.length} produit(s) ?`,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#3085d6',
                            confirmButtonText: 'Oui, supprimer',
                            cancelButtonText: 'Annuler'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                bulkDeleteProducts();
                            }
                        });
                    }
                });
                
                // Submit bulk images
                $('#submitBulkImages').click(function() {
                    let formData = new FormData();
                    let hasImages = false;
                    
                    // Collect all images that were selected
                    $('.product-image-input').each(function() {
                        let productId = $(this).data('product-id');
                        let file = $(this)[0].files[0];
                        
                        if (file) {
                            formData.append(`images[${productId}]`, file);
                            hasImages = true;
                        }
                    });
                    
                    if (!hasImages) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Attention',
                            text: 'Veuillez sélectionner au moins une image à télécharger',
                            confirmButtonText: 'OK'
                        });
                        return;
                    }
                    
                    formData.append('product_ids', JSON.stringify(selectedProducts.map(p => p.id)));
                    formData.append('_token', '{{ csrf_token() }}');
                    
                    Swal.fire({
                        title: 'Chargement...',
                        text: 'Mise à jour des images en cours',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    $.ajax({
                        url: '{{ route("products.bulk.update.images") }}',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            Swal.close();
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Succès',
                                    text: response.message,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    location.reload();
                                });
                            }
                        },
                        error: function(xhr) {
                            Swal.close();
                            Swal.fire({
                                icon: 'error',
                                title: 'Erreur',
                                text: xhr.responseJSON?.message || 'Une erreur est survenue',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                });
                
                function bulkDeleteProducts() {
                    let productIds = selectedProducts.map(p => p.id);
                    
                    Swal.fire({
                        title: 'Chargement...',
                        text: 'Suppression en cours',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    $.ajax({
                        url: '{{ route("products.bulk.delete") }}',
                        type: 'POST',
                        data: {
                            product_ids: productIds,
                            _token: '{{ csrf_token() }}',
                            _method: 'DELETE'
                        },
                        success: function(response) {
                            Swal.close();
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Succès',
                                    text: response.message,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    location.reload();
                                });
                            }
                        },
                        error: function(xhr) {
                            Swal.close();
                            Swal.fire({
                                icon: 'error',
                                title: 'Erreur',
                                text: xhr.responseJSON?.message || 'Une erreur est survenue',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        </script>
    </body>
</html>