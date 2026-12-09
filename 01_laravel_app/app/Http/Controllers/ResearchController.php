<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ResearchController extends Controller
{
    /**
     * Display seed research mandates and technology innovations.
     */
    public function index()
    {
        return view('research');
    }
}

