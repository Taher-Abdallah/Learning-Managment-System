@extends('front.layouts.master')

@section('content')
<!--===========================
                            BREADCRUMB START
                        ============================-->
<section class="wsus__breadcrumb" style="background: url({{ asset('user-assets') }}/images/breadcrumb_bg.jpg);">
    <div class="wsus__breadcrumb_overlay">
        <div class="container">
            <div class="row">
                <div class="col-12 wow fadeInUp">
                    <div class="wsus__breadcrumb_text">
                        <h1>Instructor Profile</h1>
                        <ul>
                            <li><a href="{{ route('home')  }}">Home</a></li>
                            <li>Instructor Profile</li>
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
                            DASHBOARD OVERVIEW START
                        ============================-->
<section class="wsus__dashboard mt_90 xs_mt_70 pb_120 xs_pb_100">
    <div class="container">
        <div class="row">

            {{-- sidebar --}}
            @include('front.pages.instructor-dashboard.sidebar')


            <div class="col-xl-9 col-md-8 wow fadeInRight" style="visibility: visible; animation-name: fadeInRight;">
                <div class="wsus__dashboard_contant">
                    <div class="wsus__dashboard_contant_top">
                        <div class="wsus__dashboard_heading">
                            <h5>Orders</h5>
                            <p>Manage your courses and its update like live, draft and insight.</p>
                        </div>
                    </div>

                    <div class="wsus__dash_order_table">
                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table class="table">
                                        <tbody>
                                            <tr>
                                                <th class="details">
                                                    COURSE NAME
                                                </th>
                                                <th class="sale">
                                                    PURCHASED BY
                                                </th>
                                                <th class="invoice">
                                                    INVOICE
                                                </th>
                                                <th class="date">
                                                    PRICE
                                                </th>
                                                <th class="method">
                                                    COMISSION
                                                </th>
                                                <th class="method">
                                                    EARNING
                                                </th>
                                                <th class="icon">

                                                </th>
                                            </tr>
                                            @forelse($orderItems as $orderItem)
                                            <tr>
                                                <td class="details">
                                                    <p class="rating">
                                                        <i class="fas fa-star" aria-hidden="true"></i>
                                                        <i class="fas fa-star" aria-hidden="true"></i>
                                                        <i class="fas fa-star" aria-hidden="true"></i>
                                                        <i class="fas fa-star-half-alt" aria-hidden="true"></i>
                                                        <i class="far fa-star" aria-hidden="true"></i>
                                                        <span>(5.0)</span>
                                                    </p>
                                                    <a class="title" href="#">{{ $orderItem->course->title }}</a>

                                                </td>
                                                <td class="sale">
                                                    <p>{{ $orderItem->order->user->name }}</p>
                                                </td>
                                                <td class="invoice">
                                                    <p>#{{ $orderItem->order->invoice_id }}</p>
                                                </td>
                                                <td class="date">
                                                    <p>$ {{ $orderItem->price }} </p>
                                                </td>
                                                <td class="method">
                                                    <p>$ {{ $orderItem->comission_rate ?? 0}}</p>
                                                </td>
                                                <td class="method">
                                                    
                                                    <p>$ {{ \App\Helpers\GlobalHelpers::calculateCommission($orderItem->price, $orderItem->comission_rate) }}</p>
                                                </td>
                                                <td class="icon">
                                                    <a href="dashboard_invoice.html">
                                                        <img src="{{ asset('user-assets') }}/images/eye.png" alt="eye"
                                                            class="img-fluid w-100">
                                                    </a>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="7" class="text-center">No orders found.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!--===========================
                            DASHBOARD OVERVIEW END
                        ============================-->



@endsection