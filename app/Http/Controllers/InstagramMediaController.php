<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InstagramMediaController extends Controller
{
    public function index()
    {
        // Your logic to fetch and display reviews goes here
        // For example, you can get the reviews from the database and pass them to the view
        $posts = []; // \App\Models\Review::all();

        return view('instagram.index', compact('posts'));
    }

    // Add more actions as needed, e.g., create, store, edit, update, delete, etc.
}
