<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display the mission vision, governance, and institutional framework.
     */
    public function index()
    {
        return view('about');
    }
}

