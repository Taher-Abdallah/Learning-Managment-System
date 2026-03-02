<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseChapterLesson;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrolledCourseController extends Controller
{
    public function index()
    {
        $courseEnrolls = Enrollment::where('user_id',auth()->user()->id)->paginate(5);
        return view('front.pages.student-dashboard.course-enroll.index',compact('courseEnrolls'));
    }

    public function show( $slug ){
        $courses=Course::where('slug',$slug)->firstOrFail();
        if(!Enrollment::where('user_id',auth()->user()->id)->where('have_access',1)->where('course_id',$courses->id)->exists()) return abort(404);
        return view('front.pages.student-dashboard.course-enroll.course-player',get_defined_vars());
    }

    public function getLessonContent(Request $request){
        $lesson=CourseChapterLesson::where(['id'=>$request->lesson_id,
            'course_id'=>$request->course_id,
            'chapter_id'=>$request->chapter_id])->firstOrFail();

        return response()->json($lesson);
    }
}
