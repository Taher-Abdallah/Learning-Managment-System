<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InstructorRequestController extends Controller
{
    public function index()
    {
        $instructors=User::where('approve_status','pending')->get();
        return view('admin.pages.instructor-request.index',compact('instructors'));
    }

    public function update(Request $request,$id)
    {
        $instructor=User::find($id);
        $request->validate([
            'approve_status'=>'required'
        ]);  
        $instructor->update([
            'approve_status'=>$request->approve_status,
            'role'=>$request->approve_status == 'Approved' ? 'instructor' : 'user',
        ]);
        return back();
    }

    public function download($id)
    {
        $instructor=User::find($id);
        return response()->download(public_path($instructor->document));
    }
}
