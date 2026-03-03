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
<script src="{{ asset('user-assets') }}/js/videojs-vimeo.umd.js"></script>

<script> 
$(function () {
    let lessons= $('.lesson');

    $.each(lessons, function (index, value) {
        let chapterId = $(value).data('chapter-id');
        let courseId = $(value).data('course-id');
        let lessonId = $(value).data('lesson-id');

        if(
        chapterId == {{ $watchHistory->chapter_id }} && 
        courseId == {{ $watchHistory->course_id }} &&
         lessonId == {{ $watchHistory->lesson_id }}){
             $(value).click();
             $(value).addClass('active');
             $(value).closest('.accordion-collapse').addClass('show');
        }
    })
})
</script>
