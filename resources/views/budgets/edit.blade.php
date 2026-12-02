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
                            <h4>Gestion Budgets</h4>
                            <h6>Modifier Budget</h6>
                        </div>
                    </div>
                    @include('layouts.flash')
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('budgets.update', $budget->id) }}" method="post" id="Register">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="user_id">Utilisateur</label>
                                            <select name="user_id" id="user_id" class="form-control">
                                                @foreach($users as $user)
                                                    @if (Auth::user()->role_id == 2)
                                                    <option value="{{ $user->id }}" {{ old('user_id', $budget->user_id) == $user->id ? 'selected' : '' }}>
                                                        {{ $user->name }}
                                                    </option>    
                                                    @endif
                                                @endforeach
                                            </select>
                                            @error('user_id')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="amount">Montant (FG)</label>
                                            <input type="number" step="0.01" id="amount" name="amount" class="form-control" value="{{ old('amount', $budget->amount) }}" placeholder="0.00">
                                            @error('amount')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <button type="submit" class="btn btn-submit me-2">Mettre à jour</button>
                                        <a href="{{ route('budgets.index') }}" class="btn btn-cancel">Annuler</a>
                                    </div>
                                </div>
                            </form>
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