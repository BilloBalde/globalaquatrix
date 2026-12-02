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
                            <h4>Liste des Budgets</h4>
                            <h6>Gérer vos budgets</h6>
                        </div>
                        <div class="page-btn">
                            <a href="{{ route('budgets.create') }}" class="btn btn-added">
                                <img src="assets/img/icons/plus.svg" alt="img" class="me-2">Nouveau Budget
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
                                
                                <!-- Total Budget Card -->
                                <div class="total-budget-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; padding: 15px 20px; margin-bottom: 20px;">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <h5 style="color: white; margin: 0;">Budget Total</h5>
                                            <h2 style="color: white; margin: 5px 0 0 0;" id="totalBudget">{{ $totalBudget }} FG</h2>
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <i class="fas fa-chart-line" style="font-size: 48px; color: rgba(255,255,255,0.3);"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- BULK ACTIONS SECTION -->
                            <div class="bulk-actions-section" style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px; display: none;">
                                <div class="row align-items-center">
                                    <div class="col-md-4">
                                        <div class="selected-count">
                                            <strong id="selectedCount">0</strong> budget(s) sélectionné(s)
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
                                <form action="{{ route('budgets.index') }}" method="GET">
                                    @csrf
                                    <div class="row">
                                        <div class="col-lg-3 col-sm-6 col-12">
                                            <div class="form-group">
                                                <select name="user_id" class="form-control">
                                                    <option value="">Tous les utilisateurs</option>
                                                    @foreach($users as $user)
                                                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-sm-6 col-12">
                                            <div class="form-group">
                                                <input type="number" step="0.01" name="amount_min" class="form-control" value="{{ request('amount_min') }}" placeholder="Montant min">
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-sm-6 col-12">
                                            <div class="form-group">
                                                <input type="number" step="0.01" name="amount_max" class="form-control" value="{{ request('amount_max') }}" placeholder="Montant max">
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
                                        <div class="col-lg-1 col-sm-6 col-12 d-flex align-items-center">
                                            <div class="form-group d-flex">
                                                <button type="submit" class="btn btn-filters me-2"><img src="assets/img/icons/search-whites.svg" alt="img"></button>
                                                <a href="{{ route('budgets.index') }}" class="btn btn-secondary">Reset</a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="table-responsive">
                                <table class="table datanew" id="budgetsTable">
                                    <thead>
                                        <tr>
                                            <th>
                                                <input type="checkbox" id="selectAll" style="width: 20px; height: 20px; cursor: pointer;">
                                            </th>
                                            <th>ID</th>
                                            <th>Utilisateur</th>
                                            <th>Montant (FG)</th>
                                            <th>Date de création</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($budgets as $budget)
                                            <tr data-budget-id="{{ $budget->id }}" data-budget-amount="{{ $budget->amount }}">
                                                <td style="text-align: center;">
                                                    <input type="checkbox" class="budget-checkbox" value="{{ $budget->id }}" style="width: 18px; height: 18px; cursor: pointer;">
                                                </td>
                                                <td>#{{ $budget->id }}</td>
                                                <td style="font-weight: 500;">{{ $budget->user->name ?? 'N/A' }}</td>
                                                <td class="amount">
                                                    <span class="budget-amount">{{ number_format($budget->amount, 0, ',', ' ') }}</span> FG
                                                </td>
                                                <td style="min-width: 120px;">
                                                    {{ $budget->created_at->format('d/m/Y H:i') }}
                                                </td>
                                                <td style="min-width: 100px;">
                                                    <a class="me-2" href="{{ route('budgets.show', $budget->id) }}" title="Voir">
                                                        <img src="{{ asset('assets/img/icons/eye.svg') }}" alt="view">
                                                    </a>
                                                    <a class="me-2" href="{{ route('budgets.edit', $budget->id) }}" title="Modifier">
                                                        <img src="{{ asset('assets/img/icons/edit.svg') }}" alt="edit">
                                                    </a>
                                                    <a
                                                        type="button"
                                                        class="deleteButtionItem"
                                                        data-bs-toggle="modal"
                                                        data-id="{{ $budget->id }}"
                                                        data-bs-target="#confirmDeleteModal"
                                                        onclick="setDeleteFormAction('{{ route('budgets.destroy', $budget->id) }}')"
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
                                    {{ $budgets->appends(request()->query())->links() }}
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
                font-size: 14px;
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
            
            .budget-checkbox {
                cursor: pointer;
            }
            
            #selectAll {
                cursor: pointer;
            }
            
            .selected-row {
                background-color: #e7f3ff !important;
            }
            
            .total-budget-card {
                transition: transform 0.3s ease;
            }
            
            .total-budget-card:hover {
                transform: translateY(-2px);
            }
        </style>
        
        @include('layouts.scripts')
        @include('budgets.delete-modal')
        
        <script>
            $(document).ready(function() {
                let selectedBudgets = [];
                
                function updateSelectedBudgets() {
                    selectedBudgets = [];
                    $('.budget-checkbox:checked').each(function() {
                        let budgetId = $(this).val();
                        selectedBudgets.push({
                            id: budgetId
                        });
                    });
                    
                    let count = selectedBudgets.length;
                    $('#selectedCount').text(count);
                    
                    if (count > 0) {
                        $('.bulk-actions-section').slideDown();
                        
                        $('.budget-checkbox').each(function() {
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
                    
                    let totalCheckboxes = $('.budget-checkbox').length;
                    let checkedCheckboxes = $('.budget-checkbox:checked').length;
                    $('#selectAll').prop('checked', totalCheckboxes === checkedCheckboxes);
                    $('#selectAll').prop('indeterminate', checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes);
                }
                
                $('#selectAll').change(function() {
                    $('.budget-checkbox').prop('checked', $(this).prop('checked'));
                    updateSelectedBudgets();
                });
                
                $(document).on('change', '.budget-checkbox', function() {
                    updateSelectedBudgets();
                });
                
                $('#bulkDeleteBtn').click(function() {
                    if (selectedBudgets.length === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Attention',
                            text: 'Veuillez sélectionner au moins un budget',
                            confirmButtonText: 'OK'
                        });
                        return;
                    }
                    
                    Swal.fire({
                        title: 'Confirmation',
                        text: `Êtes-vous sûr de vouloir supprimer ${selectedBudgets.length} budget(s) ?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Oui, supprimer',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            bulkDeleteBudgets();
                        }
                    });
                });
                
                function bulkDeleteBudgets() {
                    let budgetIds = selectedBudgets.map(b => b.id);
                    
                    Swal.fire({
                        title: 'Chargement...',
                        text: 'Suppression en cours',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    $.ajax({
                        url: '{{ route("budgets.bulk.delete") }}',
                        type: 'POST',
                        data: {
                            budget_ids: budgetIds,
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