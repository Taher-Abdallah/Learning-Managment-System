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
                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
                                aria-selected="true">Student</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-profile" type="button" role="tab"
                                aria-controls="pills-profile" aria-selected="false">Instructor</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                            aria-labelledby="pills-home-tab" tabindex="0">
                            <form action="{{ route('login.store') }}" method="post">
                                @csrf
                                <h2>Log in<span>!</span></h2>
                                <p class="new_user">New User ? <a href="{{ route('register') }}">Create an Account</a>
                                </p>
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label>Email or Username*</label>
                                            <input type="text" name="email" id="email"
                                                value="{{ old('email') }}" placeholder="Email or Username">
                                            <x-error-validation field="email"></x-error-validation>
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label>Password* <a href="{{ route('password.request') }}">Forgot
                                                    Password?</a></label>
                                            <input type="password" name="password" placeholder="Password">
                                            <x-error-validation field="password"></x-error-validation>
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <div class="form-check">
                                                <input class="form-check-input" name="remember" type="checkbox"
                                                    value="1" id="flexCheckDefault">
                                                <label class="form-check-label" for="flexCheckDefault">
                                                    Remember Me
                                                </label>
                                            </div>
                                            <button type="submit" class="common_btn">Sign In</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <p class="or">or</p>
                            <ul class="social_login d-flex flex-wrap list-unstyled gap-2">
                                <li style="flex: 1; min-width: 120px;">
                                    <a href="{{ route('socialite.redirect', 'google')  }}" class="btn btn-white w-100">
                                        <span class="me-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" style="color: #ea4335;"
                                                class="icon" width="24" height="24" viewBox="0 0 24 24"
                                                stroke-width="2" stroke="currentColor" fill="none"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M20.945 11a9 9 0 1 1 -3.284 -5.997l-2.655 2.392a5.5 5.5 0 1 0 2.119 4.01l-5.125 0l0 -2.405l8.945 0z" />
                                            </svg>
                                        </span>
                                        Google
                                    </a>
                                </li>
                                {{-- GITHUB --}}
                                <li style="flex: 1; min-width: 120px;">
                                    <a href="{{ route('socialite.redirect', 'github')  }}" class="btn btn-white w-100">
                                        <span class="me-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" style="color: #000000;"
                                                class="icon" width="24" height="24" viewBox="0 0 24 24"
                                                stroke-width="2" stroke="currentColor" fill="none"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M9 19c-4.3 1.4 -4.3 -2.5 -6 -3m12 5v-3.5c0 -1 .1 -1.4 -.5 -2c2.8 -.3 5.5 -1.4 5.5 -6a4.6 4.6 0 0 0 -1.3 -3.2a4.2 4.2 0 0 0 -.1 -3.2s-1.1 -.3 -3.5 1.3a12.1 12.1 0 0 0 0 6l-2 .5" />
                                            </svg>
                                        </span>
                                        Github
                                    </a>
                                </li>


                            </ul>
                            
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel"
                            aria-labelledby="pills-profile-tab" tabindex="0">
                            <form action="#">
                                <h2>Log in<span>!</span></h2>
                                <p class="new_user">New User ? <a href="sign_up.html">Create an Account</a></p>
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label>Email or Username*</label>
                                            <input type="text" placeholder="Email or Username">
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label>Email or Username* <a href="#">Forgot Password?</a></label>
                                            <input type="password" placeholder="Password">
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    name="remember" id="flexCheckDefault1">
                                                <label class="form-check-label" for="flexCheckDefault1">
                                                    Remember Me
                                                </label>
                                            </div>
                                            <button type="submit" class="common_btn">Sign In</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <p class="or">or</p>
                            <ul class="social_login d-flex flex-wrap">
                                <li>
                                    <a href="#">
                                        <span><img src="{{ asset('user-assets') }}/images/google_icon.png"
                                                alt="Google" class="img-fluid"></span>
                                        Google
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <a class="back_btn" href="index.html">Back to Home</a>
    </section>
    <!--===========================
        SIGN IN END
    ============================-->


    @include('user.auth.layouts.scroll')


    @include('user.auth.layouts.script')

</body>

</html>
