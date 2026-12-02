@extends('layouts.template')
@section('content')
<div class="content">

    <!-- BUDGET SECTION FOR MANAGER (role_id != 3) -->
    @if(auth()->user()->role_id != 3)
    <div class="budget-section mb-4">
        <div class="row">
            <div class="col-md-3">
                <div class="metric-card budget-card" style="background: linear-gradient(135deg, #1e3c72, #2a5298);">
                    <div class="dash-count" style="background: transparent;">
                        <div class="dash-counts">
                            <h5 class="opacity-75 mb-1">Budget Global</h5>
                            <h4 class="mb-0">{{ numberDelimiter($globalBudget) }} FG</h4>
                        </div>
                        <div class="dash-imgs">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="metric-card reception-card" style="background: linear-gradient(135deg, #11998e, #38ef7d);">
                    <div class="dash-count" style="background: transparent;">
                        <div class="dash-counts">
                            <h5 class="opacity-75 mb-1">Réceptions Globales</h5>
                            <h4 class="mb-0">{{ numberDelimiter($globalReception) }} FG</h4>
                            <small class="opacity-75">(Virements réceptionnés)</small>
                        </div>
                        <div class="dash-imgs">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="metric-card purchases-card" style="background: linear-gradient(135deg, #e65c00, #f9d423);">
                    <div class="dash-count" style="background: transparent;">
                        <div class="dash-counts">
                            <h5 class="opacity-75 mb-1">Total Achats</h5>
                            <h4 class="mb-0">{{ numberDelimiter($totalAchatsGlobal) }} FG</h4>
                        </div>
                        <div class="dash-imgs">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="metric-card balance-card" style="background: linear-gradient(135deg, #c31432, #240b36);">
                    <div class="dash-count" style="background: transparent;">
                        <div class="dash-counts">
                            <h5 class="opacity-75 mb-1">Balance Manager</h5>
                            <h4 class="mb-0 {{ $balanceManager >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ numberDelimiter($balanceManager) }} FG
                            </h4>
                            <small class="opacity-75">Budget + Réceptions - Achats</small>
                        </div>
                        <div class="dash-imgs">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- BUDGET SECTION FOR GERANT (role_id == 3) -->
    @if(auth()->user()->role_id == 3)
    <div class="budget-section mb-4">
        <div class="row">
            <div class="col-md-4">
                <div class="metric-card virement-card" style="background: linear-gradient(135deg, #1e3c72, #2a5298);">
                    <div class="dash-count" style="background: transparent;">
                        <div class="dash-counts">
                            <h5 class="opacity-75 mb-1">Mes Virements</h5>
                            <h4 class="mb-0">{{ numberDelimiter($globalVirementGerant ?? 0) }} FG</h4>
                            <small class="opacity-75">(Montant + Frais)</small>
                        </div>
                        <div class="dash-imgs">
                            <i class="fas fa-paper-plane"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="metric-card sales-card" style="background: linear-gradient(135deg, #11998e, #38ef7d);">
                    <div class="dash-count" style="background: transparent;">
                        <div class="dash-counts">
                            <h5 class="opacity-75 mb-1">Mes Ventes</h5>
                            <h4 class="mb-0">{{ numberDelimiter($totalVentesGerant ?? 0) }} FG</h4>
                        </div>
                        <div class="dash-imgs">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="metric-card balance-gerant-card" style="background: linear-gradient(135deg, #c31432, #240b36);">
                    <div class="dash-count" style="background: transparent;">
                        <div class="dash-counts">
                            <h5 class="opacity-75 mb-1">Balance Gérant</h5>
                            <h4 class="mb-0 {{ ($balanceGerant ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ numberDelimiter($balanceGerant ?? 0) }} FG
                            </h4>
                            <small class="opacity-75">Ventes - Virements - Dépenses</small>
                        </div>
                        <div class="dash-imgs">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Dépenses card for gerant -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="metric-card expenses-card" style="background: linear-gradient(135deg, #e65c00, #f9d423);">
                <div class="dash-count" style="background: transparent;">
                    <div class="dash-counts">
                        <h5 class="opacity-75 mb-1">Mes Dépenses</h5>
                        <h4 class="mb-0">{{ numberDelimiter($totalDepensesGerant ?? 0) }} FG</h4>
                    </div>
                    <div class="dash-imgs">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card expenses-card" style="background: linear-gradient(135deg, #26c846, #f9d423);">
                <div class="dash-count" style="background: transparent;">
                    <div class="dash-counts">
                        <h5 class="opacity-75 mb-1">Mes Gains</h5>
                        <h4 class="mb-0">{{ numberDelimiter($gain_gerant ?? 0) }} FG</h4>
                    </div>
                    <div class="dash-imgs">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card expenses-card" style="background: linear-gradient(135deg, #19a1ce, #f9d423);">
                <div class="dash-count" style="background: transparent;">
                    <div class="dash-counts">
                        <h5 class="opacity-75 mb-1">Gains Boutique</h5>
                        <h4 class="mb-0">{{ numberDelimiter($gains_boutique ?? 0) }} FG</h4>
                    </div>
                    <div class="dash-imgs">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- EXISTING STORE SECTION (for manager view with multiple stores) -->
    @if(auth()->user()->role_id !== 3)
    @foreach (App\Models\Store::all() as $item)
    <div class="store-section mb-4">
        <div class="store-header d-flex align-items-center mb-3">
            <i class="fas fa-store me-2 text-primary"></i>
            <h3 class="mb-0">{{ $item->store_name }}</h3>
        </div>
        
        @php
        $total_purchases = App\Models\Achat::where('store_id', $item->id)->selectRaw('SUM(grand_total) as total')->value('total');
        $total_sales = App\Models\Facture::where('store_id', $item->id)->sum('montant_total');
        $total_expenses = 0.00;
        if (auth()->user()->role_id == 3) {
            $total_expenses = App\Models\Expense::where('user_id', App\Models\Store::find($item->id)->user_id)->sum('amount');
        }else {
            $total_expenses = App\Models\Expense::all()->sum('amount');
        }
        $gains = App\Models\Sale::where('store_id', $item->id)->sum('interet');
        $total_credits_store = App\Models\Facture::where('store_id', $item->id)->sum('reste');
        $total_quantities_store = App\Models\StoreProduct::where('store_id', $item->id)->sum('quantity');
        @endphp
        
        <div class="store-metrics-grid">
            <div class="metric-card metric-card-1">
                <div class="dash-widget">
                    <div class="dash-widgetimg">
                        <span class="metric-icon bg-success">
                            <i class="fas fa-shopping-cart"></i>
                        </span>
                    </div>
                    <div class="dash-widgetcontent">
                        <h5 class="mb-1">{{ numberDelimiter($total_purchases) }} FG</h5>
                        <h6 class="text-muted">Total Achat</h6>
                    </div>
                </div>
            </div>
            
            <div class="metric-card metric-card-2">
                <div class="dash-widget dash1">
                    <div class="dash-widgetimg">
                        <span class="metric-icon bg-primary">
                            <i class="fas fa-chart-line"></i>
                        </span>
                    </div>
                    <div class="dash-widgetcontent">
                        <h5 class="mb-1">{{ numberDelimiter($total_sales) }} FG</h5>
                        <h6 class="text-muted">Total Ventes</h6>
                    </div>
                </div>
            </div>
            
            <div class="metric-card metric-card-3">
                <div class="dash-count das3" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                    <div class="dash-counts">
                        <h4 class="mb-1">{{ numberDelimiter($total_credits_store) }} FG</h4>
                        <h5 class="opacity-75">Dettes (non payé)</h5>
                    </div>
                    <div class="dash-imgs">
                        <i class="fas fa-credit-card"></i>
                    </div>
                </div>
            </div>
            
            <div class="metric-card metric-card-4">
                <div class="dash-count das1" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                    <div class="dash-counts">
                        <h4 class="mb-1">{{ $total_quantities_store }}</h4>
                        <h5 class="opacity-75">Quantité en Stock</h5>
                    </div>
                    <div class="dash-imgs">
                        <i class="fas fa-boxes"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
    @endif

    <!-- EXISTING SITE METRICS -->
    <div class="row mb-4">
        @if(Auth::user()->role_id != 3)
        <div class="col-md-3">
            <a href="{{ route('customers.index') }}" class="dash-count das3 text-decoration-none metric-card quick-action">
                <div class="dash-counts">
                    <h4 class="mb-1">{{ numberDelimiter($total_gains_all) }} FG</h4>
                    <h5 class="opacity-75">Gain total</h5>
                </div>
                <div class="dash-imgs">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('customers.index') }}" class="dash-count das3 text-decoration-none metric-card quick-action">
                <div class="dash-counts">
                    <h4 class="mb-1">{{ numberDelimiter($gain_manager) }} FG</h4>
                    <h5 class="opacity-75">Gain Manager</h5>
                </div>
                <div class="dash-imgs">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('customers.index') }}" class="dash-count das3 text-decoration-none metric-card quick-action">
                <div class="dash-counts">
                    <h4 class="mb-1">{{ numberDelimiter($gain_gerant) }} FG</h4>
                    <h5 class="opacity-75">Gain Gerant</h5>
                </div>
                <div class="dash-imgs">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('customers.index') }}" class="dash-count das3 text-decoration-none metric-card quick-action">
                <div class="dash-counts">
                    <h4 class="mb-1">{{ numberDelimiter($gain_boutique) }} FG</h4>
                    <h5 class="opacity-75">Gain Boutique</h5>
                </div>
                <div class="dash-imgs">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </a>
        </div>
        @endif
        <div class="col-md-3">
            <a href="{{ route('expenses.index') }}" class="dash-count das3 text-decoration-none metric-card quick-action">
                <div class="dash-counts">
                    <h4 class="mb-1">{{ numberDelimiter($total_expenses) }} FG</h4>
                    <h5 class="opacity-75">Depenses</h5>
                </div>
                <div class="dash-imgs">
                    <i class="fas fa-file-invoice"></i>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('reports.daily') }}" class="dash-count das1 text-decoration-none metric-card quick-action">
                <div class="dash-counts">
                    <h4 class="mb-1">Rapport Journalier</h4>
                    <h5 class="opacity-75">(achats/ventes/dépenses)</h5>
                </div>
                <div class="dash-imgs">
                    <i class="fas fa-chart-pie"></i>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('movements.index') }}" class="dash-count das4 text-decoration-none metric-card quick-action">
                <div class="dash-counts">
                    <h4 class="mb-1">Mouvements</h4>
                    <h5 class="opacity-75">(achats/ventes/dépenses)</h5>
                </div>
                <div class="dash-imgs">
                    <i class="fas fa-file-invoice"></i>
                </div>
            </a>
        </div>
    </div>

    <!-- EXISTING CHARTS SECTION -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card card-chart">
                <div class="card-header border-0 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Ventes & Achats</h5>
                </div>
                <div class="card-body pt-3">
                    <div id="sales_charts"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- EXISTING DAILY REPORT SECTION -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header border-0 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Rapport Journalier</h5>
                    <div class="search-set">
                        <div class="search-input">
                            <a class="btn btn-searchset btn-sm" id="filter_search">
                                <i class="fas fa-filter me-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="card-body border-top" id="filter_inputs" style="display: none;">
                    <form action="{{ route('home') }}" method="GET">
                        <div class="row g-3">
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label class="form-label small text-muted mb-1">Client</label>
                                    <select name="customer_id" id="customer_id" class="form-control form-control-sm">
                                        <option value="">Sélectionner Client</option>
                                        @foreach ($customers as $item)
                                        <option value="{{ $item->id }}" {{ request('customer_id') == $item->id ? 'selected' : '' }}>{{ $item->customerName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label class="form-label small text-muted mb-1">Date</label>
                                    <input type="date" name="created_at" value="{{ request('created_at') }}" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 d-flex align-items-end">
                                <div class="form-group d-flex gap-2">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-search me-1"></i> Rechercher
                                    </button>
                                    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-times me-1"></i> Annuler
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                
                <div class="card-body pt-0">
                    <div class="table-responsive">
                        <table class="table table-hover datanew">
                            <thead class="table-light">
                                <tr>
                                    <th>Date Commande</th>
                                    <th>Client</th>
                                    <th class="text-center">Quantité</th>
                                    <th class="text-end">Montant Total</th>
                                    <th class="text-end">Montant Payé</th>
                                    <th class="text-end">Reste à payer</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($grouped as $key => $factures)
                                    @php
                                        [$customerId, $date] = explode('|', $key);
                                        $customer = \App\Models\Customer::find($customerId);
                                        $totalQuantity = $factures->sum('quantity');
                                        $totalMontant = $factures->sum('montant_total');
                                        $totalReste = $factures->sum('reste');
                                        $totalPaye = $factures->sum(function ($facture) {
                                            return optional($facture->paiements()->latest()->first())->total_paye ?? 0;
                                        });
                                    @endphp
                                <tr>
                                    <td class="fw-medium">{{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-medium">{{ $customer->customerName ?? 'N/A' }}</span>
                                            @if($customer && $customer->phone)
                                            <small class="text-muted">{{ $customer->phone }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark">{{ $totalQuantity }}</span>
                                    </td>
                                    <td class="text-end fw-medium">{{ number_format($totalMontant, 2) }} FG</td>
                                    <td class="text-end text-success">{{ number_format($totalPaye, 2) }} FG</td>
                                    <td class="text-end">
                                        <span class="badge {{ $totalReste > 0 ? 'bg-warning' : 'bg-success' }}">
                                            {{ number_format($totalReste, 2) }} FG
                                        </span>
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

    <!-- EXISTING RECENT SALES -->
    <div class="card">
        <div class="card-header border-0 pb-0">
            <h5 class="card-title mb-0">Ventes Récentes</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead class="table-light">
                        <tr>
                            <th>N° Facture</th>
                            <th>Produit</th>
                            <th class="text-center">Quantité</th>
                            <th class="text-end">Prix Unitaire</th>
                            <th class="text-end">Sous-total</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestSales as $item)
                        <tr>
                            <td>
                                <span class="badge bg-light text-dark">{{ $item->numeroFacture }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="product-img me-3">
                                        <img src="{{ asset('products/' . $item->produitImage) }}" alt="{{ $item->produit }}" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                    </div>
                                    <div>
                                        <span class="fw-medium">{{ $item->produit }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end">{{ numberDelimiter($item->product->price_sale_ctn ?? 0) }} FG</td>
                            <td class="text-end fw-medium text-primary">{{ numberDelimiter($item->prixTotal) }} FG</td>
                            <td>{{ \Carbon\Carbon::parse($item->updated_at)->format('d/m/Y H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    /* Budget Section */
    .budget-section {
        margin-bottom: 24px;
    }
    
    .budget-section .metric-card {
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .budget-section .metric-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    
    .budget-section .dash-count {
        padding: 20px;
        color: white;
        border-radius: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .budget-section .dash-counts h4 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .budget-section .dash-counts h5 {
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 0;
    }
    
    .budget-section .dash-imgs i {
        font-size: 48px;
        opacity: 0.8;
    }
    
    .text-success {
        color: #00ff00 !important;
    }
    
    .text-danger {
        color: #ff4444 !important;
    }
    
    /* Store Section */
    .store-section {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        border: 1px solid #eef2f7;
    }

    .store-header {
        padding-bottom: 15px;
        border-bottom: 2px solid #f1f5f9;
    }

    .store-header h3 {
        font-size: 1.3rem;
        font-weight: 600;
        color: #2c3e50;
    }

    .store-metrics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 16px;
    }

    .metric-card {
        transition: all 0.3s ease;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #eef2f7;
    }

    .metric-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .metric-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 18px;
    }

    .dash-widget {
        background: white;
        padding: 20px;
    }

    .dash-widgetimg .metric-icon {
        margin: 0;
    }

    .dash-widgetcontent h5 {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .dash-widgetcontent h6 {
        font-size: 13px;
        color: #64748b !important;
    }

    .dash-count {
        padding: 20px;
        color: white;
        border-radius: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .dash-counts h4 {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .dash-counts h5 {
        font-size: 13px;
        opacity: 0.9;
    }

    .dash-imgs i {
        font-size: 32px;
        opacity: 0.9;
    }

    .quick-action {
        transition: all 0.3s ease;
        border-radius: 8px;
        text-decoration: none;
        display: block;
    }

    .quick-action:hover {
        transform: translateY(-3px);
        text-decoration: none;
    }

    /* Chart Card */
    .card-chart {
        border: none;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .card-chart .card-header {
        background: white;
        border-bottom: 1px solid #eef2f7;
    }

    /* Table Improvements */
    .table-hover tbody tr:hover {
        background-color: #f8fafc;
    }

    .table thead th {
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        color: #64748b;
        border-bottom: 2px solid #eef2f7;
    }

    .table tbody td {
        vertical-align: middle;
        padding: 12px 16px;
        border-color: #eef2f7;
    }

    .badge {
        font-weight: 500;
        padding: 4px 10px;
        font-size: 12px;
    }

    /* Filter Section */
    #filter_inputs {
        border-top: 1px solid #eef2f7;
        background: #f8fafc;
    }

    .btn-searchset {
        background: #3b82f6;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
    }

    .btn-searchset:hover {
        background: #2563eb;
        color: white;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .store-metrics-grid {
            grid-template-columns: 1fr;
        }
        
        .budget-section .row {
            gap: 15px;
        }
        
        .store-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Toggle filter section
        document.getElementById('filter_search').addEventListener('click', function () {
            var filterSection = document.getElementById('filter_inputs');
            if (filterSection.style.display === 'none') {
                filterSection.style.display = 'block';
            } else {
                filterSection.style.display = 'none';
            }
        });

        // Initialize chart
        if (document.getElementById('sales_charts')) {
            var options = {
                series: [
                    {
                        name: 'Ventes',
                        data: @json($sales),
                    },
                    {
                        name: 'Achats',
                        data: @json($purchases),
                    }
                ],
                colors: ['#28C76F', '#EA5455'],
                chart: {
                    type: 'bar',
                    height: 300,
                    toolbar: {
                        show: true,
                        tools: {
                            download: true,
                            zoom: false,
                            zoomin: false,
                            zoomout: false,
                            pan: false,
                            reset: false
                        }
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '50%',
                        borderRadius: 6,
                        borderRadiusApplication: 'end',
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: @json($months),
                    labels: {
                        style: {
                            colors: '#64748b',
                            fontSize: '12px'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        formatter: function (val) {
                            return val.toLocaleString() + ' FG';
                        },
                        style: {
                            colors: '#64748b',
                            fontSize: '12px'
                        }
                    }
                },
                fill: {
                    opacity: 1
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val.toLocaleString() + ' FG';
                        }
                    }
                },
                grid: {
                    borderColor: '#e2e8f0',
                    strokeDashArray: 4,
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right',
                    fontSize: '14px'
                }
            };

            var chart = new ApexCharts(document.querySelector("#sales_charts"), options);
            chart.render();
        }

        // Add hover effect to metric cards
        const metricCards = document.querySelectorAll('.metric-card');
        metricCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transition = 'all 0.3s ease';
            });
        });
    });
</script>
@endsection