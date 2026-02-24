@extends('admin.layouts.master')

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Account Settings</h3>

            </div>





            <div class="card-body">
                <div class="card">

                    <div class="row g-0">
                        @include('admin.pages.settings.sidebar')

                        @yield('settings-content')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection