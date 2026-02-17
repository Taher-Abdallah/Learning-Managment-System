@extends('front.layouts.master')

@section('content')
<!--===========================
            BREADCRUMB START
        ============================-->
<section class="wsus__breadcrumb" style="background: url({{ asset('user-assets') }}/images/breadcrumb_bg.jpg)">
    <div class="wsus__breadcrumb_overlay">
        <div class="container">
            <div class="row">
                <div class="col-12 wow fadeInUp">
                    <div class="wsus__breadcrumb_text">
                        <h1>Shopping Cart</h1>
                        <ul>
                            <li><a href="#">Home</a></li>
                            <li>Shopping Cart</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--===========================
            BREADCRUMB END
        ============================-->

<!--===========================
            CART VIEW START
        ============================-->

        @livewire('cart.index')
<!--===========================
            CART VIEW END
        ============================-->
@endsection