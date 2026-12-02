<!-- Alert Modal -->
<div class="modal fade" id="alertModalImage" tabindex="-1" aria-labelledby="alertModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="alertModalLabel">{{ __('proforma.alert_modal_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="modal-body">
                <p id="modalMessage"></p>
            </div>
            <div class="modal-footer">
                <button type="button" id="closeModalBtn" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('proforma.close_button') }}</button>
            </div>
        </div>
    </div>
</div>

<!-- Leave Confirmation Modal -->
<div class="modal fade" id="leaveConfirmModal" tabindex="-1" aria-labelledby="leaveConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="leaveConfirmModalLabel">{{ __('proforma.leave_confirm_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>{{ __('proforma.leave_confirm_message') }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('proforma.cancel_button') }}</button>
                <button type="button" id="confirm-leave" class="btn btn-primary">{{ __('proforma.leave_button') }}</button>
            </div>
        </div>
    </div>
</div>

<!-- Preloader Overlay -->
<div id="preloaderOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
    <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%);">
        <div class="spinner-border text-primary" role="status" style="width:3rem; height:3rem;">
            <span class="visually-hidden">{{ __('proforma.loading') }}</span>
        </div>
        <p class="mt-3">{{ __('proforma.please_wait') }}</p>
    </div>
</div>

@include('layouts.scripts')

<!-- JavaScript for Modal and Table Management -->
<script>
    // Translations for JavaScript
    const proformaTrans = {
        alertTitle: "{{ __('proforma.alert_modal_title') }}",
        successMessage: "{{ __('proforma.create_success') }}",
        defaultErrorMessage: "{{ __('proforma.js_default_error') }}",
        loading: "{{ __('proforma.loading') }}",
        pleaseWait: "{{ __('proforma.please_wait') }}",
        leaveConfirmTitle: "{{ __('proforma.leave_confirm_title') }}",
        leaveConfirmMessage: "{{ __('proforma.leave_confirm_message') }}",
        cancel: "{{ __('proforma.cancel_button') }}",
        leave: "{{ __('proforma.leave_button') }}",
        close: "{{ __('proforma.close_button') }}",
        selectCategory: "{{ __('proforma.select_category') }}"
    };
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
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
});
</script>

