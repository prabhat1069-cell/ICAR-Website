<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SeedVariety;
use App\Models\OfficialDocument;

class SitemapController extends Controller
{
    /**
     * Display the hierarchical HTML sitemap.
     */
    public function index()
    {
        return view('sitemap');
    }

    /**
     * Generate standard XML sitemap for search engines.
     */
    public function xml()
    {
        $varieties = SeedVariety::where('workflow_status', 'PUBLISHED')->get();

        $routes = [
            route('home'),
            route('about'),
            route('varieties.index'),
            route('research'),
            route('documents.index'),
            route('dashboard'),
            route('grievance.index'),
            route('policies'),
            route('sitemap'),
        ];

        return response()->view('sitemap-xml', compact('routes', 'varieties'))
            ->header('Content-Type', 'text/xml');
    }
}

