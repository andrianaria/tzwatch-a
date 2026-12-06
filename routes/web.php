<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ConnectionController;
use App\Http\Controllers\FacebookController;
use App\Http\Controllers\FacebookPageController;
use App\Http\Controllers\FacebookPostsController;
use App\Http\Controllers\FacebookCommentsController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\InstagramCommentsController;
use App\Http\Controllers\InstagramMediaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    } else {
        return redirect()->route('login');
    }
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/review', [ReviewController::class, 'index'])->name('review');
    Route::get('/facebook', [FacebookPageController::class, 'index'])->name('facebook');
    Route::get('/facebook/posts', [FacebookPostsController::class, 'index'])->name('facebook.posts');
    Route::get('/instagram', [InstagramMediaController::class, 'index'])->name('instagram');
    Route::get('/facebook-comments/{businessId}/{locationId}/{postId}', [FacebookCommentsController::class, 'index'])->name('facebook.comments');
    Route::get('/instagram-comments/{businessId}/{locationId}/{postId}', [InstagramCommentsController::class, 'index'])->name('instagram.comments');
    Route::get('/connection', [ConnectionController::class, 'index'])->name('connection');
    Route::get('/google/oauth', [GoogleController::class, 'initiateOAuth'])->name('google.oauth');
    Route::get('/oauth2callback', [GoogleController::class, 'handleOAuthCallback']);
    Route::get('/facebook/auth', [FacebookController::class, 'initiateOAuth'])->name('facebook.oauth');
    Route::get('/login/facebook/callback', [FacebookController::class, 'handleOAuthCallback']);
});
Route::view('/privacy', 'privacy');
Route::view('/terms', 'terms');
