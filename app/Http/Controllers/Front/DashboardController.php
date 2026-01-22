<?php

namespace App\Http\Controllers\Front;

use App\Models\User;
use App\Traits\FileUpload;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    use FileUpload;

    public function userDashboard()
    {
        return view('front.pages.student-dashboard.index');
    }

    public function instructorDashboard()
    {
        return view('front.pages.instructor-dashboard.index');
    }

    public function becomeInstructor()
    {
        if(auth()->user()->role == 'instructor') abort(403);
        return view('front.pages.student-dashboard.become-instructor.index');
    }

    public function updateInstructor(Request $request, $id)
    {
        $user=User::find($id);
        $request->validate([
            'document' => 'required|mimes:pdf,jpg,jpeg,png'
        ]);

        if ($request->hasFile('document')) {
            $filePath = $this->uploadFile($request->file('document'), 'Instructor-Documents');
        }

        $user->update([
            'document' => $filePath ?? null,
            'approve_status' => 'pending'
        ]);

        return back()->with('success','Document uploaded successfully');


    }
}
