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
                            <h6>Modifier Virement #{{ $virement->id }}</h6>
                        </div>
                    </div>
                    
                    @include('layouts.flash')
                    
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('virements.update', $virement->id) }}" method="POST" id="virementForm">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="user_id">Utilisateur <span class="text-danger">*</span></label>
                                            @if (Auth::user()->role_id == 3)
                                            <input type="text" name="user_id" class="form-control" value="{{ Auth::user()->id }}" readonly>
                                            @else
                                            <select name="user_id" id="user_id" class="form-control">
                                                <option value="">Sélectionner un utilisateur</option>
                                                @foreach($users as $user)
                                                    @if ($user->role_id == 3)
                                                        <option value="{{ $user->id }}" {{ old('user_id', $virement->user_id) == $user->id ? 'selected' : '' }}>
                                                            {{ $user->name }}
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                            @endif
                                            @error('user_id')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="status">Statut <span class="text-danger">*</span></label>
                                            <select name="status" id="status" class="form-control">
                                                <option value="en attente" {{ old('status', $virement->status) == 'en attente' ? 'selected' : '' }}>En attente</option>
                                                <option value="accepted" {{ old('status', $virement->status) == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                            </select>
                                            @error('status')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="montantFG">Montant (FG) <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" id="montantFG" name="montantFG" class="form-control" value="{{ old('montantFG', $virement->montantFG) }}" placeholder="0.00">
                                            @error('montantFG')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="frais">Frais (FG) <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" id="frais" name="frais" class="form-control" value="{{ old('frais', $virement->frais) }}" placeholder="0.00">
                                            @error('frais')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="taux">Taux de change <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" id="taux" name="taux" class="form-control" value="{{ old('taux', $virement->taux) }}" placeholder="Taux (FG → USD)">
                                            @error('taux')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <small class="text-muted">1 USD = ? FG</small>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="montantUSD">Montant (USD) <span class="text-danger">*</span></label>
                                            <input type="text" id="montantUSD" name="montantUSD" class="form-control" readonly style="background-color: #f5f5f5; font-weight: bold;" value="{{ old('montantUSD', $virement->montantUSD) }}">
                                            <small class="text-muted">Calculé automatiquement: Montant FG × Taux</small>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-12">
                                        <button type="submit" class="btn btn-submit me-2">Mettre à jour</button>
                                        <a href="{{ route('virements.index') }}" class="btn btn-cancel">Annuler</a>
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
                // Calculate montantUSD = montantFG * taux
                function calculateMontantUSD() {
                    let montantFG = parseFloat($('#montantFG').val()) || 0;
                    let taux = parseFloat($('#taux').val()) || 0;
                    let montantUSD = montantFG / taux;
                    
                    // Format with 2 decimal places
                    $('#montantUSD').val(montantUSD.toFixed(2));
                }
                
                // Attach event listeners
                $('#montantFG, #taux').on('input keyup change', function() {
                    calculateMontantUSD();
                });
                
                // Initial calculation if values exist
                calculateMontantUSD();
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