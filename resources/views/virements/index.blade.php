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
                            <h4>Liste des Virements</h4>
                            <h6>Gérer vos virements</h6>
                        </div>
                        <div class="page-btn">
                            <a href="{{ route('virements.create') }}" class="btn btn-added">
                                <img src="assets/img/icons/plus.svg" alt="img" class="me-2">Nouveau Virement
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
                                        <a href="{{ route('virements.export.excel') }}" class="btn btn-success" target="_blank" style="display: inline-flex; align-items: center; gap: 5px;">
                                            <i class="fas fa-file-excel"></i> Excel
                                        </a>
                                        
                                        <a href="{{ route('virements.export.pdf') }}" class="btn btn-danger" target="_blank" style="display: inline-flex; align-items: center; gap: 5px;">
                                            <i class="fas fa-file-pdf"></i> PDF
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- BULK ACTIONS SECTION -->
                            <div class="bulk-actions-section" style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px; display: none;">
                                <div class="row align-items-center">
                                    <div class="col-md-4">
                                        <div class="selected-count">
                                            <strong id="selectedCount">0</strong> virement(s) sélectionné(s)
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
                                <form action="{{ route('virements.index') }}" method="GET">
                                    @csrf
                                    <div class="row">
                                        <div class="col-lg-3 col-sm-6 col-12">
                                            <div class="form-group">
                                                <select name="status" class="form-control">
                                                    <option value="">Tous les statuts</option>
                                                    <option value="en attente" {{ request('status') == 'en attente' ? 'selected' : '' }}>En attente</option>
                                                    <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-sm-6 col-12">
                                            <div class="form-group">
                                                <select name="user_id" class="form-control">
                                                    <option value="">Tous les utilisateurs</option>
                                                    @foreach($users as $user)
                                                        @if ($user->role_id == 3)
                                                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>    
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-sm-6 col-12">
                                            <div class="form-group">
                                                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" placeholder="Date début">
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-sm-6 col-12">
                                            <div class="form-group">
                                                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" placeholder="Date fin">
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-sm-6 col-12 d-flex align-items-center">
                                            <div class="form-group d-flex">
                                                <button type="submit" class="btn btn-filters me-2"><img src="assets/img/icons/search-whites.svg" alt="img"></button>
                                                <a href="{{ route('virements.index') }}" class="btn btn-secondary">Reset</a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="table-responsive">
                                <table class="table datanew" id="virementsTable">
                                    <thead>
                                        <tr>
                                            <th>
                                                <input type="checkbox" id="selectAll" style="width: 20px; height: 20px; cursor: pointer;">
                                            </th>
                                            <th>ID</th>
                                            <th>Utilisateur</th>
                                            <th>Montant (FG)</th>
                                            <th>Frais</th>
                                            <th>Taux</th>
                                            <th>Montant (USD)</th>
                                            <th>Statut</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($virements as $virement)
                                            <tr data-virement-id="{{ $virement->id }}" data-virement-user="{{ $virement->user->name ?? 'N/A' }}">
                                                <td style="text-align: center;">
                                                    <input type="checkbox" class="virement-checkbox" value="{{ $virement->id }}" style="width: 18px; height: 18px; cursor: pointer;">
                                                </td>
                                                <td>#{{ $virement->id }}</td>
                                                <td style="font-weight: 500;">{{ $virement->user->name ?? 'N/A' }}</td>
                                                <td class="amount">
                                                    {{ number_format($virement->montantFG, 0, ',', ' ') }} FG
                                                </td>
                                                <td class="amount">
                                                    {{ number_format($virement->frais, 0, ',', ' ') }} FG
                                                </td>
                                                <td>
                                                    {{ number_format($virement->taux, 2, ',', ' ') }}
                                                </td>
                                                <td class="amount">
                                                    {{ number_format($virement->montantUSD, 2, ',', ' ') }} USD
                                                </td>
                                                <td>
                                                    @if($virement->status == 'en attente')
                                                        <span class="badge bg-warning text-dark">En attente</span>
                                                    @else
                                                        <span class="badge bg-success">Accepted</span>
                                                    @endif
                                                </td>
                                                <td style="min-width: 120px;">
                                                    {{ $virement->created_at->format('d/m/Y H:i') }}
                                                </td>
                                                <td style="min-width: 100px;">
                                                    <a class="me-2" href="{{ route('virements.show', $virement->id) }}" title="Voir">
                                                        <img src="{{ asset('assets/img/icons/eye.svg') }}" alt="view">
                                                    </a>
                                                    @if($virement->status == 'en attente')
                                                        <a class="me-2" href="{{ route('receptions.create.from.virement', $virement->id) }}" title="Réceptionner" style="display: inline-flex; align-items: center; gap: 4px;">
                                                            <i class="fas fa-exchange-alt text-success" style="font-size: 18px;"></i>
                                                            <span style="font-size: 11px;">Réceptionner</span>
                                                        </a>
                                                    <a class="me-2" href="{{ route('virements.edit', $virement->id) }}" title="Modifier">
                                                        <img src="{{ asset('assets/img/icons/edit.svg') }}" alt="edit">
                                                    </a>
                                                    <a
                                                        type="button"
                                                        class="deleteButtionItem"
                                                        data-bs-toggle="modal"
                                                        data-id="{{ $virement->id }}"
                                                        data-bs-target="#confirmDeleteModal"
                                                        onclick="setDeleteFormAction('{{ route('virements.destroy', $virement->id) }}')"
                                                        title="Supprimer">
                                                        <img src="assets/img/icons/delete.svg" alt="delete">
                                                    </a>
                                                    @endif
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
            
            .badge-warning {
                background-color: #ffc107;
                color: #856404;
            }
            
            .badge-danger {
                background-color: #dc3545;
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
            
            .virement-checkbox {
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
        @include('virements.delete-modal')
        
        <script>
            $(document).ready(function() {
                let selectedVirements = [];
                
                function updateSelectedVirements() {
                    selectedVirements = [];
                    $('.virement-checkbox:checked').each(function() {
                        let virementId = $(this).val();
                        let virementUser = $(this).closest('tr').data('virement-user');
                        selectedVirements.push({
                            id: virementId,
                            user: virementUser
                        });
                    });
                    
                    let count = selectedVirements.length;
                    $('#selectedCount').text(count);
                    
                    if (count > 0) {
                        $('.bulk-actions-section').slideDown();
                        
                        $('.virement-checkbox').each(function() {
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
                    
                    let totalCheckboxes = $('.virement-checkbox').length;
                    let checkedCheckboxes = $('.virement-checkbox:checked').length;
                    $('#selectAll').prop('checked', totalCheckboxes === checkedCheckboxes);
                    $('#selectAll').prop('indeterminate', checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes);
                }
                
                $('#selectAll').change(function() {
                    $('.virement-checkbox').prop('checked', $(this).prop('checked'));
                    updateSelectedVirements();
                });
                
                $(document).on('change', '.virement-checkbox', function() {
                    updateSelectedVirements();
                });
                
                $('#bulkDeleteBtn').click(function() {
                    if (selectedVirements.length === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Attention',
                            text: 'Veuillez sélectionner au moins un virement',
                            confirmButtonText: 'OK'
                        });
                        return;
                    }
                    
                    Swal.fire({
                        title: 'Confirmation',
                        text: `Êtes-vous sûr de vouloir supprimer ${selectedVirements.length} virement(s) ?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Oui, supprimer',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            bulkDeleteVirements();
                        }
                    });
                });
                
                function bulkDeleteVirements() {
                    let virementIds = selectedVirements.map(v => v.id);
                    
                    Swal.fire({
                        title: 'Chargement...',
                        text: 'Suppression en cours',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    $.ajax({
                        url: '{{ route("virements.bulk.delete") }}',
                        type: 'POST',
                        data: {
                            virement_ids: virementIds,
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