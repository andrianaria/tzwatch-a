<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ConnectionController extends Controller
{
    public function index()
    {
        // Your logic to fetch and display reviews goes here
        // For example, you can get the reviews from the database and pass them to the view
        $connections = []; // \App\Models\Review::all();
        $activeTab = 'Instagram';

        return view('connection.index', compact('connections', 'activeTab'));
    }
}
