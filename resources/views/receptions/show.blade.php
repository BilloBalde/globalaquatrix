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
                            <h4>Détails de la Réception</h4>
                            <h6>Réception #{{ $reception->id }}</h6>
                        </div>
                    </div>
                    @include('layouts.flash')
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label>ID</label>
                                        <input type="text" class="form-control" value="#{{ $reception->id }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label>Virement associé</label>
                                        <input type="text" class="form-control" value="#{{ $reception->virement_id }} - {{ $reception->virement->user->name ?? 'N/A' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label>Montant (USD)</label>
                                        <input type="text" class="form-control" value="{{ number_format($reception->montant_usd, 2, ',', ' ') }} USD" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label>Taux de change (USD → RMB)</label>
                                        <input type="text" class="form-control" value="{{ number_format($reception->taux_rmb, 2, ',', ' ') }}" readonly>
                                        <small class="text-muted">1 USD = {{ number_format($reception->taux_rmb, 2, ',', ' ') }} RMB</small>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label>Montant (RMB)</label>
                                        <input type="text" class="form-control" value="{{ number_format($reception->montant_rmb, 2, ',', ' ') }} RMB" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label>Date de création</label>
                                        <input type="text" class="form-control" value="{{ $reception->created_at->format('d/m/Y H:i:s') }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <a href="{{ route('receptions.edit', $reception->id) }}" class="btn btn-submit me-2">Modifier</a>
                                    <a href="{{ route('receptions.index') }}" class="btn btn-cancel">Retour à la liste</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.scripts')
        
        <style>
            .btn-submit {
                background-color: #0a58ca;
                color: white;
                padding: 10px 25px;
                border-radius: 5px;
                text-decoration: none;
                display: inline-block;
            }
            .btn-submit:hover {
                background-color: #0a58ca;
                opacity: 0.9;
                color: white;
            }
            .btn-cancel {
                background-color: #6c757d;
                color: white;
                padding: 10px 25px;
                border-radius: 5px;
                text-decoration: none;
            }
            .btn-cancel:hover {
                background-color: #5c636a;
                color: white;
            }
        </style>
    </body>
</html>