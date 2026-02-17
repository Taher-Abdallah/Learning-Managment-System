<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CoursePageController extends Controller
{
    public function index(){
        $courses=Course::where('is_approved','approved')->paginate(12);
        return view('front.pages.course-page.index',compact('courses'));
    }

    public function show($slug){
         $course=Course::where('slug',$slug)->firstOrFail();
        return view('front.pages.course-page.show',compact('course'));
    }
}
