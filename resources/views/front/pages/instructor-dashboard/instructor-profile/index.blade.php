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

                {{-- sidebar  --}}
                @include('front.pages.instructor-dashboard.sidebar')


                <div class="col-xl-9 col-md-8 wow fadeInRight" style="visibility: visible; animation-name: fadeInRight;">
                    <div class="wsus__dashboard_contant">
                        <div class="wsus__dashboard_contant_top d-flex flex-wrap justify-content-between">
                            <div class="wsus__dashboard_heading">
                                <h5>Update Your Information</h5>
                                <p>Manage your courses and its update like live, draft and insight.</p>
                            </div>

                        </div>



                        <form action="{{ route('student.update', auth()->user()->id) }}" method="POST"
                            class="wsus__dashboard_profile_update" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="wsus__dashboard_profile wsus__dashboard_profile_avatar">
                                <div class="img">
                                    <img id="profilePreview"
                                        src="{{ asset(auth()->user()->image ?? 'user-assets/images/dashboard_profile_img.png') }}"
                                        alt="profile" class="img-fluid w-100">
                                    <label for="profile_photo">
                                        <img src="{{ asset('user-assets/images/dash_camera.png') }}" alt="camera"
                                            class="img-fluid w-100">
                                    </label>

                                    <input name="image" type="file" id="profile_photo" hidden>
                                </div>
                                <div class="text">
                                    <h6>Your avatar</h6>
                                    <p>PNG or JPG no bigger than 400px wide and tall.</p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>Full Name</label>
                                        <input type="text" placeholder="Enter your name" name="name"
                                            value="{{ auth()->user()->name }}">
                                        <x-error-validation field="name"></x-error-validation>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>Headline</label>
                                        <input type="text" placeholder="Enter your headline" name="headline"
                                            value="{{ auth()->user()->headline }}">
                                        <x-error-validation field="headline"></x-error-validation>

                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>Email</label>
                                        <input type="text" placeholder="Enter your email" name="email"
                                            value="{{ auth()->user()->email }}">
                                        <x-error-validation field="email"></x-error-validation>
                                    </div>
                                </div>

                                <div class="col-xl-6">
                                    <div class="wsus__dashboard_profile_update_info ">
                                        <label>Gender</label>
                                        <select class="form-control" name="gender">
                                            <option value="">Select</option>
                                            <option @selected(auth()->user()->gender == 'male') value="male">Male</option>
                                            <option @selected(auth()->user()->gender == 'female') value="female">Female</option>
                                        </select>
                                        <x-error-validation field="gender"></x-error-validation>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>About Me</label>
                                        <textarea rows="7" placeholder="Your text here" name="bio">{{ auth()->user()->bio }}</textarea>
                                        <x-error-validation field="bio"></x-error-validation>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_btn">
                                        <button type="submit" class="common_btn">Update Profile</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>


                    <div class="wsus__dashboard_contant">
                        <div class="wsus__dashboard_contant_top d-flex flex-wrap justify-content-between">
                            <div class="wsus__dashboard_heading">
                                <h5>Update Your Payment Gateway</h5>
                                <p>Add your Payment</p>
                            </div>
                        </div>
                         {{-- Instructor payment gateway  --}}
                        <form action="{{ route('instructor.update-payout', auth()->user()->id) }}" method="POST" class="wsus__dashboard_profile_update">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-12">
                                        <div class="wsus__dashboard_profile_update_info mb-3">
                                            @foreach($gateways as $gateway)
                                            <span class="d-none gateway-{{ $gateway->id }}"> {!! $gateway->description !!} </span>
                                            @endforeach 

                                            <label class="form-label">Payment Gateway</label>
                                            <select name="gateway" class="form-select gateway">
                                                <option value="">Select</option>
                                                @foreach($gateways as $gateway)
                                                    <option value="{{ $gateway->name }}" data-id="{{ $gateway->id }}" 
                                                        @selected(auth()->user()->gatewayInfo->gateway == $gateway->name)>{{ $gateway->name }}</option>
                                                @endforeach
                                            </select>
                                            <x-error-validation field="gateway" class="invalid-feedback"></x-error-validation>
                                        </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="wsus__dashboard_profile_update_info mb-3">
                                        <label class="form-label">Gateway Description</label>
                                        <textarea name="information" class="form-control gateway_descreption" rows="5"
                                         placeholder="Enter your account details here...">{{ auth()->user()->gatewayInfo->information }}</textarea>
                                        <x-error-validation field="information" class="invalid-feedback"></x-error-validation>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_btn">
                                        <button type="submit" class="common_btn">Update Payout</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>


                    <div class="wsus__dashboard_contant">
                        <div class="wsus__dashboard_contant_top d-flex flex-wrap justify-content-between">
                            <div class="wsus__dashboard_heading">
                                <h5>Update Your Email/Password</h5>
                                <p>Add your new email or password here to update.</p>
                            </div>
                        </div>
                         {{-- password reset  --}}
                        <form action="{{ route('student.update-password', auth()->user()->id) }}" method="POST" class="wsus__dashboard_profile_update">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>Current Password</label>
                                        <input type="password" placeholder="Enter your current password"
                                            name="current_password" value="">
                                            <x-error-validation field="current_password"></x-error-validation>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>Password</label>
                                        <input type="password" placeholder="Enter your password" name="password"
                                            value="">
                                        <x-error-validation field="password"></x-error-validation>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>Confirm Password</label>
                                        <input type="password" placeholder="Enter your confirm password"
                                            name="password_confirmation" value="">
                                            <x-error-validation field="password_confirmation"></x-error-validation>
                                    </div>
                                </div>



                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_btn">
                                        <button type="submit" class="common_btn">Update Password</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    
                    <div class="wsus__dashboard_contant">
                        <div class="wsus__dashboard_contant_top d-flex flex-wrap justify-content-between">
                            <div class="wsus__dashboard_heading">
                                <h5>Update Social Information</h5>
                                <p>Put your social links here.</p>
                            </div>

                        </div>

                        {{-- Update Social Information --}}
                        <form action="{{ route('student.update-social', auth()->user()->id) }}" method="POST" class="wsus__dashboard_profile_update">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>Facebook</label>
                                        <input type="text" placeholder="Enter your facebook url" name="facebook"
                                            value="{{ auth()->user()->facebook }}">
                                            <x-error-validation field="facebook"></x-error-validation>

                                        </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>X</label>
                                        <input type="text" placeholder="Enter your x url" name="x"
                                            value="{{ auth()->user()->x }}">
                                            <x-error-validation field="x"></x-error-validation>
                                        </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>Linkedin</label>
                                        <input type="text" placeholder="Enter your linkedin url" name="linkedin"
                                            value="{{ auth()->user()->linkedin }}">
                                            <x-error-validation field="linkedin"></x-error-validation>
                                                                            </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>website</label>
                                        <input type="text" placeholder="Enter your website url" name="website"
                                            value="{{ auth()->user()->website }}">
                                            <x-error-validation field="website"></x-error-validation>
                                    </div>
                                </div>

                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>github</label>
                                        <input type="text" placeholder="Enter your github url" name="github"
                                            value="{{ auth()->user()->github }}">
                                            <x-error-validation field="github"></x-error-validation>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_btn">
                                        <button type="submit" class="common_btn">Update Socials</button>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!--===========================
                            DASHBOARD OVERVIEW END
                        ============================-->

                        <script>
    document.getElementById('profile_photo').addEventListener('change', function (e) {
        const file = e.target.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function (event) {
                document.getElementById('profilePreview').src = event.target.result;
            }

            reader.readAsDataURL(file);
        }
    });
</script>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('.gateway').on('change', function() {

                let id=$(this).find(':selected').data('id');

                $('.gateway_descreption').attr('placeholder',$('.gateway-' + id).html());
            });
        });
    </script>
@endpush