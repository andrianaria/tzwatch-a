<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\Request;
use App\Models\ConnectedInstagramAccount;

class InstagramController extends Controller
{
    public function initiateOAuth()
    {
        return Socialite::with('instagram')->redirect();
    }

    public function handleOAuthCallback(Request $request)
    {
        $user = Socialite::driver('instagram')->stateless()->user();
        // dd($user);
    }
}
