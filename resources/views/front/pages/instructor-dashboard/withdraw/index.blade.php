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
                        <div class="wsus__dashboard_heading relative">
                            <h5>Withdraw</h5>
                            <p>Manage your Withdraw</p>
                            <a class="common_btn" href="{{ route('instructor.withdraw.create') }}">+ add withdraw</a>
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