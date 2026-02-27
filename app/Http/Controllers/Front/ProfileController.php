<?php

namespace App\Http\Controllers\Front;

use App\Traits\FileUpload;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\ProfileUpdateSocialRequest;
use App\Models\InstructorPayoutInformation;
use App\Models\PayoutGateway;
use Stripe\Payout;

class ProfileController extends Controller
{
    use FileUpload;
    public function index()
    {
        return view('front.pages.student-dashboard.student-profile.index');
    }

    public function instructorProfile()
    {
        $gateways=PayoutGateway::where('status',1)->get();
        return view('front.pages.instructor-dashboard.instructor-profile.index',compact('gateways'));
    }

    public function update(ProfileUpdateRequest $request)
    {
        $user = auth()->user();

        $data = $request->validated(); // أنضف من all()

        if ($request->hasFile('image') && $request->file('image')->isValid()) {

            // امسح الصورة القديمة
            $this->deleteFile($user->image);

            // ارفع الجديدة وخد المسار
            $data['image'] = $this->uploadFile(
                $request->file('image'),
                'Uploads/Student-Profile-Image'
            );
        }
        $user->update($data);
        return back()->with('success', 'Profile Updated Successfully');


    }

    public function updatePayout(Request $request){
        InstructorPayoutInformation::updateOrCreate(
            ['instructor_id' => auth()->id()],
            [
                'gateway'     => $request->gateway,
                'information' => $request->information,
            ]
        );
        return back()->with('success', 'Payout Updated Successfully');
    }
    
    public function updatePassword(Request $request)
    {
       $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $user = auth()->user();

            $user->update([
                'password' => Hash::make($request->password),
            ]);

        return back()->with('success', 'password-updated Successfully');
    }

    public function updateSocial(ProfileUpdateSocialRequest $request)
    {
        $data= $request->validated();
        dd($data);
        $user = auth()->user();
        $user->update($data);
        return back()->with('success', 'Social Media Updated Successfully');
    }
}
