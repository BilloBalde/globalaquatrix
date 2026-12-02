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
                            <h4>Liste des Paiements</h4>
                            <h6>Gerer vos Paiements</h6>
                        </div>
                        <div class="page-btn">
                            <a href="{{ route('factures.index') }}"><img src="{{ asset('assets/img/icons/return1.svg') }}" alt="img"></a>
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
                                <div class="wordset">
                                    <ul>
                                        <li>
                                            <a href="{{ route('payments.export') }}"
                                            data-bs-toggle="tooltip" 
                                            data-bs-placement="top" 
                                            title="PDF (Toutes les ventes)"
                                            class="btn btn-sm btn-danger"
                                            style="padding: 5px 10px;">
                                                <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="pdf" style="width: 16px; height: 16px;">
                                                <span style="margin-left: 5px;">PDF</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('payments.exportExcel') }}"
                                            data-bs-toggle="tooltip" 
                                            data-bs-placement="top" 
                                            title="Excel (Toutes les ventes)"
                                            class="btn btn-sm btn-success"
                                            style="padding: 5px 10px;">
                                                <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="excel" style="width: 16px; height: 16px;">
                                                <span style="margin-left: 5px;">Excel</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card" id="filter_inputs">
                                <div class="card-body pb-0">
                                    <form action="{{ route('payments.index') }}" method="GET">
                                        @csrf
                                        <div class="row">
                                            <div class="col-lg-3 col-sm-6 col-12">
                                                <div class="form-group">
                                                    <select name="facture_id" id="facture_id" class="form-control">
                                                        <option value="">Select Facture</option>
                                                        @foreach ($factures as $item)
                                                        <option value="{{ $item->id }}" {{ request('facture_id') == $item->id ? 'selected' : '' }}>{{ $item->numero_facture }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-6 col-12">
                                                <div class="form-group">
                                                    <select name="paid_by" id="paid_by" class="form-control">
                                                        <option value="">Select Moyen Pay</option>
                                                        <option value="cash" {{ request('paid_by') == 'cash' ? 'selected' : '' }}>cash</option>
                                                        <option value="check" {{ request('paid_by') == 'check' ? 'selected' : '' }}>check</option>
                                                        <option value="orange money" {{ request('paid_by') == 'orange money' ? 'selected' : '' }}>orange money</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-6 col-12">
                                                <div class="form-group">
                                                    <input type="date" name="created_at" value="{{ request('created_at') }}" placeholder="date creation" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-6 col-12 d-flex align-items-center">
                                                <div class="form-group d-flex">
                                                    <button type="submit" class="btn btn-filters me-2"><img src="assets/img/icons/search-whites.svg" alt="img"></button>
                                                    <a href="{{ route('payments.index') }}" class="btn btn-secondary">Reset</a>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table datanew">
                                    <thead>
                                        <tr>
                                            <th>Date Payement</th>
                                            <th>Facture</th>
                                            <th>Versement (FG)</th>
                                            <th>Total Payé (FG)</th>
                                            <th>Reste à Payer (FG)</th>
                                            <th>Payé par</th>
                                            <th style="min-width: 200px;">Note</th>
                                            <th>Reçu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($dataTable as $item)
                                        <tr>
                                            <td>{{ $item->created_at }}</td>
                                            <td>
                                                <span class="badge bg-info text-white">{{ $item->numeroFacture }}</span>
                                            </td>
                                            <td>
                                                <span class="fw-bold text-success">{{ number_format($item->versement, 0, ',', ' ') }} FG</span>
                                            </td>
                                            <td>
                                                <span class="fw-bold text-primary">{{ number_format($item->total_paye, 0, ',', ' ') }} FG</span>
                                            </td>
                                            <td>
                                                @php
                                                    $reste = $item->reste;
                                                    $badgeClass = $reste <= 0 ? 'success' : ($reste < $item->versement ? 'warning' : 'danger');
                                                @endphp
                                                <span class="badge bg-{{ $badgeClass }}">
                                                    {{ number_format($reste, 0, ',', ' ') }} FG
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">{{ ucfirst($item->paid_by) }}</span>
                                            </td>
                                            <td style="max-width: 300px; word-wrap: break-word; white-space: normal; word-break: break-word;">
                                                {{ $item->note ?? '-' }}
                                            </td>
                                            <td>
                                                @if ($item->receipt_number)
                                                    <a href="{{ route('receipts.payments.show', $item->id) }}" class="btn btn-sm btn-outline-info" title="Voir le reçu">
                                                        <i class="fas fa-print"></i> Reçu
                                                    </a>
                                                @else
                                                    <span class="text-muted">N/A</span>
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
                font-size: 13px;
                padding: 12px 8px;
            }
            
            .table tbody td {
                vertical-align: middle;
                padding: 10px 8px;
                font-size: 12px;
            }
            
            /* Badge styling */
            .badge {
                padding: 5px 10px;
                font-weight: 500;
                font-size: 11px;
            }
            
            /* Hover effect */
            .table tbody tr:hover {
                background-color: #f5f5f5;
                transition: background-color 0.2s ease;
            }
            
            /* Money column alignment */
            td:nth-child(3), td:nth-child(4), td:nth-child(5) {
                font-weight: 600;
            }
            
            /* Word wrap for notes column */
            td:nth-child(7) {
                max-width: 300px;
                word-wrap: break-word;
                white-space: normal;
                word-break: break-word;
                line-height: 1.4;
            }
            
            /* Badge colors */
            .bg-warning {
                background-color: #ffc107 !important;
                color: #000 !important;
            }
            
            .bg-info {
                background-color: #0dcaf0 !important;
            }
            
            .bg-secondary {
                background-color: #6c757d !important;
            }
            
            /* Button styling */
            .btn-outline-info {
                border: 1px solid #0dcaf0;
                color: #0dcaf0;
                padding: 4px 10px;
                font-size: 11px;
            }
            
            .btn-outline-info:hover {
                background-color: #0dcaf0;
                color: white;
            }
        </style>
        @include('layouts.scripts')
    </body>
</html>