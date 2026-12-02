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
                        <h4>{{ __('proforma.create_title') }}</h4>
                    </div>
                    <div class="page-btn">
                        <a href="{{ url()->previous() }}" class="btn btn-added" id="leave-page-btn">
                            <img src="{{ asset('assets/img/icons/return1.svg') }}" alt="img" class="me-2">
                        </a>
                    </div>
                </div>
                @include('layouts.flash')
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('commandes.store') }}" id="commandForm" method="POST" enctype="multipart/form-data">
                            @csrf
                            <meta name="csrf-token" content="{{ csrf_token() }}">
                            <div class="row">
                                <div class="col-lg-2 col-sm-2 col-6">
                                    <div class="form-group">
                                        <label for="store_id">{{ __('proforma.store_label') }}</label>
                                        <select name="store_id" id="store_id" class="form-control">
                                            @if ($userStoreId)
                                                <option value="{{ $userStoreId }}" selected>{{ App\Models\Store::find($userStoreId)->store_name }}</option>
                                            @else
                                                @foreach ($shops as $item)
                                                    <option value="{{ $item->id }}">{{ $item->store_name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('store_id')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-2 col-6">
                                    <div class="form-group">
                                        <label for="currency">{{ __('proforma.currency_label') }}</label>
                                        <select name="currency" id="currency" class="form-control">
                                            <option value="">{{ __('proforma.select_currency') }}</option>
                                            <option value="{{ tenant_currency() }}">{{ tenant_currency() }}</option>
                                            <option value="USD">USD</option>
                                            <option value="RMB">RMB</option>
                                        </select>
                                        @error('currency')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-2 col-6">
                                    <div class="form-group">
                                        <label for="taux">{{ __('proforma.exchange_rate_label') }} {{ tenant_currency() }}</label>
                                        <input type="text" class="form-control" id="taux" name="taux" placeholder="{{ __('proforma.exchange_rate_placeholder') }}" value="{{ old('Taux', 1) }}">
                                        @error('taux')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-2 col-12">
                                    <div class="form-group">
                                        <label for="date_achat">{{ __('proforma.purchase_date_label') }}</label>
                                        <input type="date" class="form-control" id="date_achat" name="date_achat" placeholder="{{ __('proforma.purchase_date_placeholder') }}" value="{{ old('date_achat', \Carbon\Carbon::now()) }}">
                                        @error('date_proforma')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-2 col-12">
                                    <div class="form-group">
                                        <label for="shippment">{{ __('proforma.shipping_clearance_label') }}</label>
                                        <input type="text" class="form-control" id="shippment" name="shippment" placeholder="{{ __('proforma.shipping_clearance_placeholder') }}" value="{{ old('shippment') }}">
                                        @error('shippement')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-2 col-12">
                                    <div class="form-group">
                                        <label for="total_cbm">{{ __('proforma.total_cbm_label') }}</label>
                                        <input type="text" class="form-control" id="total_cbm" name="total_cbm" placeholder="{{ __('proforma.total_cbm_placeholder') }}" value="{{ old('total_cbm') }}">
                                        @error('shippement')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-lg-8 col-sm-8 col-12">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="affect_stock" name="affect_stock" value="1" style="width: 3em; height: 1.5em;">
                                        <label class="form-check-label fw-bold ms-2" for="affect_stock" style="font-size: 1.1rem;">
                                            <i class="fas fa-boxes me-2"></i>{{ __('proforma.affect_stock_label') }}
                                        </label>
                                        <small class="text-muted d-block mt-1 ms-5">
                                            <i class="fas fa-info-circle me-1"></i>
                                            {{ __('proforma.affect_stock_help') }}
                                        </small>
                                    </div>
                                </div>
                                <div  class="col-lg-4 col-sm-4 col-12">
                                    <div class="form-group">
                                        <label for="commission">% vente</label>
                                        <input type="text" class="form-control" id="commission" name="commission" placeholder="Commission" value="{{ old('commission') }}">
                                        @error('commission')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="modal fade" id="gateModal" tabindex="-1" aria-hidden="true"
                                 data-bs-backdrop="static" data-bs-keyboard="false">
                              <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg">
                                  <div class="modal-header border-0">
                                    <h5 class="modal-title">
                                      {{ __('proforma.gate_modal_title') }}
                                    </h5>
                                  </div>
                                  <div class="modal-body pt-0">
                                    <p class="text-muted mb-4">{{ __('proforma.gate_modal_message') }}</p>
                                    <div class="mb-3">
                                      <label for="modal_monnaie" class="form-label">{{ __('proforma.currency_label') }}</label>
                                        <select id="modal_monnaie" class="form-control">
                                            <option value="">{{ __('proforma.select_currency') }}</option>
                                            <option value="{{ tenant_currency() }}">{{ tenant_currency() }}</option>
                                            <option value="USD">USD</option>
                                            <option value="RMB">RMB</option>
                                        </select>
                                      <div class="invalid-feedback">{{ __('proforma.gate_modal_currency_error') }}</div>
                                    </div>
                                    <div class="mb-3">
                                      <label for="modal_taux" class="form-label">{{ __('proforma.exchange_rate_label') }} {{ tenant_currency() }}</label>
                                      <input type="text" id="modal_taux" class="form-control" placeholder="{{ __('proforma.exchange_rate_placeholder') }}">
                                      <div class="invalid-feedback">{{ __('proforma.gate_modal_taux_error') }}</div>
                                    </div>
                                    <div class="mb-3">
                                      <label for="modal_shippment" class="form-label">{{ __('proforma.shipping_clearance_label') }}</label>
                                      <input type="text" id="modal_shippment" class="form-control" placeholder="{{ __('proforma.gate_modal_shippment_placeholder') }}">
                                      <div class="invalid-feedback">{{ __('proforma.gate_modal_shippment_error') }}</div>
                                    </div>
                                    <div class="mb-2">
                                      <label for="modal_total_cbm" class="form-label">{{ __('proforma.total_cbm_label') }}</label>
                                      <input type="number" step="0.001" min="0" id="modal_total_cbm" class="form-control" placeholder="{{ __('proforma.gate_modal_cbm_placeholder') }}">
                                      <div class="invalid-feedback">{{ __('proforma.gate_modal_cbm_error') }}</div>
                                    </div>
                                    <small class="text-muted">{{ __('proforma.gate_modal_footer_note') }}</small>
                                  </div>
                                  <div class="modal-footer border-0">
                                    <button type="button" id="modalContinueBtn" class="btn btn-primary" disabled>{{ __('proforma.gate_modal_continue_button') }}</button>
                                  </div>
                                </div>
                              </div>
                            </div>

                            <!-- Table for adding products dynamically -->
                            <div class="row">
                                <div class="table-responsive mb-3">
                                    <table class="table" id="orderTable">
                                        <thead>
                                            <tr>
                                                <th>{{ __('proforma.table_header_product_name') }}</th>
                                                <th>{{ __('proforma.table_header_cartons') }}</th>
                                                <th>{{ __('proforma.table_header_qty_per_ctn') }}</th>
                                                <th>{{ __('proforma.table_header_cbm') }}</th>
                                                <th>Prix achat <span id="monnaie_info"></span></th>
                                                <th>Prix achat FG</th>
                                                <th>Prix achat unit</th>
                                                <th>Prix Vente unit</th>
                                                <th>{{ __('proforma.table_header_subtotal') }}</th>
                                                <th>{{ __('proforma.table_header_actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Dynamic Rows Will Be Added Here -->
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th class="text-right"><strong>{{ __('proforma.total_label') }}</strong></th>
                                                <th id="totalCarton" class="text-right" style="font-weight:bold;">0</th>
                                                <th id="totalPcs" class="text-right" style="font-weight:bold;">0</th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th id="totalSubtotal" class="text-right" style="font-weight:bold;">0.00</th>
                                                <input type="hidden" name="total_subtotal" id="total_subtotal" />{{ tenant_currency() }}
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <!-- Add Row Button -->
                            <div class="row">
                                <div class="col-lg-12">
                                    <a href="javascript:void(0);" class="btn btn-primary" id="addRowButton">{{ __('proforma.add_row_button') }}</a>
                                </div>
                            </div>

                            <!-- Submit / Cancel -->
                            <div class="col-lg-12 mt-3">
                                <button type="submit" id="submitFormbutton" class="btn btn-submit me-2">{{ __('proforma.submit_button') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Modal -->
    <div class="modal fade" id="alertModal" tabindex="-1" aria-labelledby="alertModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="alertModalLabel">{{ __('proforma.warning_modal_title') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{ __('proforma.warning_modal_message') }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('proforma.close_button') }}</button>
                </div>
            </div>
        </div>
    </div>
    @include('proformas.footer')
</body>
</html>