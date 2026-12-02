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
                            <h4>Liste des Réceptions</h4>
                            <h6>Gérer vos réceptions</h6>
                        </div>
                        <div class="page-btn">
                            <a href="{{ route('receptions.create') }}" class="btn btn-added">
                                <img src="assets/img/icons/plus.svg" alt="img" class="me-2">Nouvelle Réception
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
                            </div>

                            <!-- BULK ACTIONS SECTION -->
                            <div class="bulk-actions-section" style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px; display: none;">
                                <div class="row align-items-center">
                                    <div class="col-md-4">
                                        <div class="selected-count">
                                            <strong id="selectedCount">0</strong> réception(s) sélectionnée(s)
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="bulk-actions-buttons d-flex gap-3 align-items-center">
                                            <button id="bulkDeleteBtn" class="btn btn-danger">
                                                <i class="fas fa-trash"></i> Supprimer sélection
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body border-top" id="filter_inputs" style="display: none;">
                                <form action="{{ route('receptions.index') }}" method="GET">
                                    @csrf
                                    <div class="row">
                                        <div class="col-lg-4 col-sm-6 col-12">
                                            <div class="form-group">
                                                <select name="virement_id" class="form-control">
                                                    <option value="">Tous les virements</option>
                                                    @foreach($virements as $virement)
                                                        <option value="{{ $virement->id }}" {{ request('virement_id') == $virement->id ? 'selected' : '' }}>
                                                            #{{ $virement->id }} - {{ $virement->user->name ?? 'N/A' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-sm-6 col-12">
                                            <div class="form-group">
                                                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" placeholder="Date début">
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-sm-6 col-12">
                                            <div class="form-group">
                                                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" placeholder="Date fin">
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-sm-6 col-12 d-flex align-items-center">
                                            <div class="form-group d-flex">
                                                <button type="submit" class="btn btn-filters me-2"><img src="assets/img/icons/search-whites.svg" alt="img"></button>
                                                <a href="{{ route('receptions.index') }}" class="btn btn-secondary">Reset</a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="table-responsive">
                                <table class="table datanew" id="receptionsTable">
                                    <thead>
                                        <tr>
                                            <th>
                                                <input type="checkbox" id="selectAll" style="width: 20px; height: 20px; cursor: pointer;">
                                            </th>
                                            <th>ID</th>
                                            <th>Virement #</th>
                                            <th>Utilisateur</th>
                                            <th>Montant (USD)</th>
                                            <th>Taux (RMB)</th>
                                            <th>Montant (RMB)</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($receptions as $reception)
                                            <tr data-reception-id="{{ $reception->id }}">
                                                <td style="text-align: center;">
                                                    <input type="checkbox" class="reception-checkbox" value="{{ $reception->id }}" style="width: 18px; height: 18px; cursor: pointer;">
                                                </td>
                                                <td>#{{ $reception->id }}</td>
                                                <td style="font-weight: 500;">
                                                    <span class="badge bg-secondary">#{{ $reception->virement_id }}</span>
                                                </td>
                                                <td>{{ $reception->virement->user->name ?? 'N/A' }}</td>
                                                <td class="amount">
                                                    {{ number_format($reception->montant_usd, 2, ',', ' ') }} USD
                                                </td>
                                                <td>
                                                    {{ number_format($reception->taux_rmb, 2, ',', ' ') }}
                                                </td>
                                                <td class="amount">
                                                    {{ number_format($reception->montant_rmb, 2, ',', ' ') }} RMB
                                                </td>
                                                <td style="min-width: 120px;">
                                                    {{ $reception->created_at->format('d/m/Y H:i') }}
                                                </td>
                                                <td style="min-width: 100px;">
                                                    <a class="me-2" href="{{ route('receptions.show', $reception->id) }}" title="Voir">
                                                        <img src="{{ asset('assets/img/icons/eye.svg') }}" alt="view">
                                                    </a>
                                                    <a class="me-2" href="{{ route('receptions.edit', $reception->id) }}" title="Modifier">
                                                        <img src="{{ asset('assets/img/icons/edit.svg') }}" alt="edit">
                                                    </a>
                                                    <a
                                                        type="button"
                                                        class="deleteButtionItem"
                                                        data-bs-toggle="modal"
                                                        data-id="{{ $reception->id }}"
                                                        data-bs-target="#confirmDeleteModal"
                                                        onclick="setDeleteFormAction('{{ route('receptions.destroy', $reception->id) }}')"
                                                        title="Supprimer">
                                                        <img src="assets/img/icons/delete.svg" alt="delete">
                                                    </a>
                                                </td>
                                             </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Pagination -->
                            <div class="row mt-3">
                                <div class="col-md-12 d-flex justify-content-center">
                                    {{ $receptions->appends(request()->query())->links() }}
                                </div>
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
            
            .reception-checkbox {
                cursor: pointer;
            }
            
            #selectAll {
                cursor: pointer;
            }
            
            .selected-row {
                background-color: #e7f3ff !important;
            }
        </style>
        
        @include('layouts.scripts')
        @include('receptions.delete-modal')
        
        <script>
            $(document).ready(function() {
                let selectedReceptions = [];
                
                function updateSelectedReceptions() {
                    selectedReceptions = [];
                    $('.reception-checkbox:checked').each(function() {
                        let receptionId = $(this).val();
                        selectedReceptions.push({
                            id: receptionId
                        });
                    });
                    
                    let count = selectedReceptions.length;
                    $('#selectedCount').text(count);
                    
                    if (count > 0) {
                        $('.bulk-actions-section').slideDown();
                        
                        $('.reception-checkbox').each(function() {
                            if($(this).is(':checked')) {
                                $(this).closest('tr').addClass('selected-row');
                            } else {
                                $(this).closest('tr').removeClass('selected-row');
                            }
                        });
                    } else {
                        $('.bulk-actions-section').slideUp();
                        $('tr').removeClass('selected-row');
                    }
                    
                    let totalCheckboxes = $('.reception-checkbox').length;
                    let checkedCheckboxes = $('.reception-checkbox:checked').length;
                    $('#selectAll').prop('checked', totalCheckboxes === checkedCheckboxes);
                    $('#selectAll').prop('indeterminate', checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes);
                }
                
                $('#selectAll').change(function() {
                    $('.reception-checkbox').prop('checked', $(this).prop('checked'));
                    updateSelectedReceptions();
                });
                
                $(document).on('change', '.reception-checkbox', function() {
                    updateSelectedReceptions();
                });
                
                $('#bulkDeleteBtn').click(function() {
                    if (selectedReceptions.length === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Attention',
                            text: 'Veuillez sélectionner au moins une réception',
                            confirmButtonText: 'OK'
                        });
                        return;
                    }
                    
                    Swal.fire({
                        title: 'Confirmation',
                        text: `Êtes-vous sûr de vouloir supprimer ${selectedReceptions.length} réception(s) ?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Oui, supprimer',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            bulkDeleteReceptions();
                        }
                    });
                });
                
                function bulkDeleteReceptions() {
                    let receptionIds = selectedReceptions.map(r => r.id);
                    
                    Swal.fire({
                        title: 'Chargement...',
                        text: 'Suppression en cours',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    $.ajax({
                        url: '{{ route("receptions.bulk.delete") }}',
                        type: 'POST',
                        data: {
                            reception_ids: receptionIds,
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
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erreur',
                                    text: response.message || 'Une erreur est survenue',
                                    confirmButtonText: 'OK'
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