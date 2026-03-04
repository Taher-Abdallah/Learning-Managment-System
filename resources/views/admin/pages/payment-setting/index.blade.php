@extends('admin.layouts.master')

@section('content')


<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Payment Settings</h3>
                </div>
                <div class="card-body">
                    <div class="card">
                        <div class="card-header">
                            <ul class="nav nav-tabs card-header-tabs nav-fill" data-bs-toggle="tabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a href="#paybal-setting" class="nav-link active" data-bs-toggle="tab"
                                        aria-selected="true" role="tab">Paypal Settings</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a href="#stripe-setting" class="nav-link" data-bs-toggle="tab"
                                        aria-selected="false" role="tab" tabindex="-1">Stripe Settings</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a href="#tabs-activity-5" class="nav-link" data-bs-toggle="tab"
                                        aria-selected="false" role="tab" tabindex="-1">Activity</a>
                                </li>
                            </ul>
                        </div>

                        <div class="card-body">
                            <div class="tab-content">
                                <div class="tab-pane active show" id="paybal-setting" role="tabpanel">
                                    <h4>Paypal Settings</h4>

                                    <form action="{{ route('admin.payment-settings.update') }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="row">
                                            <div class="col-md-5">
                                                <div class="mb-3">
                                                    {{-- paybal mode --}}
                                                    <label for="paypal_mode">PayPal Mode</label>
                                                    <select class="form-control" id="paypal_mode" name="paypal_mode">
                                                        <option
                                                            @selected(config('gatway_settings.paypal_mode')=='sandbox' )
                                                            value="sandbox">Sandbox</option>
                                                        <option @selected(config('gatway_settings.paypal_mode')=='live'
                                                            ) value="live">Live</option>
                                                    </select>
                                                    <x-error-validation field="paypal_mode" />
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="mb-3">
                                                    {{-- cuurrency --}}
                                                    <label for="currency">Currency</label>
                                                    <select class="form-control" id="currency" name="currency">
                                                        @foreach(config('gatway_currency.paypal_currencies') as $key =>
                                                        $currency)
                                                        <option
                                                            @selected(config('gatway_settings.currency')==$currency['code'])
                                                            value="{{ $currency['code'] }}">{{ $currency['code'] }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                    <x-error-validation field="currency" />
                                                </div>
                                            </div>

                                            <div class="col-md-2">
                                                <div class="mb-3">
                                                    <label class="form-label"> Rate (USD) </label>
                                                    <input type="text" class="form-control" name="paypal_rate"
                                                        value="{{ config('gatway_settings.paypal_rate') }}">
                                                    <x-error-validation field="rate" />
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    {{-- client id --}}
                                                    <label for="paypal_client_id">PayPal Client ID</label>
                                                    <input type="text" class="form-control" id="paypal_client_id"
                                                        name="paypal_client_id"
                                                        value="{{ config('gatway_settings.paypal_client_id') }}">
                                                    <x-error-validation field="paypal_client_id" />
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    {{-- secret --}}
                                                    <label for="paypal_secret">PayPal Client Secret</label>
                                                    <input type="text" class="form-control" id="paypal_secret"
                                                        name="paypal_client_secret"
                                                        value="{{ config('gatway_settings.paypal_client_secret') }}">
                                                    <x-error-validation field="paypal_secret" />
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    {{-- app id --}}
                                                    <label for="paypal_app_id">PayPal App ID</label>
                                                    <input type="text" class="form-control" id="paypal_app_id"
                                                        name="paypal_app_id"
                                                        value="{{ config('gatway_settings.paypal_app_id') }}">
                                                    <x-error-validation field="paypal_app_id" />
                                                </div>
                                            </div>


                                            <button type="submit" class="btn btn-primary mt-3">Save Settings</button>
                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane" id="stripe-setting" role="tabpanel">
                                    <h4>Stripe tab</h4>
                                    <form action="{{ route('admin.stripe-settings.update') }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="row">
                                            <div class="col-md-5">
                                                <div class="mb-3">
                                                    {{-- paybal mode --}}
                                                    <label for="stripe_status">Stripe Status</label>
                                                    <select class="form-control" id="stripe_status"
                                                        name="stripe_status">
                                                        <option
                                                            @selected(config('gatway_settings.stripe_status')=='active') 
                                                            value="active">Active
                                                        </option>
                                                        <option
                                                            @selected(config('gatway_settings.stripe_status')=='inactive')
                                                            value="inactive">Inactive</option>
                                                    </select>
                                                    <x-error-validation field="stripe_status" />
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-5">
                                                <div class="mb-3">
                                                    <label for="currency">Currency</label>
                                                    <select class="form-control" id="currency" name="stripe_currency">
                                                        @foreach(config('gatway_currency.stripe_currencies') as $currency)
                                                        <option
                                                            @selected(config('gatway_settings.currency')==$currency)
                                                            value="{{ $currency }}">{{ $currency }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                    <x-error-validation field="stripe_currency" />
                                                </div>
                                            </div>

                                            <div class="col-md-2">
                                                <div class="mb-3">
                                                    <label class="form-label"> Rate (USD) </label>
                                                    <input type="text" class="form-control" name="stripe_rate"
                                                        value="{{ config('gatway_settings.stripe_rate') }}">
                                                    <x-error-validation field="stripe_rate" />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    {{-- client id --}}
                                                    <label for="stripe_publishable_key"> Publishable Key</label>
                                                    <input type="text" class="form-control" id="stripe_publishable_key"
                                                        name="stripe_publishable_key"
                                                        value="{{ config('gatway_settings.stripe_publishable_key') }}">
                                                    <x-error-validation field="stripe_publishable_key" />
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    {{-- secret --}}
                                                    <label for="stripe_secret"> Client Secret</label>
                                                    <input type="text" class="form-control" id="stripe_secret"
                                                        name="stripe_secret"
                                                        value="{{ config('gatway_settings.paypal_client_secret') }}">
                                                    <x-error-validation field="stripe_secret" />
                                                </div>
                                            </div>


                                            <button type="submit" class="btn btn-primary mt-3">Save Settings</button>
                                        </div>
                                    </form>
                                </div>


                                <div class="tab-pane" id="tabs-activity-5" role="tabpanel">
                                    <h4>Activity tab</h4>
                                    <div>Donec ac vitae diam amet vel leo egestas consequat rhoncus in luctus amet,
                                        facilisi sit mauris
                                        accumsan nibh habitant senectus</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection