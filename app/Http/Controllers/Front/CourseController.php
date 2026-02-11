<?php

namespace App\Http\Controllers\Front;

use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CourseController extends Controller
{
    
    public function index()
    {
        $courses=Course::latest()->paginate(5);
        return view('front.pages.instructor-dashboard.course.index',compact('courses'));
    }

    public function create()
    {
        return view('front.pages.instructor-dashboard.course.create');
    }

    public function edit (Course $course)
    {
        return view('front.pages.instructor-dashboard.course.create',compact('course'));
    }

    public function destroy (Course $course)
    {
        if($course->thumbnail && file_exists(public_path($course->thumbnail))){
            unlink(public_path($course->thumbnail));
        }
        $course->delete();

        return redirect()->back()->with('success','Course deleted successfully');
    }
}
