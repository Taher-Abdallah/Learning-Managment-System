<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\InstructorRequestApprovedMail;
use App\Mail\InstructorRequestRejectedMail;
use App\Notifications\InstructorRequestNotification;
use Illuminate\Support\Facades\Mail;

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

        $mailClass = $request->approve_status == 'Approved'
            ? new InstructorRequestApprovedMail($instructor)
            : new InstructorRequestRejectedMail($instructor);

        // إرسال الإيميل (الـ Mailer في لارافيل ذكي كفاية ليتعامل مع الـ Queue تلقائياً لو ضبطته)
        $mail = Mail::to($instructor->email);
        config('mail_queue.queue') == 'true' ? $mail->queue($mailClass) : $mail->send($mailClass);
        return back();
    }

    public function download($id)
    {
        $instructor=User::find($id);
        return response()->download(public_path($instructor->document));
    }
}
