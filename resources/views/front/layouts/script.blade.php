
    <!--jquery library js-->
    <script src="{{ asset('user-assets') }}/js/jquery-3.7.1.min.js"></script>
    <!--bootstrap js-->
    <script src="{{ asset('user-assets') }}/js/bootstrap.bundle.min.js"></script>
    <!--font-awesome js-->
    <script src="{{ asset('user-assets') }}/js/Font-Awesome.js"></script>
    <!--marquee js-->
    <script src="{{ asset('user-assets') }}/js/jquery.marquee.min.js"></script>
    <!--slick js-->
    <script src="{{ asset('user-assets') }}/js/slick.min.js"></script>
    <!--countup js-->
    <script src="{{ asset('user-assets') }}/js/jquery.waypoints.min.js"></script>
    <script src="{{ asset('user-assets') }}/js/jquery.countup.min.js"></script>
    <!--venobox js-->
    <script src="{{ asset('user-assets') }}/js/venobox.min.js"></script>
    <!--nice-select js-->
    <script src="{{ asset('user-assets') }}/js/jquery.nice-select.min.js"></script>
    <!--Scroll Button js-->
    <script src="{{ asset('user-assets') }}/js/scroll_button.js"></script>
    <!--pointer js-->
    <script src="{{ asset('user-assets') }}/js/pointer.js"></script>
    <!--range slider js-->
    <script src="{{ asset('user-assets') }}/js/range_slider.js"></script>
    <!--barfiller js-->
    <script src="{{ asset('user-assets') }}/js/animated_barfiller.js"></script>
    <!--calendar js-->
    <script src="{{ asset('user-assets') }}/js/jquery.calendar.js"></script>
    <!--starRating js-->
    <script src="{{ asset('user-assets') }}/js/starRating.js"></script>
    <!--Bar Graph js-->
    <script src="{{ asset('user-assets') }}/js/jquery.simple-bar-graph.min.js"></script>
    <!--select2 js-->
    <script src="{{ asset('user-assets') }}/js/select2.min.js"></script>
    <!--Video player js-->
    <script src="{{ asset('user-assets') }}/js/video_player.min.js"></script>
    <script src="{{ asset('user-assets') }}/js/video_player_youtube.js"></script>
    <!--wow js-->
    <script src="{{ asset('user-assets') }}/js/wow.min.js"></script>

    <!--main/custom js-->
    <script src="{{ asset('user-assets') }}/js/main.js"></script>
    <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
    <script src="{{ asset('vendor/laravel-filemanager/js/filemanager.js') }}"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.addEventListener('showSweetAlert', event => {
                // لاحظ استخدام event.detail[0] أو التأكد من المسار
                const data = event.detail[0] ? event.detail[0] : event.detail;
    
                Swal.fire({
                    title: data.title,
                    text: data.text,
                    icon: data.icon,
                    toast: true,
                    position: 'top-right',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
            });
    </script>
    @livewireScripts

    {{-- <script src="https://cdn.jsdelivr.net/gh/livewire/sortable@v1.x.x/dist/livewire-sortable.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script> --}}