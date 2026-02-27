<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\WithdrawRequest;
use App\Models\Withdraw;
use Illuminate\Http\Request;

class WithdrawController extends Controller
{
    public function index()
    {
        return view('front.pages.instructor-dashboard.withdraw.index');
    }

    public function create()
    {
        $currentBallance = auth()->user()->wallet;
        $pendingBallance = Withdraw::where('status', 'pending')
            ->where('instructor_id', auth()->user()->id)->sum('amount');

        $totalPayout = Withdraw::where('status', 'approved')
            ->where('instructor_id', auth()->user()->id)->sum('amount');
        return view('front.pages.instructor-dashboard.withdraw.create', get_defined_vars());
    }

    public function store(WithdrawRequest $request)
    {

        $request->validated();

        if(auth()->user()->wallet < $request->amount) {
            return back()->with('error', 'Insufficient wallet balance');
        }

        if(Withdraw::where('status', 'pending')->where('instructor_id', auth()->user()->id)->exists()) {
            return back()->with('warning', 'You have a pending withdraw request');
        }

        Withdraw::create([
            'instructor_id' => auth()->user()->id,
            'amount' => $request->amount
        ]);

        return back()->with('success', 'Withdraw request sent successfully');
    }
}
