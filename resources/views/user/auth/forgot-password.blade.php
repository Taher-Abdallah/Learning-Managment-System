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
                            <form action="{{ route('password.email') }}" method="post">
                                @csrf
                                <h2> Forget Password </h2> <br>
                                <div class="mb-4 text-sm text-gray-600">
                                    {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
                                </div>
                                </p>
                                @if (session('status'))
                                    <div class="alert alert-success mb-4" role="alert">
                                        {{ __('A password reset link has been sent to the email address you provided during registration.') }}
                                    </div>
                                @endif
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <div class="mb-4">
                                            </div>

                                            <label>Email or Username*</label>
                                            <input type="text" name="email" id="email"
                                                value="{{ old('email') }}" placeholder="Email or Username">
                                            <x-error-validation field="email"></x-error-validation>
                                        </div>
                                    </div>

                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <button type="submit" class="common_btn">Email Password Reset Link</button>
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
