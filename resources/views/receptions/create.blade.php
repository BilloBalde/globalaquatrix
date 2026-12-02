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
                            <h4>Gestion Réceptions</h4>
                            <h6>Ajout Réception</h6>
                        </div>
                    </div>
                    @include('layouts.flash')
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('receptions.store') }}" method="post" id="Register">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="virement_id">Virement</label>
                                            <select name="virement_id" id="virement_id" class="form-control" {{ isset($virement) ? 'disabled' : '' }}>
                                                <option value="">Sélectionner Virement</option>
                                                @foreach($virements as $virementItem)
                                                    <option value="{{ $virementItem->id }}" 
                                                        {{ (isset($virement) && $virement->id == $virementItem->id) || old('virement_id') == $virementItem->id ? 'selected' : '' }}
                                                        data-montant-usd="{{ $virementItem->montantUSD }}"
                                                        data-user="{{ $virementItem->user->name ?? 'N/A' }}">
                                                        #{{ $virementItem->id }} - {{ $virementItem->user->name ?? 'N/A' }} - {{ number_format($virementItem->montantUSD, 2) }} USD
                                                    </option>
                                                @endforeach
                                            </select>
                                            @if(isset($virement))
                                                <input type="hidden" name="virement_id" value="{{ $virement->id }}">
                                            @endif
                                            @error('virement_id')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="montant_usd">Montant (USD)</label>
                                            <input type="number" step="0.01" id="montant_usd" name="montant_usd" class="form-control" value="{{ old('montant_usd', isset($virement) ? $virement->montantUSD : '') }}" placeholder="0.00">
                                            @error('montant_usd')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <small class="text-muted" id="usdInfo"></small>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="taux_rmb">Taux de change (USD → RMB)</label>
                                            <input type="number" step="0.01" id="taux_rmb" name="taux_rmb" class="form-control" value="{{ old('taux_rmb', 7.2) }}" placeholder="Taux">
                                            @error('taux_rmb')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <small class="text-muted">1 USD = ? RMB</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="montant_rmb">Montant (RMB)</label>
                                            <input type="text" id="montant_rmb" name="montant_rmb" class="form-control" readonly style="background-color: #f5f5f5; font-weight: bold;" value="{{ old('montant_rmb') }}">
                                            @error('montant_rmb')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <small class="text-muted">Calculé automatiquement: Montant USD × Taux</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <button type="submit" class="btn btn-submit me-2">Enregistrer</button>
                                        <a href="{{ route('receptions.index') }}" class="btn btn-cancel">Annuler</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.scripts')
        
        <script>
            $(document).ready(function() {
                // Calculate montant_rmb = montant_usd * taux_rmb
                function calculateMontantRMB() {
                    let montantUSD = parseFloat($('#montant_usd').val()) || 0;
                    let tauxRMB = parseFloat($('#taux_rmb').val()) || 0;
                    let montantRMB = montantUSD * tauxRMB;
                    
                    // Format with 2 decimal places
                    $('#montant_rmb').val(montantRMB.toFixed(2));
                }
                
                // Auto-fill montant_usd from selected virement
                $('#virement_id').on('change', function() {
                    let selectedOption = $(this).find('option:selected');
                    let montantUSD = selectedOption.data('montant-usd');
                    let userName = selectedOption.data('user');
                    
                    if (montantUSD) {
                        $('#montant_usd').val(montantUSD.toFixed(2));
                        $('#usdInfo').html('Montant disponible du virement: ' + montantUSD.toFixed(2) + ' USD').css('color', 'green');
                    } else {
                        $('#usdInfo').html('');
                    }
                    
                    calculateMontantRMB();
                });
                
                // Attach event listeners
                $('#montant_usd, #taux_rmb').on('input keyup change', function() {
                    calculateMontantRMB();
                });
                
                // Trigger change on virement select to auto-fill if needed
                if ($('#virement_id').val()) {
                    $('#virement_id').trigger('change');
                }
                
                // Initial calculation if values exist
                calculateMontantRMB();
            });
        </script>
        
        <style>
            .btn-submit {
                background-color: #0a58ca;
                color: white;
                padding: 10px 25px;
                border-radius: 5px;
                border: none;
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