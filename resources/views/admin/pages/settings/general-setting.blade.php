@extends('admin.pages.settings.layout')
@section('settings-content')
<div class="col-12 col-md-9 d-flex flex-column">
    <div class="card-body">
        <h2 class="mb-4">My Account</h2>

        <h3 class="card-title mt-4">Website Profile</h3>
        <form action="{{ route('admin.settings.update') }}" method="POST">
        <div class="row g-3">
                @csrf
                @method('PUT')
            <div class="col-md-12">
                <div class="form-label">Site Name</div>
                <input type="text" name="site_name" class="form-control" value="{{config('settings.site_name')}}">
                <x-error-validation field="site_name" />
            </div>
            <div class="col-md-6">
                <div class="form-label">Phone</div>
                <input type="text" name="phone" class="form-control" value="{{ config('settings.phone') }}">
                <x-error-validation field="phone" />
            </div>
            <div class="col-md-6">
                <div class="form-label">Location</div>
                <input type="text" name="location" class="form-control" value="{{ config('settings.location') }}">
                <x-error-validation field="location" />
            </div>

            <div class="col-md-6">
                <div class="form-label">Site Default Currency</div>
                <select  name="default_currency" class="form-select">
                    <option  value="">Select Currency</option>
                    @foreach(config('gatway_currency.stripe_currencies') as $currency)
                    <option @selected(config('settings.default_currency')==$currency) value="{{ $currency }}">{{ $currency }}</option>
                    @endforeach
                </select>
                <x-error-validation field="default_currency" />
            </div>

            <div class="col-md-6">
                <div class="form-label">Currency Icon</div>
                <input  type="text" name="currency_icon" class="form-control" value="{{ config('settings.currency_icon') }}">
                <x-error-validation field="currency_icon" />
            </div>
        </div>

    </div>
    <div class="card-footer bg-transparent mt-auto">
        <div class="btn-list justify-content-end">
            <button type="button" class="btn">
                Cancel
            </button>
            <button type="submit" class="btn btn-primary">
                Submit
            </button>
        </div>
    </div>
    </form>
</div>
@endsection