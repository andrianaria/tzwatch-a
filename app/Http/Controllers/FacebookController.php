<?php

namespace App\Http\Controllers;

use App\Models\FacebookConnection;
use Laravel\Socialite\Facades\Socialite;

use Illuminate\Http\Request;

class FacebookController extends Controller
{

    public function initiateOAuth()
    {

        return Socialite::driver('facebook')->redirect();
    }

    public function handleOAuthCallback(Request $request)
    {
        $user = Socialite::driver('facebook')->user();
        $expiresIn = $user->expiresIn; // in minutes
        $expiresInTimestamp = strtotime("+$expiresIn minutes");
        $expirationDate = date("Y-m-d H:i:s", $expiresInTimestamp);

        // Check if the user's ID or email is already registered
        $existingToken = FacebookConnection::where('facebook_account_id', $user->id)
            ->orWhere('email', $user->email)
            ->first();

        if ($existingToken) {
            // Update the access token and expires_at
            $existingToken->update([
                'token' => $user->token,
                'refresh_token' => $user->refreshToken,
                'expires_in' => $expirationDate
            ]);

            // Redirect or display a message to the user
            return redirect()->route('connection')->with('message', 'Facebook account already connected.');
        } else {
            // Handle user registration or login here
            // Save the Facebook connection data to the database
            FacebookConnection::create([
                'facebook_account_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar_url' => $user->avatar,
                'token' => $user->token,
                // If you have a refresh token and expires in, save them here
                'refresh_token' => $user->refreshToken,
                'expires_in' => $user->expiresIn,
            ]);
            // dd($user);

            return redirect()->route('connection');
        }
    }
}
