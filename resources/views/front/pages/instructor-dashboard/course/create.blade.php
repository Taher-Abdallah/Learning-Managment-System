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
                            <h5>Add Courses</h5>
                            <p>
                                Manage your courses and its update like live, draft and
                                insight.
                            </p>
                        </div>
                    </div>

                    <div class="wsus__dashboard_tab">
                    @livewire('course.add-course',['course' => $course ?? null])
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<!--===========================
                                                DASHBOARD OVERVIEW END
                                            ============================-->
@endsection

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

{{-- <script>
    document.addEventListener('livewire:init', () => {
        
        // 1. دي بتسمع للـ Next والـ Back من الـ PHP
        Livewire.on('sync-tabs', (event) => {
            let tabId = 'step-' + event.step + '-tab';
            let tabEl = document.getElementById(tabId);
            if (tabEl) {
                let bsTab = new bootstrap.Tab(tabEl);
                bsTab.show(); // دي بتنقل الـ Active وتفتح المحتوى
            }
        });

        // 2. دي عشان لما تضغط يدوي على التاب فوق
        // (بوستراب بيهندلها أوتوماتيك، بس إحنا ضيفنا wire:click فوق عشان نحدث الـ step جوه لايف واير)
    });
</script> --}}


