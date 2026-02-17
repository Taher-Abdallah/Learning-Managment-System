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
                            <h5>Courses</h5>
                            <p>Manage your courses and its update like live, draft and insight.</p>
                            <a class="common_btn" href="{{ route('instructor.courses.create') }}">+ add course</a>
                        </div>
                    </div>

                    <form action="#" class="wsus__dash_course_searchbox">
                        <div class="input">
                            <input type="text" placeholder="Search our Courses">
                            <button><i class="far fa-search"></i></button>
                        </div>
                        <div class="selector">
                            <select class="select_js">
                                <option value="">Choose</option>
                                <option value="">Choose 1</option>
                                <option value="">Choose 2</option>
                            </select>
                        </div>
                    </form>

                    <div class="wsus__dash_course_table">
                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table class="table">
                                        <tbody>
                                            <tr>
                                                <th class="image">
                                                    COURSES
                                                </th>
                                                <th class="details">

                                                </th>
                                                <th class="sale">
                                                    STUDENT
                                                </th>
                                                <th class="status">
                                                    STATUS
                                                </th>
                                                <th class="action">
                                                    ACTION
                                                </th>
                                            </tr>



                                            @forelse ( $courses as $course )
                                            <tr>
                                                <td class="image">
                                                    <div class="image_category">
                                                        <img src="{{ asset($course->thumbnail ?? 'user-assets/images/courses_3_img_1.jpg') }}"
                                                            alt="img" class="img-fluid w-100">
                                                    </div>
                                                </td>
                                                <td class="details">
                                                    <p class="rating">
                                                        <i class="fas fa-star" aria-hidden="true"></i>
                                                        <i class="fas fa-star" aria-hidden="true"></i>
                                                        <i class="fas fa-star" aria-hidden="true"></i>
                                                        <i class="fas fa-star-half-alt" aria-hidden="true"></i>
                                                        <i class="far fa-star" aria-hidden="true"></i>
                                                        <span>(5.0)</span>
                                                    </p>
                                                    <a class="title" href="#">{{ $course->title }}</a>

                                                </td>
                                                <td class="sale">
                                                    <p>3400</p>
                                                </td>
                                                <td class="align-middle">
                                                    @if ($course->status == 'active')
                                                    <span
                                                        class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-2"
                                                        style="background-color: green">
                                                        <i class="fas fa-check-circle me-1"></i> Active
                                                    </span>
                                                    @elseif ($course->status == 'inactive')
                                                    <span
                                                        class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3 py-2">
                                                        <i class="fas fa-times-circle me-1"></i> Inactive
                                                    </span>
                                                    @else
                                                    <span
                                                        class="badge rounded-pill bg-warning bg-opacity-10 text-warning px-3 py-2">
                                                        <i class="fas fa-clock me-1"></i> Pending
                                                    </span>
                                                    @endif
                                                </td>

                                                <td class="action">
                                                    <div style="display:flex; gap:10px; align-items:center;">

                                                        <a class="edit"
                                                            href="{{ route('instructor.courses.edit', $course->id) }}">
                                                            <i class="far fa-edit"></i>
                                                        </a>

                                                        <form
                                                            action="{{ route('instructor.courses.destroy', $course->id) }}"
                                                            method="POST" style="margin:0;">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit" class="del"
                                                                onclick="return confirm('Are you sure?')">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        </form>

                                                    </div>
                                                </td>
                                            </tr>
                                            @empty

                                            @endforelse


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

<script>
    document.getElementById('profile_photo').addEventListener('change', function(e) {
            const file = e.target.files[0];

            if (file) {
                const reader = new FileReader();

                reader.onload = function(event) {
                    document.getElementById('profilePreview').src = event.target.result;
                }

                reader.readAsDataURL(file);
            }
        });
</script>
@endsection