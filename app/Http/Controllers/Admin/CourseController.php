<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(){
        $courses=Course::with('instructor')->paginate(10);
        return view('admin.pages.course-module.index',compact('courses'));
    }

    public function update(Request $request,$id){
        $course=Course::find($id);
        $course->update([
            'is_approved'=>$request->is_approved,
        ]);
        return back()->with('success','Course '.$request->is_approved.' successfully');
    }

    public function create(){
        return view('front.pages.instructor-dashboard.course.create');
    }
}
