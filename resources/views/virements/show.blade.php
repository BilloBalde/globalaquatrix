<!DOCTYPE html>
<html lang="en">
    @include('layouts.head')
    <body>
        <div id="global-loader">
            <div class="whirly-loader"></div>
        </div>

        <div class="main-wrapper">
            @include('layouts.header')
            @include('layouts.sidebar')

            <div class="page-wrapper">
                <div class="content">
                    <div class="page-header">
                        <div class="page-title">
                            <h4>Gestion Virements</h4>
                            <h6>Détails du Virement #{{ $virement->id }}</h6>
                        </div>
                    </div>
                    
                    @include('layouts.flash')
                    
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="40%">ID</th>
                                            <td>#{{ $virement->id }}</td>
                                        </tr>
                                        <tr>
                                            <th>Utilisateur</th>
                                            <td>{{ $virement->user->name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Montant (FG)</th>
                                            <td>{{ number_format($virement->montantFG, 2, ',', ' ') }} FG</td>
                                        </tr>
                                        <tr>
                                            <th>Frais</th>
                                            <td>{{ number_format($virement->frais, 2, ',', ' ') }} FG</td>
                                        </tr>
                                        <tr>
                                            <th>Taux de change</th>
                                            <td>{{ number_format($virement->taux, 2, ',', ' ') }} (1 USD = {{ number_format($virement->taux, 2, ',', ' ') }} FG)</td>
                                        </tr>
                                        <tr>
                                            <th>Montant (USD)</th>
                                            <td>{{ number_format($virement->montantUSD, 2, ',', ' ') }} USD</td>
                                        </tr>
                                        <tr>
                                            <th>Statut</th>
                                            <td>
                                                @if($virement->status == 'en attente')
                                                    <span class="badge bg-warning text-dark">En attente</span>
                                                @else
                                                    <span class="badge bg-success">Accepted</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Date de création</th>
                                            <td>{{ $virement->created_at->format('d/m/Y H:i:s') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Dernière modification</th>
                                            <td>{{ $virement->updated_at->format('d/m/Y H:i:s') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="row mt-3">
                                <div class="col-lg-12">
                                    <a href="{{ route('virements.edit', $virement->id) }}" class="btn btn-submit me-2">Modifier</a>
                                    <a href="{{ route('virements.index') }}" class="btn btn-cancel">Retour à la liste</a>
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
            .badge {
                padding: 5px 10px;
                border-radius: 20px;
                font-size: 12px;
            }
        </style>
    </body>
</html>