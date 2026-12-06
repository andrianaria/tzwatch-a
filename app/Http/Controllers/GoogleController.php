<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GoogleAccessToken;
use Laravel\Socialite\Facades\Socialite;


class GoogleController extends Controller
{
    public function initiateOAuth()
    {
        // $parameters = ['access_type' => 'offline'];
        // return Socialite::with('google')->scopes([
        //     'https://www.googleapis.com/auth/business.manage', // Add other scopes if needed
        // ])->with($parameters)->redirect();

        $scopes = array(
            'https://www.googleapis.com/auth/plus.business.manage'
        );

        $parameters = ['access_type' => 'offline', "prompt" => "consent select_account"];

        return Socialite::driver('google')->scopes($scopes)->with($parameters)->redirect();

        // $scopes = [
        //     'https://www.googleapis.com/auth/business.manage', // Add other scopes if needed
        // ];

        // $query = http_build_query([
        //     'client_id' => config('services.google.client_id'),
        //     // 'client_secret' => config('services.google.client_secret'),
        //     'redirect_uri' => config('services.google.redirect'),
        //     'response_type' => 'code',
        //     'access_type' => 'offline', // Request offline access
        //     'scope' => implode(' ', $scopes),
        // ]);
        // // dd($query);

        // return redirect('https://accounts.google.com/o/oauth2/auth?' . $query);
    }

    public function handleOAuthCallback(Request $request)
    {
        // Retrieve the user's information and tokens from Google
        $user = Socialite::driver('google')->stateless()->user();
        $expiresIn = $user->expiresIn; // in minutes
        $expiresInTimestamp = strtotime("+$expiresIn minutes");
        $expirationDate = date("Y-m-d H:i:s", $expiresInTimestamp);

        // Check if the user's ID or email is already registered
        $existingToken = GoogleAccessToken::where('google_account_id', $user->id)
            ->orWhere('email', $user->email)
            ->first();

        if ($existingToken) {
            // Update the access token and expires_at
            $existingToken->update([
                'access_token' => $user->token,
                'refresh_token' => $user->refreshToken,
                'expires_at' => $expirationDate
            ]);

            // Redirect or display a message to the user
            return redirect()->route('connection')->with('message', 'Google account already connected.');
        } else {
            // Save the access token to the database
            $googleAccessToken = new GoogleAccessToken([
                'user_id' => auth()->user()->id,
                'access_token' => $user->token,
                'refresh_token' => $user->refreshToken,
                'expires_at' => $expirationDate,
                'google_account_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email
            ]);
            // dd($googleAccessToken);
            $googleAccountInfo = $googleAccessToken->save();
            return redirect()->route('connection');
        }
    }
}
