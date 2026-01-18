<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Pest\Support\Str;
use Illuminate\Http\Request;
use Laravel\Socialite\Socialite;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class SocialiteAuthController extends Controller
{
    public function redirect($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function callback($provider)
    {
        $SocialiteUser = Socialite::driver($provider)
            ->user();
            

        $user= User::updateOrCreate([
            'email' => $SocialiteUser->getEmail(),
        ],[
            'name' => $SocialiteUser->getName(),
            'password' => encrypt(Str::random(40)),
            'email_verified_at' => now(),
            'provider' => $provider,
            'provider_id' => $SocialiteUser->getId(),


        ]);

        Auth::login($user,true);

        if (Auth::user()->role == 'instructor') {
            return redirect()->intended(route('instructor.dashboard'));
        }
        return redirect()->intended(route('user.dashboard'));
        

    }
}
