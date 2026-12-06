<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InstagramCommentsController extends Controller
{
    public function index($businessId, $locationId, $postId)
    {
        // Your logic to fetch and display comments goes here
        // You have both $businessId and $postId available for use

        $comments = [];

        return view('instagram-comments.index', compact('businessId', 'locationId', 'postId', 'comments'));
    }

    // Add more actions as needed, e.g., create, store, edit, update, delete, etc.
}
