<!DOCTYPE html>
<html lang="en">

@include('user.auth.layouts.head')


<body class="home_3">


    <!--============ PRELOADER START ===========-->
    @include('user.auth.layouts.load')
    <!--============ PRELOADER START ===========-->


    <!--===========================
        SIGN IN START
    ============================-->
    <section class="wsus__sign_in">
        <div class="row align-items-center">
            <div class="col-xxl-5 col-xl-6 col-lg-6 wow fadeInLeft">
                <div class="wsus__sign_img">
                    <img src="{{ asset('user-assets') }}/images/login_img_1.jpg" alt="login" class="img-fluid">
                    <a href="index.html">
                        <img src="{{ asset('user-assets') }}/images/logo.png" alt="EduCore" class="img-fluid">
                    </a>
                </div>
            </div>
            <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-9 m-auto wow fadeInRight">
                <div class="wsus__sign_form_area">
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                            aria-labelledby="pills-home-tab" tabindex="0">
                            <form action="{{ route('password.store') }}" method="post">
                                @csrf
                                <h2>Reset Password</h2> <br>
                                <div class="mb-4 text-sm text-gray-600">
                                    {{ __('Please enter your new password and confirm it.') }}
                                </div>
                                </p>
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <!-- Password Reset Token -->
                                            <input type="hidden" name="token" value="{{ $request->route('token') }}">

                                            
                                            <label for="email">Email</label>
                                            <input type="email" name="email" id="email"
                                                value="{{ $request->email }}" readonly>
                                        </div>
                                    </div>

                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label for="password">New Password</label>
                                            <input type="password" name="password" id="password" required>
                                            <x-error-validation field="password"></x-error-validation>
                                        </div>
                                    </div>

                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label for="password_confirmation">Confirm Password</label>
                                            <input type="password" name="password_confirmation"
                                                id="password_confirmation" required>
                                            <x-error-validation field="password_confirmation"></x-error-validation>
                                        </div>
                                    </div>

                                    <div class="col-xl-12 text-center">
                                        <div class="wsus__login_form_input">
                                            <button type="submit" class="common_btn">Reset Password</button>
                                        </div>
                                    </div>
                                </div>
                            </form>



                            <a class="back_btn" href="{{ url()->previous()}}">Back to Home</a>
    </section>
    <!--===========================
        SIGN IN END
    ============================-->


    @include('user.auth.layouts.scroll')


    @include('user.auth.layouts.script')

</body>

</html>
