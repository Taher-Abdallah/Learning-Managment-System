@extends('admin.pages.settings.layout')
@section('settings-content')
<div class="col-12 col-md-9 d-flex flex-column">
    <div class="card-body">
        <h2 class="mb-4">My Account</h2>

        <h3 class="card-title mt-4">Comission Setting</h3>
        <form action="{{ route('admin.settings.instructor-commission.update') }}" method="POST">
            <div class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-md-12">
                    <div class="form-label">Instructor Commission Per Sale (%)</div>
                    <input type="text" name="instructor_commission" class="form-control" value="{{config('settings.instructor_commission')}}">
                    <x-error-validation field="instructor_commission" />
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