const csrf_token = $('meta[name="csrf-token"]').attr('content');
const base_url = $('meta[name="url"]').attr('content');
const lessonUrl = $('meta[name="lesson-content-url"]').attr('content');
const UpdateWatchHistory = $('meta[name="update-watch-url"]').attr('content');



var youtubeHtml=`<video id="vid1" class="video-js vjs-default-skin" controls autoplay width="640" height="264"
                data-setup='{ "techOrder": ["youtube"], "sources": [{ "type": "video/youtube", "src": "https://youtu.be/fsSN6jDtJdY?si=E5_FJf6kT2d679GO"}] }'>
            </video>`;


function playerHtml(source_type, source) {
                if (source_type == 'youtube') {
                    let player = `<video id="vid1" class="video-js vjs-default-skin" controls autoplay width="640" height="264"
                data-setup='{ "techOrder": ["youtube"], "sources": [{ "type": "video/youtube", "src": "${source}"}] }'>
            </video>`;
                    
                    return player;
                }else if (source_type == 'vimeo') {
                    let player = `<video id="vid1" class="video-js" width="640" height="264"
                    data-setup='{ "techOrder": ["vimeo"], "sources": [{ "type": "video/vimeo", "src": "${source}"}], "vimeo": { "color": "#fbc51b"} }'>
                </video>`;
                    return player;
                }

}
            

function updatePostHistory(ChapterId,LessonId,CourseId) {
    $.ajax({
        method:'POST',
        url: UpdateWatchHistory,
        data: {
            '_token': csrf_token,
            'chapter_id': ChapterId,
            'lesson_id': LessonId,
            'course_id': CourseId
        }
    })
}

$('.lesson').on('click', function () {

    $('.lesson').removeClass('active');
    $(this).addClass('active');
    let ChapterId = $(this).data('chapter-id');
    let LessonId = $(this).data('lesson-id');
    let CourseId = $(this).data('course-id');



    $.ajax({
        method:'GET',
        url: lessonUrl,
        data: {
            'chapter_id': ChapterId,
            'lesson_id': LessonId,
            'course_id': CourseId
        },
        success: function (response) {
            $('.video_holder').html(playerHtml(response.storage, response.file_path));

            //desc
            $('.about_description').html(response.description);

            if(videojs.getPlayers()['vid1']) {
                videojs.getPlayers()['vid1'].dispose();
            }

            if($('#vid1').length > 0) {
                videojs("vid1").ready(function () {
                    this.play();
                })
            }

            updatePostHistory(ChapterId,LessonId,CourseId);
        }




    })

});

$('.completed').on('click', function () {

    let ChapterId = $(this).data('chapter-id');
    let LessonId = $(this).data('lesson-id');
    let CourseId = $(this).data('course-id');



    $.ajax({
        method:'POST',
        url: `${base_url}/update-complete-lesson`,
        data: {
            '_token': csrf_token,
            'chapter_id': ChapterId,
            'lesson_id': LessonId,
            'course_id': CourseId
        },
    })

});