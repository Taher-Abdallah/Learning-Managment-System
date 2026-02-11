<!DOCTYPE html>
<html lang="en">

@stack('styles')
@include('front.layouts.head')

<body class="home_3">


    <!--============ PRELOADER START ===========-->
    <div id="preloader">
        <div class="preloader_icon">
            <img src="{{ asset('user-assets') }}/images/preloader.png" alt="Preloader" class="img-fluid">
        </div>
    </div>
    <!--============ PRELOADER START ===========-->


    <!--===========================
        HEADER START
    ============================-->
    @include('front.layouts.header')
    <!--===========================
        HEADER END
    ============================-->


    <!--===========================
        MAIN MENU 3 START
    ============================-->
    @include('front.layouts.navbar')
    <!--===========================
        MAIN MENU 3 END
    ============================-->


    <!--============================
        STICKY MENU START
    ==============================-->
    <div class="mobile_menu_area">
        <div class="mobile_menu_area_top">
            <a class="mobile_menu_logo" href="index.html">
                <img src="{{ asset('user-assets') }}/images/logo.png" alt="EduCore">
            </a>
            <div class="mobile_menu_icon d-block d-lg-none" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasWithBothOptions" aria-controls="offcanvasWithBothOptions">
                <span class="mobile_menu_icon"><i class="far fa-stream menu_icon_bar"></i></span>
            </div>
        </div>

        <div class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1" id="offcanvasWithBothOptions">
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"><i
                    class="fal fa-times"></i></button>
            <div class="offcanvas-body">

                <ul class="mobile_menu_header d-flex flex-wrap">
                    <li><a href="cart_view.html"><i class="far fa-shopping-basket"></i> <span>2</span></a>
                    </li>
                    <li><a href="dashboard.html"><i class="far fa-user"></i></a></li>
                </ul>

                <form class="mobile_menu_search">
                    <input type="text" placeholder="Search">
                    <button type="submit"><i class="far fa-search"></i></button>
                </form>

                <div class="mobile_menu_item_area">
                    <nav>
                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                            <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home"
                                aria-selected="true">menu</button>
                            <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile"
                                aria-selected="false">Categories</button>
                        </div>
                    </nav>
                    <div class="tab-content" id="nav-tabContent">
                        <div class="tab-pane fade show active" id="nav-home" role="tabpanel"
                            aria-labelledby="nav-home-tab" tabindex="0">
                            <ul class="main_mobile_menu">
                                <li class="mobile_dropdown">
                                    <a href="#">home</a>
                                    <ul class="inner_menu">
                                        <li><a class="active" href="index.html">Home style 01</a></li>
                                        <li><a href="index_2.html">Home style 02</a></li>
                                        <li><a href="index_3.html">Home style 03</a></li>
                                        <li><a href="index_4.html">Home style 04</a></li>
                                        <li><a href="index_5_dark.html">Home Dark</a></li>
                                    </ul>
                                </li>
                                <li class="mobile_dropdown">
                                    <a href="#">courses</a>
                                    <ul class="inner_menu">
                                        <li><a href="courses.html">Courses</a></li>
                                        <li><a href="courses_details.html">Course details</a></li>
                                        <li><a href="course_video.html">Course video</a></li>
                                    </ul>
                                </li>
                                <li class="mobile_dropdown">
                                    <a href="#">shop</a>
                                    <ul class="inner_menu">
                                        <li><a href="products.html">product</a></li>
                                        <li><a href="products_2.html">product 2</a></li>
                                        <li><a href="product_details.html">product details</a></li>
                                    </ul>
                                </li>
                                <li class="mobile_dropdown">
                                    <a href="#">pages</a>
                                    <ul class="inner_menu">
                                        <li><a href="about.html">about us</a></li>
                                        <li><a href="category.html">Categories</a></li>
                                        <li><a href="cart_view.html">cart view</a></li>
                                        <li><a href="checkout.html">checkout</a></li>
                                        <li><a href="contact.html">contact</a></li>
                                        <li><a href="payment.html">payment</a></li>
                                        <li><a href="pricing.html">pricing</a></li>
                                        <li><a href="student_reviews.html">student review</a></li>
                                        <li><a href="instructor.html">Instructor</a></li>
                                        <li><a href="instructor_details.html">Instructor details</a></li>
                                        <li><a href="instructor_finder.html">Instructor finder</a></li>
                                        <li><a href="error.html">error</a></li>
                                        <li><a href="faq.html">faq</a></li>
                                        <li><a href="sign_in.html">sign in</a></li>
                                        <li><a href="sign_up.html">sign up</a></li>
                                        <li><a href="forum.html">forum</a></li>
                                        <li><a href="forum_categories.html">forum Categories</a></li>
                                        <li><a href="forum_create_topic.html">forum create topic</a></li>
                                        <li><a href="forum_single_topic.html">forum single topic</a></li>
                                        <li><a href="dashboard.html">Dashboard</a></li>
                                    </ul>
                                </li>
                                <li class="mobile_dropdown">
                                    <a href="#">blog</a>
                                    <ul class="inner_menu">
                                        <li><a href="blogs.html">blog grid view</a></li>
                                        <li><a href="blog_list.html">blog list view</a></li>
                                        <li><a href="blog_details.html">blog details</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab"
                            tabindex="0">
                            <ul class="main_mobile_menu">
                                <li class="mobile_dropdown">
                                    <a href="#">
                                        <span>
                                            <img src="{{ asset('user-assets') }}/images/menu_category_icon_1.png" alt="Category" class="img-fluid">
                                        </span>
                                        Development
                                    </a>
                                    <ul class="inner_menu">
                                        <li><a href="courses_details.html">Web Design</a></li>
                                        <li><a href="courses_details.html">Web Development</a></li>
                                        <li><a href="courses_details.html">UI/UX Design</a></li>
                                        <li><a href="courses_details.html">Graphic Design</a></li>
                                    </ul>
                                </li>
                                <li class="mobile_dropdown">
                                    <a href="#">
                                        <span>
                                            <img src="{{ asset('user-assets') }}/images/menu_category_icon_2.png" alt="Category" class="img-fluid">
                                        </span>
                                        Business
                                    </a>
                                    <ul class="inner_menu">
                                        <li><a href="courses_details.html">Web Design</a></li>
                                        <li><a href="courses_details.html">Web Development</a></li>
                                        <li><a href="courses_details.html">UI/UX Design</a></li>
                                        <li><a href="courses_details.html">Graphic Design</a></li>
                                    </ul>
                                </li>
                                <li class="mobile_dropdown">
                                    <a href="#">
                                        <span>
                                            <img src="{{ asset('user-assets') }}/images/menu_category_icon_3.png" alt="Category" class="img-fluid">
                                        </span>
                                        Marketing
                                    </a>
                                    <ul class="inner_menu">
                                        <li><a href="courses_details.html">Web Design</a></li>
                                        <li><a href="courses_details.html">Web Development</a></li>
                                        <li><a href="courses_details.html">UI/UX Design</a></li>
                                        <li><a href="courses_details.html">Graphic Design</a></li>
                                    </ul>
                                </li>
                                <li class="mobile_dropdown">
                                    <a href="#">
                                        <span>
                                            <img src="{{ asset('user-assets') }}/images/menu_category_icon_4.png" alt="Category" class="img-fluid">
                                        </span>
                                        Lifestyle
                                    </a>
                                    <ul class="inner_menu">
                                        <li><a href="courses_details.html">Web Design</a></li>
                                        <li><a href="courses_details.html">Web Development</a></li>
                                        <li><a href="courses_details.html">UI/UX Design</a></li>
                                        <li><a href="courses_details.html">Graphic Design</a></li>
                                    </ul>
                                </li>
                                <li class="mobile_dropdown">
                                    <a href="#">
                                        <span>
                                            <img src="{{ asset('user-assets') }}/images/menu_category_icon_5.png" alt="Category" class="img-fluid">
                                        </span>
                                        Health & Fitness
                                    </a>
                                    <ul class="inner_menu">
                                        <li><a href="courses_details.html">Web Design</a></li>
                                        <li><a href="courses_details.html">Web Development</a></li>
                                        <li><a href="courses_details.html">UI/UX Design</a></li>
                                        <li><a href="courses_details.html">Graphic Design</a></li>
                                    </ul>
                                </li>
                                <li class="mobile_dropdown">
                                    <a href="#">
                                        <span>
                                            <img src="{{ asset('user-assets') }}/images/menu_category_icon_6.png" alt="Category" class="img-fluid">
                                        </span>
                                        Design
                                    </a>
                                    <ul class="inner_menu">
                                        <li><a href="courses_details.html">Web Design</a></li>
                                        <li><a href="courses_details.html">Web Development</a></li>
                                        <li><a href="courses_details.html">UI/UX Design</a></li>
                                        <li><a href="courses_details.html">Graphic Design</a></li>
                                    </ul>
                                </li>
                                <li class="mobile_dropdown">
                                    <a href="#">
                                        <span>
                                            <img src="{{ asset('user-assets') }}/images/menu_category_icon_7.png" alt="Category" class="img-fluid">
                                        </span>
                                        Academics
                                    </a>
                                    <ul class="inner_menu">
                                        <li><a href="courses_details.html">Web Design</a></li>
                                        <li><a href="courses_details.html">Web Development</a></li>
                                        <li><a href="courses_details.html">UI/UX Design</a></li>
                                        <li><a href="courses_details.html">Graphic Design</a></li>
                                    </ul>
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--============================
        STICKY MENU END
    ==============================-->


    @yield('content')


    <!--===========================
        FOOTER 3 START
    ============================-->
    @include('front.layouts.footer')
    <!--===========================
        FOOTER 3 END
    ============================-->


    <!--================================
        SCROLL BUTTON START
    =================================-->

    @include('front.layouts.scroll')
    <!--================================
        SCROLL BUTTON END
    =================================-->

    @include('front.layouts.script')
    @stack('scripts')

</body>

</html>