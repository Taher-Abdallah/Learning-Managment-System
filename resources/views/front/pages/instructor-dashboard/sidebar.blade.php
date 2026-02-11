                <div class="col-xl-3 col-md-4 wow fadeInLeft">
                    <div class="wsus__dashboard_sidebar">
                        <div class="wsus__dashboard_sidebar_top">
                            <div class="dashboard_banner">
                                <img src="{{ asset('user-assets') }}/images/single_topic_sidebar_banner.jpg" alt="img"
                                    class="img-fluid">
                            </div>
                            <div class="img">
                                <img src="{{ asset(auth()->user()->image ?? 'user-assets/images/dashboard_profile_img.png') }}" alt="profile"
                                    class="img-fluid w-100">
                            </div>
                            <h4>{{ auth()->user()->name }}</h4>
                            <p>{{ auth()->user()->role }}</p>
                        </div>
                        <ul class="wsus__dashboard_sidebar_menu">
                            <li>
                                <a href="{{ route('instructor.dashboard') }}" @if (request()->routeIs('instructor.dashboard')) class="active" @endif>
                                    <div class="img">
                                        <img src="{{ asset('user-assets') }}/images/dash_icon_8.png" alt="icon"
                                            class="img-fluid w-100">
                                    </div>
                                    Dashboard
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('instructor.profile') }}" @if (request()->routeIs('instructor.profile')) class="active" @endif class="{{ request()->routeIs('student.profile') ? 'active' : '' }}">
                                    <div class="img">
                                        <img src="{{ asset('user-assets') }}/images/dash_icon_1.png" alt="icon"
                                            class="img-fluid w-100">
                                    </div>
                                    Profile
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('instructor.courses.index') }}" @if (request()->routeIs('instructor.courses.index')) class="active" @endif class="{{ request()->routeIs('instructor.courses.index') ? 'active' : '' }}">
                                    <div class="img">
                                        <img src="{{ asset('user-assets') }}/images/dash_icon_2.png" alt="icon"
                                            class="img-fluid w-100">
                                    </div>
                                    Courses
                                </a>
                            </li>
                            <li>
                                <a href="dashboard_review.html">
                                    <div class="img">
                                        <img src="{{ asset('user-assets') }}/images/dash_icon_4.png" alt="icon"
                                            class="img-fluid w-100">
                                    </div>
                                    Reviews
                                </a>
                            </li>
                            <li>
                                <a href="dashboard_order.html">
                                    <div class="img">
                                        <img src="{{ asset('user-assets') }}/images/dash_icon_5.png" alt="icon"
                                            class="img-fluid w-100">
                                    </div>
                                    Orders
                                </a>
                            </li>
                            <li>
                                <a href="dashboard_student.html">
                                    <div class="img">
                                        <img src="{{ asset('user-assets') }}/images/dash_icon_6.png" alt="icon"
                                            class="img-fluid w-100">
                                    </div>
                                    Students
                                </a>
                            </li>
                            <li>
                                <a href="dashboard_payout.html">
                                    <div class="img">
                                        <img src="{{ asset('user-assets') }}/images/dash_icon_7.png" alt="icon"
                                            class="img-fluid w-100">
                                    </div>
                                    Payouts
                                </a>
                            </li>



                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                                        <div class="img">
                                            <img src="{{ asset('user-assets') }}/images/dash_icon_16.png" alt="icon"
                                                class="img-fluid w-100">
                                        </div>
                                        Sign Out
                                    </a>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>