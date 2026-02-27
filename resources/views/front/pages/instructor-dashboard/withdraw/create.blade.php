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
                            <li><a href="{{ route('home') }}">Home</a></li>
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


            <div class="col-xl-9 col-md-8 wow fadeInRight">
                <div class="wsus__dashboard_contant">
                    <div class="wsus__dashboard_contant_top">
                        <div class="wsus__dashboard_heading relative">
                            <h5>Add Widthraw</h5>
                            <p>
                                Manage your Widthraw and its update like live, draft and
                                insight.
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-4 col-sm-6 wow fadeInUp"
                            style="visibility: visible; animation-name: fadeInUp;">
                            <div class="wsus__dash_earning">
                                <h6>Current Balance</h6>
                                <h3>$  {{ $currentBallance }}</h3>
                            </div>
                        </div>
                        <div class="col-xl-4 col-sm-6 wow fadeInUp"
                            style="visibility: visible; animation-name: fadeInUp;">
                            <div class="wsus__dash_earning">
                                <h6>Pending Payout</h6>
                                <h3>$ {{ $pendingBallance }}</h3>
                            </div>
                        </div>
                        <div class="col-xl-4 col-sm-6 wow fadeInUp"
                            style="visibility: visible; animation-name: fadeInUp;">
                            <div class="wsus__dash_earning">
                                <h6>Total Payout</h6>
                                <h3>$ {{ $totalPayout }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="wsus__dashboard_tab">
                        <form action="{{ route('instructor.withdraw.store') }}" method="POST"
                            class="wsus__dashboard_profile_update">
                            @csrf
                            <div class="row">

                                <div class="col-md-12">
                                    <table class="table table-bordered">
                                        <tr>
                                            <td><b> Gateway Name </b></td>
                                            <td>{{ auth()->user()?->gatewayInfo->gateway }}</td>
                                        </tr>

                                        <tr>
                                            <td><b>Gateway Info </b></td>
                                            <td>{!! auth()->user()?->gatewayInfo->information !!}</td>
                                        </tr>
                                    </table>
                                    <div class="wsus__dashboard_profile_update_info mb-3">
                                        <label class="form-label">Payout Amount</label>
                                        <input type="text" class="form-control" name="amount">
                                        <x-error-validation field="amount" />
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_btn">
                                        <button type="submit" class="common_btn">Request Payout</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
    </div>
</section>
@endsection