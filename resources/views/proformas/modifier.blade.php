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
                        <h4>Ajout Proforma</h4>
                    </div>
                    <div class="page-btn">
                        <a href="{{ url()->previous() }}" class="btn btn-added">
                            <img src="{{ asset('assets/img/icons/return1.svg') }}" alt="img" class="me-2">
                        </a>
                    </div>
                </div>
                @include('layouts.flash')
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('commandes.update', $achat->id) }}" id="commandForm" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <input type="text" id="proformaId" name="proformaId" value="{{ $achat->id }}" hidden>
                                <div class="col-lg-3 col-sm-3 col-12">
                                    <div class="form-group">
                                        <label for="identifier">Identifier</label>
                                        <input type="text" name="identifier" id="identifier" class="form-control" value="{{ $achat->identifier }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-3 col-6">
                                    <div class="form-group">
                                        <label for="store_id">Magasin</label>
                                        <select name="store_id" id="store_id" class="form-control">
                                            @if ($userStoreId)
                                                <option value="{{ $userStoreId }}" {{ $achat->store_id == $userStoreId ? 'selected' : '' }}>{{ App\Models\Store::find($userStoreId)->store_name }}</option>
                                            @else
                                                @foreach ($shops as $item)
                                                    <option value="{{ $item->id }}" {{ $achat->store_id == $item->id ? 'selected' : '' }}>{{ $item->store_name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('store_id')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-3 col-6">
                                    <div class="form-group">
                                        <label for="currency">Monnaie</label>
                                        <input type="text" name="currency" id="currency" class="form-control" value="{{ $achat->currency }}" readonly>
                                        @error('currency')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-3 col-6">
                                    <div class="form-group">
                                        <label for="taux">Taux de change FG</label>
                                        <input type="text" class="form-control" id="taux" name="taux" placeholder="Taux de change" value="{{ old('taux', $achat->taux ?? 1) }}">
                                        @error('taux')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-3 col-12">
                                    <div class="form-group">
                                        <label for="date_achat">Date d'achat</label>
                                        <input type="date" class="form-control" id="date_achat" name="date_achat" placeholder="Date d'achat" value="{{ old('date_achat', $achat->date_achat) }}">
                                        @error('date_achat')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-3 col-12">
                                    <div class="form-group">
                                        <label for="shippment">Frais total</label>
                                        <input type="text" class="form-control" id="shippment" name="shippment" placeholder="Frais total" value="{{ old('shippment', $achat->shippment) }}">
                                        @error('shippment')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-3 col-12">
                                    <div class="form-group">
                                        <label for="total_cbm">Total CBM</label>
                                        <input type="text" class="form-control" id="total_cbm" name="total_cbm" placeholder="Total CBM" value="{{ old('total_cbm', $achat->total_cbm) }}">
                                        @error('total_cbm')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div  class="col-lg-3 col-sm-3 col-12">
                                    <div class="form-group">
                                        <label for="commission">% vente</label>
                                        <input type="text" class="form-control" id="commission" name="commission" placeholder="Commission" value="{{ old('commission', $achat->commission) }}">
                                        @error('commission')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Table for adding products dynamically -->
                            <div class="row">
                                <div class="table-responsive mb-3">
                                    <table class="table" id="orderTable">
                                        <thead>
                                            <tr>
                                                <th>Product Name</th>
                                                <th>Cartons</th>
                                                <th>Qty/Ctn</th>
                                                <th>Cbm</th>
                                                <th>P Achat <span id="monnaie_info">{{ $achat->currency }}</span></th></th>
                                                <th>P Achat FG</th>
                                                <th>Prix Revient</th>
                                                <th>Prix Vente</th>
                                                <th>Subtotal</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="orderTableBody">
                                            @foreach ($achat->ligneCommandes as $index => $ligne)
                                            <tr data-ligne-id="{{ $ligne->id }}">
                                                <td>
                                                    <input type="text" name="products[{{ $ligne->id }}][productName]" class="form-control productName" value="{{ $ligne->product->libelle }}">
                                                    <input type="hidden" name="products[{{ $ligne->id }}][ligne_id]" value="{{ $ligne->id }}">
                                                </td>
                                                <td><input type="text" name="products[{{ $ligne->id }}][cartons]" class="form-control cartons" value="{{ $ligne->cartons }}"></td>
                                                <td><input type="text" name="products[{{ $ligne->id }}][qty_per_ctn]" class="form-control qty_per_ctn" value="{{ $ligne->product->qtityCtn }}"></td>
                                                <td><input type="text" name="products[{{ $ligne->id }}][cbm]" class="form-control cbm" value="{{ $ligne->product->cbm }}" required></td>
                                                <td><input type="text" name="products[{{ $ligne->id }}][unit_price_monnaie]" class="form-control unit_price_monnaie" value="{{ $ligne->unit_price_purchase / ($achat->taux ?? 1) }}" required></td>
                                                <td><input type="text" name="products[{{ $ligne->id }}][unit_price_purchase]" class="form-control unit_price_purchase" value="{{ $ligne->unit_price_purchase }}" readonly></td>
                                                <td><input type="text" name="products[{{ $ligne->id }}][unit_price_sale]" class="form-control unit_price_sale" value="{{ $ligne->unit_price_sale }}" required></td>
                                                <td><input type="text" name="products[{{ $ligne->id }}][ctn_price_sale]" class="form-control ctn_price_sale" value="{{ $ligne->ctn_price_sale }}" required></td>
                                                <td><input type="text" name="products[{{ $ligne->id }}][subtotal]" class="form-control subtotal" value="{{ $ligne->total_price_purchase }}" readonly></td>
                                                <td><a href="javascript:void(0);" class="btn btn-danger removeRowButton"><i class="fas fa-trash-alt"></i></a></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th class="text-right"><strong>TOTAL</strong></th>
                                                <th id="totalCarton" class="text-right" style="font-weight:bold;">{{ $achat->total_ctns }}</th>
                                                <th id="totalPcs" class="text-right" style="font-weight:bold;">{{ $achat->total_pcs }}</th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th id="totalSubtotal" class="text-right" style="font-weight:bold;">{{ number_format($achat->total_amount, 2) }}</th>
                                                <input type="hidden" name="total_subtotal" id="total_subtotal" value="{{ $achat->total_amount }}" />
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <!-- Add Row Button -->
                            <div class="row">
                                <div class="col-lg-12">
                                    <a href="javascript:void(0);" class="btn btn-primary" id="addRowButton">Ajouter une ligne</a>
                                </div>
                            </div>

                            <!-- Submit / Cancel -->
                            <div class="col-lg-12 mt-3">
                                <button type="submit" id="submitFormbutton" class="btn btn-submit me-2">Soumettre</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Confirmation Modal -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="confirmationModalLabel">Confirm Action</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            Voulez-vous vraiment annuler?
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
            <button type="button" class="btn btn-danger" id="confirmCancel">Oui, Annuler</button>
          </div>
        </div>
      </div>
    </div>
    <!-- Alert Modal -->
    <div class="modal fade" id="alertModal" tabindex="-1" aria-labelledby="alertModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="alertModalLabel">Avertissement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Veuillez entrer la commission, ou frais supp avant de soumettre.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="alertModalImage" tabindex="-1" aria-labelledby="alertModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="alertModalLabel">INFORMATION</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">X</button>
                </div>
                <div class="modal-body">
                    <p id="modalMessage"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" id="closeModalBtn" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Preloader Overlay -->
    <div id="preloaderOverlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
        <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%);">
            <div class="spinner-border text-primary" role="status" style="width:3rem; height:3rem;">
                <span class="visually-hidden">Chargement</span>
            </div>
            <p class="mt-3">Veuillez Patienter!</p>
        </div>
    </div>

    @include('layouts.scripts')
    <!-- JavaScript for Modal and Table Management -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Add this at the beginning of your script section, before document.addEventListener
        const proformaTrans = {
            successMessage: "Mise à jour effectuée avec succès!",
            defaultErrorMessage: "Une erreur est survenue. Veuillez réessayer.",
            loading: "Chargement...",
            pleaseWait: "Veuillez patienter..."
        };
        let allowLeave = false;
        const leaveBtn = document.getElementById('leave-page-btn');
        const confirmBtn = document.getElementById('confirm-leave');
        let targetUrl = '';

        window.addEventListener('beforeunload', function (e) {
            if (!allowLeave) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        if (leaveBtn) {
            leaveBtn.addEventListener('click', function (e) {
                e.preventDefault();
                targetUrl = leaveBtn.getAttribute('href');
                const modal = new bootstrap.Modal(document.getElementById('leaveConfirmModal'));
                modal.show();
            });
        }

        if (confirmBtn) {
            confirmBtn.addEventListener('click', function () {
                allowLeave = true;
                window.location.href = targetUrl;
            });
        }

        // Track deleted rows
        let deletedRows = [];

        // Function to update subtotal
        function updateSubtotal(row) {
            const cartons = parseFloat(row.querySelector('.cartons').value) || 0;
            const qtyPerCtn = parseFloat(row.querySelector('.qty_per_ctn').value) || 1;
            const price = parseFloat(row.querySelector('.unit_price_purchase').value) || 0;
            const subtotal = cartons * price * qtyPerCtn;
            const subtotalField = row.querySelector('.subtotal');
            if (subtotalField) {
                subtotalField.value = subtotal.toFixed(2);
            }
            updateTotal();
        }

        // Update purchase price based on currency and exchange rate
        function updatePurchasePrice(row) {
            const taux = parseFloat(document.getElementById('taux').value) || 1;
            const monnaiePrice = parseFloat(row.querySelector('.unit_price_monnaie').value) || 0;
            const purchasePrice = monnaiePrice * taux;
            row.querySelector('.unit_price_purchase').value = purchasePrice.toFixed(2);
            
            // After updating purchase price, recalculate sale price and subtotal
            updateSalePrice(row);
            updateSubtotal(row);
        }

        // Update sale price based on purchase price, shipping, and CBM
        function updateSalePrice(row) {
            const purchasePrice = parseFloat(row.querySelector('.unit_price_purchase').value) || 0;
            const shipping = parseFloat(document.getElementById('shippment').value) || 0;
            const cbm = parseFloat(row.querySelector('.cbm').value) || 0;
            const totalCbm = parseFloat(document.getElementById('total_cbm').value) || 1;
            const qtyPerCtn = parseFloat(row.querySelector('.qty_per_ctn').value) || 1;
            const commission = parseFloat(document.getElementById('commission').value) || 0;
            const commissionDecimal = commission / 100;
            // Calculate cost per unit: (shipping / total CBM) * (CBM per carton / quantity per carton)
            const shippingCostPerUnit = totalCbm > 0 ? (shipping / totalCbm) * (cbm / qtyPerCtn) : 0;
            const salePrice = purchasePrice + shippingCostPerUnit;
            const unitSaleWithCommission = salePrice * (1 + commissionDecimal);
            const ctnPrice = salePrice * qtyPerCtn;
            
            row.querySelector('.unit_price_sale').value = salePrice.toFixed(0);
            row.querySelector('.ctn_price_sale').value = unitSaleWithCommission.toFixed(0);
        }

        document.getElementById('commission')?.addEventListener('input', function() {
            document.querySelectorAll('#orderTable tbody tr').forEach(row => {
                updateSalePrice(row);
                updateSubtotal(row);
            });
            updateTotal();
        });

        // Update everything when cartons, CBM, or qty changes
        function updateRowCalculations(row) {
            updateSalePrice(row);
            updateSubtotal(row);
        }

        function updateTotal() {
            let totalCartons = 0, totalPcs = 0, totalSubtotal = 0;
            document.querySelectorAll('#orderTableBody tr').forEach(row => {
                const cartons = parseFloat(row.querySelector('.cartons').value) || 0;
                const qtyPerCtn = parseFloat(row.querySelector('.qty_per_ctn').value) || 0;
                const subtotal = parseFloat(row.querySelector('.subtotal').value) || 0;
                totalCartons += cartons;
                totalPcs += cartons * qtyPerCtn;
                totalSubtotal += subtotal;
            });
            document.getElementById('totalCarton').textContent = totalCartons;
            document.getElementById('totalPcs').textContent = totalPcs;
            document.getElementById('totalSubtotal').textContent = totalSubtotal.toFixed(2);
            document.getElementById('total_subtotal').value = totalSubtotal.toFixed(2);
        }

        // Remove row function
        function removeRow(button) {
            const row = button.closest('tr');
            const ligneId = row.getAttribute('data-ligne-id');
            
            if (confirm('Are you sure you want to remove this product?')) {
                if (ligneId && ligneId !== '') {
                    deletedRows.push(ligneId);
                    let deletedInput = document.querySelector('input[name="deleted_rows[]"]');
                    if (!deletedInput) {
                        deletedInput = document.createElement('input');
                        deletedInput.type = 'hidden';
                        deletedInput.name = 'deleted_rows[]';
                        document.getElementById('commandForm').appendChild(deletedInput);
                    }
                    deletedInput.value = deletedRows.join(',');
                }
                row.remove();
                updateTotal();
            }
        }

        // Add new row
        let nextIndex = {{ $achat->ligneCommandes->count() }};
        document.getElementById('addRowButton')?.addEventListener('click', function () {
            nextIndex++;
            const tableBody = document.querySelector('#orderTableBody');
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td>
                    <input type="text" name="products[new_${nextIndex}][productName]" class="form-control productName">
                </td>
                <td><input type="text" name="products[new_${nextIndex}][cartons]" class="form-control cartons" value="1"></td>
                <td><input type="text" name="products[new_${nextIndex}][qty_per_ctn]" class="form-control qty_per_ctn" value="1"></td>
                <td><input type="text" name="products[new_${nextIndex}][cbm]" class="form-control cbm" value="0" required></td>
                <td><input type="text" name="products[new_${nextIndex}][unit_price_monnaie]" class="form-control unit_price_monnaie" value="0" required></td>
                <td><input type="text" name="products[new_${nextIndex}][unit_price_purchase]" class="form-control unit_price_purchase" readonly value="0"></td>
                <td><input type="text" name="products[new_${nextIndex}][unit_price_sale]" class="form-control unit_price_sale" readonly value="0" required></td>
                <td><input type="text" name="products[new_${nextIndex}][ctn_price_sale]" class="form-control ctn_price_sale" readonly value="0" required></td>
                <td><input type="text" name="products[new_${nextIndex}][subtotal]" class="form-control subtotal" readonly value="0"></td>
                <td><a href="javascript:void(0);" class="btn btn-danger removeRowButton"><i class="fas fa-trash-alt"></i></a></td>
            `;
            tableBody.appendChild(newRow);
            updateTotal();
        });

        // Event delegation for dynamic elements
        document.querySelector('#orderTableBody')?.addEventListener('click', function (event) {
            if (event.target.closest('.removeRowButton')) {
                removeRow(event.target.closest('.removeRowButton'));
            }
        });

        // Input event handler
        document.querySelector('#orderTableBody')?.addEventListener('input', function (event) {
            const target = event.target;
            const row = target.closest('tr');
            
            if (!row) return;
            
            // Handle different input types
            if (target.classList.contains('unit_price_monnaie')) {
                updatePurchasePrice(row);
            }
            else if (target.classList.contains('cartons') || target.classList.contains('cbm') || target.classList.contains('qty_per_ctn')) {
                updateRowCalculations(row);
            }
            else if (target.classList.contains('unit_price_purchase')) {
                updateSalePrice(row);
                updateSubtotal(row);
            }
            
            // Validate numeric inputs (allow zero for some fields)
            if (target.classList.contains('cbm') || target.classList.contains('qty_per_ctn') || target.classList.contains('cartons')) {
                const value = parseFloat(target.value);
                if (isNaN(value) || value < 0) {
                    target.classList.add('is-invalid');
                } else {
                    target.classList.remove('is-invalid');
                }
            }
        });

        // Handle changes to global fields that affect calculations
        document.getElementById('shippment')?.addEventListener('input', function() {
            document.querySelectorAll('#orderTableBody tr').forEach(row => {
                updateSalePrice(row);
                updateSubtotal(row);
            });
            updateTotal();
        });
        
        document.getElementById('total_cbm')?.addEventListener('input', function() {
            document.querySelectorAll('#orderTableBody tr').forEach(row => {
                updateSalePrice(row);
                updateSubtotal(row);
            });
            updateTotal();
        });
        
        document.getElementById('taux')?.addEventListener('input', function() {
            document.querySelectorAll('#orderTableBody tr').forEach(row => {
                updatePurchasePrice(row);
            });
            updateTotal();
        });

        // Product suggestion functionality
        let typingTimer;
        document.querySelector('#orderTableBody')?.addEventListener('input', function (event) {
            if (event.target.classList.contains('productName')) {
                const input = event.target;
                clearTimeout(typingTimer);
                if (input.value.length >= 3) {
                    typingTimer = setTimeout(() => {
                        fetchProductSuggestions(input.value, input);
                    }, 300);
                } else {
                    closeSuggestions(input);
                }
            }
        });

        function fetchProductSuggestions(query, input) {
            fetch(`/fetch-product-details-suggestion?productName=${encodeURIComponent(query)}&suggestions=true`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.suggestions) {
                    showSuggestions(input, data.suggestions);
                } else {
                    closeSuggestions(input);
                }
            })
            .catch(error => console.error('Error fetching product suggestions:', error));
        }

        function showSuggestions(input, suggestions) {
            closeSuggestions(input);
            const list = document.createElement('ul');
            list.className = 'suggestions-list';
            list.style.cssText = 'position:absolute; background:#fff; border:1px solid #ccc; z-index:1000; width:' + input.offsetWidth + 'px; max-height:200px; overflow-y:auto; list-style:none; padding:0; margin:0; box-shadow:0 2px 15px rgba(0,0,0,0.2);';
            suggestions.forEach(product => {
                const li = document.createElement('li');
                li.textContent = product.libelle;
                li.style.cssText = 'padding:8px 12px; cursor:pointer; border-bottom:1px solid #eee;';
                li.addEventListener('mouseover', () => li.style.backgroundColor = '#f5f5f5');
                li.addEventListener('mouseout', () => li.style.backgroundColor = '');
                li.addEventListener('click', () => {
                    input.value = product.libelle;
                    closeSuggestions(input);
                    fetchProductDetails(product.libelle, input.closest('tr'));
                });
                list.appendChild(li);
            });
            input.parentNode.style.position = 'relative';
            input.parentNode.appendChild(list);
        }

        function closeSuggestions(input) {
            const existing = input.parentNode.querySelector('.suggestions-list');
            if (existing) existing.remove();
        }

        function fetchProductDetails(productName, row) {
            fetch(`/fetch-product-details?productName=${encodeURIComponent(productName)}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.product) {
                    const product = data.product;
                    row.querySelector('input[name*="[productName]"]').value = product.libelle || '';
                    row.querySelector('input[name*="[qty_per_ctn]"]').value = product.qtityCtn || 1;
                    row.querySelector('input[name*="[cbm]"]').value = product.cbm || 0;
                    // Trigger calculations after loading product data
                    updateRowCalculations(row);
                }
            })
            .catch(error => console.error('Error fetching product details:', error));
        }

        // Form submission
        let formSuccess = false;
        let redirectUrl = "{{ route('ligneCommandes.index') }}";
        
        $('#commandForm').on('submit', function (e) {
            e.preventDefault();
            let formData = new FormData(this);
            
            // Add deleted rows to form data
            if (deletedRows.length > 0) {
                deletedRows.forEach(id => {
                    formData.append('deleted_rows[]', id);
                });
            }
            
            $.ajax({
                url: "{{ route('commandes.update', $achat->id) }}",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    $('#preloaderOverlay').show();
                    $('#submitFormbutton').prop('disabled', true);
                },
                success: function (response) {
                    $('#preloaderOverlay').hide();
                    $('#submitFormbutton').prop('disabled', false);
                    $('#modalMessage').html(proformaTrans.successMessage);
                    $('#alertModalImage').modal('show');
                    formSuccess = true;
                },
                error: function (xhr) {
                    $('#preloaderOverlay').hide();
                    $('#submitFormbutton').prop('disabled', false);
                    let message = proformaTrans.defaultErrorMessage;
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        message = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    } else if (xhr.responseJSON && xhr.responseJSON.error) {
                        message = xhr.responseJSON.error;
                    } else if (xhr.statusText) {
                        message = xhr.statusText;
                    }
                    $('#modalMessage').html(message);
                    $('#alertModalImage').modal('show');
                    formSuccess = false;
                }
            });
        });

        document.getElementById('closeModalBtn')?.addEventListener('click', function() {
            if (formSuccess) {
                window.location.href = redirectUrl;
            }
        });

        // Initialize calculations on page load
        function initializeCalculations() {
            document.querySelectorAll('#orderTableBody tr').forEach(row => {
                // Ensure all fields have default values
                if (!row.querySelector('.cartons').value) row.querySelector('.cartons').value = 0;
                if (!row.querySelector('.qty_per_ctn').value) row.querySelector('.qty_per_ctn').value = 1;
                if (!row.querySelector('.cbm').value) row.querySelector('.cbm').value = 0;
                if (!row.querySelector('.unit_price_monnaie').value) row.querySelector('.unit_price_monnaie').value = 0;
                
                // Calculate all values
                updatePurchasePrice(row);
                updateRowCalculations(row);
            });
            updateTotal();
        }
        
        initializeCalculations();
    });
    </script>
</body>
</html>