<script>
(function() {
    const realShippment = document.getElementById('shippment');
    const realTotalCbm  = document.getElementById('total_cbm');
    const realMonnaie   = document.getElementById('currency');
    const realTaux      = document.getElementById('taux');

    const modalEl       = document.getElementById('gateModal');
    const modalShip     = document.getElementById('modal_shippment');
    const modalCbm      = document.getElementById('modal_total_cbm');
    const modalCurrency = document.getElementById('modal_monnaie');
    const modalTaux     = document.getElementById('modal_taux');
    const continueBtn   = document.getElementById('modalContinueBtn');

    function isFilled() {
        const shipOk = modalShip.value.trim() !== '';
        const cbmVal = modalCbm.value.trim();
        const tauxVal = modalTaux.value.trim();
        const cbmOk  = cbmVal !== '' && !isNaN(cbmVal) && Number(cbmVal) > 0;
        const tauxOk = tauxVal !== '' && !isNaN(tauxVal) && Number(tauxVal) > 0;
        modalShip.classList.toggle('is-invalid', !shipOk && modalShip.touched);
        modalCbm.classList.toggle('is-invalid', !cbmOk && modalCbm.touched);
        modalTaux.classList.toggle('is-invalid', !tauxOk && modalTaux.touched);
        return shipOk && cbmOk && tauxOk;
    }

    function syncToReal() {
        realShippment.value = modalShip.value;
        realTotalCbm.value  = modalCbm.value;
        realMonnaie.value   = modalCurrency.value;
        document.getElementById('monnaie_info').textContent = modalCurrency.value;
        realTaux.value      = modalTaux.value;
    }

    function updateContinueState() {
        continueBtn.disabled = !isFilled();
    }

    let bsModal;
    document.addEventListener('DOMContentLoaded', function() {
        if (!modalEl) return;
        bsModal = new bootstrap.Modal(modalEl, { backdrop: 'static', keyboard: false });

        modalShip.value = realShippment.value || '';
        modalCbm.value  = realTotalCbm.value  || '';
        modalCurrency.value = realMonnaie.value || '';
        modalTaux.value = realTaux.value || '';

        if (realShippment.value.trim() === '' || realTotalCbm.value.trim() === '' || realTaux.value.trim() === '') {
            bsModal.show();
            setTimeout(() => modalShip.focus(), 200);
        }

        ['input','change'].forEach(evt => {
            modalShip.addEventListener(evt, () => { modalShip.touched = true; syncToReal(); updateContinueState(); });
            modalCbm.addEventListener(evt,  () => { modalCbm.touched  = true; syncToReal(); updateContinueState(); });
            modalCurrency.addEventListener(evt,  () => { modalCurrency.touched = true; syncToReal(); updateContinueState(); });
            modalTaux.addEventListener(evt,  () => { modalTaux.touched = true; syncToReal(); updateContinueState(); });
        });

        ['input','change'].forEach(evt => {
            realShippment.addEventListener(evt, () => {
                if (realShippment.value.trim() === '' || realTotalCbm.value.trim() === '' || realTaux.value.trim() === '') {
                    modalShip.value = realShippment.value;
                    modalCbm.value  = realTotalCbm.value;
                    modalCurrency.value = realMonnaie.value;
                    modalTaux.value = realTaux.value;
                    updateContinueState();
                    bsModal.show();
                    setTimeout(() => modalShip.focus(), 200);
                }
            });
            realTotalCbm.addEventListener(evt, () => {
                if (realShippment.value.trim() === '' || realTotalCbm.value.trim() === '' || realTaux.value.trim() === '') {
                    modalShip.value = realShippment.value;
                    modalCbm.value  = realTotalCbm.value;
                    modalCurrency.value = realMonnaie.value;
                    modalTaux.value = realTaux.value;
                    updateContinueState();
                    bsModal.show();
                    setTimeout(() => modalShip.focus(), 200);
                }
            });
            realTaux.addEventListener(evt, () => {
                if (realShippment.value.trim() === '' || realTotalCbm.value.trim() === '' || realTaux.value.trim() === '') {
                    modalShip.value = realShippment.value;
                    modalCbm.value  = realTotalCbm.value;
                    modalCurrency.value = realMonnaie.value;
                    modalTaux.value = realTaux.value;
                    updateContinueState();
                    bsModal.show();
                    setTimeout(() => modalShip.focus(), 200);
                }
            });
        });

        continueBtn.addEventListener('click', function() {
            if (isFilled()) {
                syncToReal();
                bsModal.hide();
                realShippment.focus();
            } else {
                modalShip.touched = true;
                modalCbm.touched  = true;
                modalCurrency.touched = true;
                modalTaux.touched = true;
                updateContinueState();
            }
        });

        updateContinueState();
    });

    if (modalEl) {
        modalEl.addEventListener('hide.bs.modal', function (e) {
            if (!isFilled()) e.preventDefault();
        });
    }
})();
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        function validateNumericInput(input) {
            const value = parseFloat(input.value);
            if (isNaN(value) || value <= 0) {
                input.classList.add('is-invalid');
                input.classList.remove('is-valid');
                return false;
            } else {
                input.classList.remove('is-invalid');
                return true;
            }
        }

        function showModal(message) {
            document.getElementById('modalMessage').textContent = message;
            const alertModal = new bootstrap.Modal(document.getElementById('alertModalImage'));
            alertModal.show();
        }

        document.querySelector('#orderTable tbody')?.addEventListener('input', function (event) {
            const input = event.target;
            if (input.classList.contains('cartons') || input.classList.contains('cbm') || input.classList.contains('qty_per_ctn') ||
                input.classList.contains('unit_price_monnaie') || input.classList.contains('unit_price_sale') || input.classList.contains('ctn_price_sale')) {
                validateNumericInput(input);
                updateSubtotal(input.closest('tr'));
                updatePRUnit(input.closest('tr'));
                updatePrice(input.closest('tr'));
            }
            updateTotal();
        });

        let typingTimer;
        document.querySelector('#orderTable tbody')?.addEventListener('input', function (event) {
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
                    row.querySelector('input[name*="[qty_per_ctn]"]').value = product.qtityCtn || 0;
                    row.querySelector('input[name*="[cbm]"]').value = product.cbm || 0.00;
                }
            })
            .catch(error => console.error('Error fetching product details:', error));
        }

        let rowIndex = document.querySelectorAll('#orderTable tbody tr').length;
        let formData = {};

        function storeFormData() {
            formData = {};
            document.querySelectorAll('#orderTable tbody tr').forEach((row, idx) => {
                formData[idx] = {
                    productName: row.querySelector('.productName')?.value || '',
                    cartons: row.querySelector('.cartons')?.value || '',
                    cbm: row.querySelector('.cbm')?.value || '',
                    qty_per_ctn: row.querySelector('.qty_per_ctn')?.value || '',
                    unit_price_monnaie: row.querySelector('.unit_price_monnaie')?.value || '',
                    unit_price_purchase: row.querySelector('.unit_price_purchase')?.value || '',
                    unit_price_sale: row.querySelector('.unit_price_sale')?.value || '',
                    ctn_price_sale: row.querySelector('.ctn_price_sale')?.value || '',
                    subtotal: row.querySelector('.subtotal')?.value || '',
                };
            });
        }

        function restoreFormData() {
            document.querySelectorAll('#orderTable tbody tr').forEach((row, idx) => {
                if (formData[idx]) {
                    row.querySelector('.productName').value = formData[idx].productName;
                    row.querySelector('.cartons').value = formData[idx].cartons;
                    row.querySelector('.cbm').value = formData[idx].cbm;
                    row.querySelector('.qty_per_ctn').value = formData[idx].qty_per_ctn;
                    row.querySelector('.unit_price_monnaie').value = formData[idx].unit_price_monnaie;
                    row.querySelector('.unit_price_purchase').value = formData[idx].unit_price_purchase;
                    row.querySelector('.unit_price_sale').value = formData[idx].unit_price_sale;
                    row.querySelector('.ctn_price_sale').value = formData[idx].ctn_price_sale;
                    row.querySelector('.subtotal').value = formData[idx].subtotal;
                }
            });
        }

        const addButton = document.getElementById('addRowButton');
        const orderTableBody = document.querySelector('#orderTable tbody');

        function updateAddButtonVisibility() {
            if (addButton) addButton.style.display = 'block';
        }

        document.querySelector('#orderTable tbody')?.addEventListener('change', function (event) {
            if (event.target.type === 'file') {
                const fileInput = event.target;
                const file = fileInput.files[0];
                if (file) {
                    let preview = fileInput.closest('tr').querySelector('.image-preview');
                    if (!preview) {
                        preview = document.createElement('img');
                        preview.classList.add('image-preview');
                        preview.style.cssText = 'max-width:80px; max-height:80px; display:block; margin-top:5px;';
                        fileInput.parentNode.appendChild(preview);
                    }
                    const reader = new FileReader();
                    reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
                    reader.readAsDataURL(file);
                }
            }
        });

        const categories = @json($categories);
        document.getElementById('addRowButton')?.addEventListener('click', function () {
            storeFormData();
            rowIndex++;
            const tableBody = document.querySelector('#orderTable tbody');
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td><input type="text" name="products[${rowIndex}][productName]" class="form-control productName"></td>
                <td><input type="text" name="products[${rowIndex}][cartons]" class="form-control cartons"></td>
                <td><input type="text" name="products[${rowIndex}][qty_per_ctn]" class="form-control qty_per_ctn"></td>
                <td><input type="text" name="products[${rowIndex}][cbm]" class="form-control cbm" required></td>
                <td><input type="text" name="products[${rowIndex}][unit_price_monnaie]" class="form-control unit_price_monnaie" required></td>
                <td><input type="text" name="products[${rowIndex}][unit_price_purchase]" class="form-control unit_price_purchase" readonly></td>
                <td><input type="text" name="products[${rowIndex}][unit_price_sale]" class="form-control unit_price_sale" required></td>
                <td><input type="text" name="products[${rowIndex}][ctn_price_sale]" class="form-control ctn_price_sale" required></td>
                <td><input type="text" name="products[${rowIndex}][subtotal]" class="form-control subtotal" readonly></td>
                <td><a href="javascript:void(0);" class="btn btn-danger removeRowButton"><i class="fas fa-trash-alt"></i></a></td>
            `;
            tableBody.appendChild(newRow);
            updateTotal();
            updateAddButtonVisibility();
            restoreFormData();
        });
        updateAddButtonVisibility();

        document.querySelector('#orderTable tbody')?.addEventListener('click', function (event) {
            if (event.target.closest('.removeRowButton')) {
                event.target.closest('tr').remove();
                updateTotal();
                updateAddButtonVisibility();
            }
        });

        document.querySelector('#orderTable tbody')?.addEventListener('input', function (event) {
            if (event.target.classList.contains('cartons') || event.target.classList.contains('cbm') ||
                event.target.classList.contains('qty_per_ctn') || event.target.classList.contains('unit_price_monnaie') ||
                event.target.classList.contains('unit_price_sale') || event.target.classList.contains('ctn_price_sale')) {
                updateSubtotal(event.target.closest('tr'));
                updatePRUnit(event.target.closest('tr'));
                updatePrice(event.target.closest('tr'));
            }
        });

        // Add this inside your DOMContentLoaded event listener
        document.getElementById('commission')?.addEventListener('input', function() {
            document.querySelectorAll('#orderTable tbody tr').forEach(row => {
                updatePRUnit(row);
                updateSubtotal(row);
            });
            updateTotal();
        });

        function updateSubtotal(row) {
            const cartons = parseFloat(row.querySelector('.cartons').value) || 0;
            const qtyPerCtn = parseFloat(row.querySelector('.qty_per_ctn').value) || 1;
            const price = parseFloat(row.querySelector('.unit_price_purchase').value) || 0;
            const subtotal = cartons * price * qtyPerCtn;
            row.querySelector('.subtotal').value = subtotal.toFixed(2);
            updateTotal();
        }

        function updatePrice(row) {
            const taux = parseFloat(document.getElementById('taux').value) || 1;
            const price = parseFloat(row.querySelector('.unit_price_monnaie').value) || 0;
            const prix = price * taux;
            row.querySelector('.unit_price_purchase').value = prix.toFixed(2);
            updateTotal();
        }

        function updatePRUnit(row) {
            const frais = parseFloat(document.getElementById('shippment').value) || 0;
            const cbm = parseFloat(row.querySelector('.cbm').value) || 0;
            const totalCbm = parseFloat(document.getElementById('total_cbm').value) || 1;
            const qtyPerCtn = parseFloat(row.querySelector('.qty_per_ctn').value) || 1;
            const price = parseFloat(row.querySelector('.unit_price_purchase').value) || 0;
            const commission = parseFloat(document.getElementById('commission').value) || 0;
            const commissionDecimal = commission / 100;
            const prixRevientUnit = price + ((frais / totalCbm) * (cbm / qtyPerCtn));
            const prixRevientCtn = prixRevientUnit * qtyPerCtn;
            const unitSaleWithCommission = prixRevientUnit * (1 + commissionDecimal);
            const ctnSaleWithCommission = prixRevientCtn * (1 + commissionDecimal);
            row.querySelector('.unit_price_sale').value = prixRevientUnit.toFixed(0);
            row.querySelector('.ctn_price_sale').value = unitSaleWithCommission.toFixed(0);
            updateTotal();
        }

        function updateTotal() {
            let totalCartons = 0, totalPcs = 0, totalSubtotal = 0;
            document.querySelectorAll('#orderTable tbody tr').forEach(row => {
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

        let formSuccess = false;
        let redirectUrl = "{{ route('ligneCommandes.index') }}";
        $(document).ready(function () {
            $('#commandForm').on('submit', function (e) {
                e.preventDefault();
                let formData = new FormData(this);
                $.ajax({
                    url: "{{ route('commandes.store') }}",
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
                        $('#commandForm')[0].reset();
                        $('#orderTable tbody').empty();
                        formSuccess = true;
                    },
                    error: function (xhr) {
                        $('#preloaderOverlay').hide();
                        $('#submitFormbutton').prop('disabled', false);
                        let message = proformaTrans.defaultErrorMessage;
                        if (xhr.status === 422 && xhr.responseJSON.errors) {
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
        });
    });
</script>