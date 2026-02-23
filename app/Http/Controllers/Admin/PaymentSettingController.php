<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentSettingRequest;
use App\Http\Requests\StripeSettingRequest;
use App\Models\PaymentSetting;
use Faker\Provider\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Pest\Support\Str;

class PaymentSettingController extends Controller
{
    public function index(){
        return view('admin.pages.payment-setting.index');
    }

    public function update(PaymentSettingRequest $request){
        $data = $request->validated();
        foreach ($data as $key => $value) {
            PaymentSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        Cache::forget('gatwaySetting');
        return redirect()->back()->with('success', 'Payment settings updated successfully.');
    }

    public function updateStripe(StripeSettingRequest $request){
        $data = $request->validated();
        foreach ($data as $key => $value) {
            PaymentSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        Cache::forget('gatwaySetting');
        return redirect()->back()->with('success', 'Payment settings updated successfully.');
    }
}
