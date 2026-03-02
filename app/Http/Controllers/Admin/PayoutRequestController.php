<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdraw;
use Illuminate\Http\Request;

class PayoutRequestController extends Controller
{
    public function index()
    {
        $payouts = Withdraw::with('user')->paginate(25);
        return view('admin.pages.payout-request.index', compact('payouts'));
    }

    public function show(Withdraw $withdraw)
    {
        return view('admin.pages.payout-request.show', compact('withdraw'));
    }

    public function update(Request $request, Withdraw $withdraw)
    {
        $data = $request->validate([
            'status' => 'required |in:pending,approved,rejected'
        ]);

        
        if($request->status == 'approved' && $withdraw->user->wallet >= $withdraw->amount) {
            $withdraw->user->decrement('wallet', $withdraw->amount);

        }
        $withdraw->update($data);
        return redirect()->route('admin.payout-request.index')->with('success', 'Withdraw request updated successfully');
    }
}
