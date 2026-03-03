<!doctype html>

<html lang="en">

@include('admin.layouts.head')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<body>
    <script src="{{ asset('admin-assets') }}/js/demo-theme.min.js?1692870487"></script>
    <div class="page">
        <!-- Sidebar -->
        @include('admin.layouts.sidebar')
        <!-- Header -->
        @include('admin.layouts.header')


    {{-- Page Content--}}
    <div class="page-wrapper">

    @yield('content')

    @include('admin.layouts.footer')
    </div>
    </div>



    {{-- scripts  --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/jquery-ui.min.js"></script>
    @stack('scripts')
    @include('admin.layouts.script')
</body>

</html>
