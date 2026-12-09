<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PolicyController extends Controller
{
    /**
     * Display mandatory GIGW 3.0 legal and governance policies.
     */
    public function index()
    {
        return view('policies');
    }
}

