@extends('front.layouts.master')

@section('content')
    <section class="wsus__breadcrumb" style="background: url(images/breadcrumb_bg.jpg);">
        <div class="wsus__breadcrumb_overlay">
            <div class="container">
                <div class="row">
                    <div class="col-12 wow fadeInUp">
                        <div class="wsus__breadcrumb_text">
                            <h1>Become-Instructor Dashboard</h1>
                            <ul>
                                <li><a href="#">Home</a></li>
                                <li>Become-Instructor Dashboard</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="wsus__dashboard mt_90 xs_mt_70 pb_120 xs_pb_100">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-md-4 wow fadeInLeft">
                    <div class="wsus__dashboard_sidebar">
                        <div class="wsus__dashboard_sidebar_top">
                            <div class="dashboard_banner">
                                <img src="{{ asset('user-assets') }}/images/single_topic_sidebar_banner.jpg" alt="img" class="img-fluid">
                            </div>
                            <div class="img">
                                <img src="{{ asset('user-assets') }}/images/dashboard_profile_img.png" alt="profile" class="img-fluid w-100">
                            </div>
                            <h4>{{ auth()->user()->name }}</h4>
                            <p class="text-capitalize">{{ auth()->user()->role }}</p>
                        </div>
                        <ul class="wsus__dashboard_sidebar_menu">
                            <li><a href="#" class="active"><i class="fas fa-th-large"></i> Dashboard</a></li>
                            <li><a href="#"><i class="fas fa-user"></i> Profile</a></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                                        Sign Out
                                    </a>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-9 col-md-8 wow fadeInRight">
                    <div class="wsus__dashboard_content">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white py-3">
                                <h5 class="mb-0">Become an Instructor</h5>
                            </div>
                            <div class="card-body p-4">
                                <form action="{{ route('user.update-instructor', auth()->user()->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="form-group">
                                        <label class="mb-2">Upload Your Document (PDF, JPG, PNG)</label>
                                        <input type="file" name="document" class="form-control">
                                        <x-error-validation field="document"></x-error-validation>
                                    </div>
                                    
                                    <div class="form-group mt-4">
                                        <button type="submit" class="common_btn">Submit Request</button>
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