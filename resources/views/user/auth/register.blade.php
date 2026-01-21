<!DOCTYPE html>
<html lang="en">

@include('user.auth.layouts.head')

<body class="home_3">


    <!--============ PRELOADER START ===========-->
    @include('user.auth.layouts.load')
    <!--============ PRELOADER START ===========-->


    <!--===========================
        SIGN UP START
    ============================-->
    <section class="wsus__sign_in sign_up">
        <div class="row align-items-center">
            <div class="col-xxl-5 col-xl-6 col-lg-6 wow fadeInLeft">
                <div class="wsus__sign_img">
                    <img src="{{ asset('user-assets') }}/images/login_img_2.jpg" alt="login" class="img-fluid">
                    <a href="index.html">
                        <img src="{{ asset('user-assets') }}/images/logo.png" alt="EduCore" class="img-fluid">
                    </a>
                </div>
            </div>

<div class="col-xxl-4 col-xl-5 col-lg-6 col-md-9 m-auto">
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
                            <form action="{{ route('register.store', ['type' => 'student']) }}" method="POST">
                                @csrf
                                <h2>Sign Up<span>!</span></h2>
                                <p class="new_user">Already have an account? <a href="{{ route('login') }}">Sign In</a>
                                </p>
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label>First name</label>
                                            <input type="text" name="first_name" value="{{ old('first_name') }}"
                                                placeholder="First name">
                                            <x-error-validation field="first_name"></x-error-validation>
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label>Last name</label>
                                            <input type="text" name="last_name" value="{{ old('last_name') }}"
                                                placeholder="Last name">
                                            <x-error-validation field="last_name"></x-error-validation>
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label>Your email</label>
                                            <input type="email" name="email" value="{{ old('email') }}"
                                                placeholder="Your email">
                                            <x-error-validation field="email"></x-error-validation>
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label>Password</label>
                                            <input type="password" name="password" placeholder="Your password">
                                            <x-error-validation field="password"></x-error-validation>
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    id="flexCheckDefault">
                                                <label class="form-check-label" for="flexCheckDefault"> By clicking
                                                    Create
                                                    account, I agree that I have read and accepted the <a
                                                        href="#">Terms
                                                        of
                                                        Use</a> and <a href="#">Privacy Policy.</a>
                                                </label>
                                            </div>
                                            <button type="submit" class="common_btn">Sign Up</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>


                        {{-- instructor sign up   --}}
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel"
                            aria-labelledby="pills-profile-tab" tabindex="0">
                            <form action="{{ route('register.store', ['type' => 'instructor']) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                <h2>Sign Up<span>!</span></h2>

                                <p class="new_user">
                                    Already have an account? <a href="{{ route('login') }}">Sign In</a>
                                </p>

                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label>First name</label>
                                            <input type="text" name="first_name" value="{{ old('first_name') }}">
                                            <x-error-validation field="first_name" />
                                        </div>
                                    </div>

                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label>Last name</label>
                                            <input type="text" name="last_name" value="{{ old('last_name') }}">
                                            <x-error-validation field="last_name" />
                                        </div>
                                    </div>

                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label>Your email</label>
                                            <input type="email" name="email" value="{{ old('email') }}">
                                            <x-error-validation field="email" />
                                        </div>
                                    </div>

                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label>Document</label>
                                            <input type="file" name="document">
                                            <x-error-validation field="document" />
                                        </div>
                                    </div>

                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label>Password</label>
                                            <input type="password" name="password">
                                            <x-error-validation field="password" />
                                        </div>
                                    </div>

                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" required>
                                                <label class="form-check-label">
                                                    By clicking Create account, I agree to the
                                                    <a href="#">Terms of Use</a> and <a href="#">Privacy
                                                        Policy</a>
                                                </label>
                                            </div>

                                            <button type="submit" class="common_btn mt-3">
                                                Sign Up
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>

                    </div>
                </div>
                <a class="back_btn" href="{{ route('home') }}">Back to Home</a>

            </div>
    </section>
    <!--===========================
        SIGN UP END
    ============================-->


    @include('user.auth.layouts.scroll')


    @include('user.auth.layouts.script')

</body>

</html>
