<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PayoutGatewayRequest;
use App\Models\PayoutGateway;
use Illuminate\Http\Request;

class PayoutGatewayController extends Controller
{

    public function index()
    {
        $payouts=PayoutGateway::all();
        return view('admin.pages.payout-gateway.index',compact('payouts'));
    }


    public function store(PayoutGatewayRequest $request)
    {
        $data= $request->validated();
        PayoutGateway::create($data);
        return redirect()->back()->with('success','Payout Gateway added successfully');
    }




    public function update(PayoutGatewayRequest $request, string $id)
    {
        $data= $request->validated();
        $payout=PayoutGateway::findOrFail($id);
        $payout->update($data);
        return redirect()->back()->with('success','Payout Gateway updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $payout=PayoutGateway::findOrFail($id);
        $payout->delete();
        return redirect()->back()->with('success','Payout Gateway deleted successfully');
    }
}
