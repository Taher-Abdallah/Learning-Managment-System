<?php

namespace App\Http\Controllers\Front;

use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CourseController extends Controller
{
    
    public function index()
    {
        $query = Course::latest();

        if (auth()->check()) {
            $query->where('instructor_id', auth()->id());
        }

        if (auth('admin')->check()) {
            $query->orWhere('admin_id', auth('admin')->id());
        }

        $courses = $query->paginate(5);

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

        if ($course->enrollments()->exists()) {
            return redirect()->back()->with('error', 'Cannot delete course with enrollments');
        }
        
        $course->delete();

        return redirect()->back()->with('success','Course deleted successfully');
    }
}
