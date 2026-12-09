<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\SeedVariety;
use App\Models\CropCategory;
use App\Models\IcarCentre;

class HomeController extends Controller
{
    /**
     * Display the portal home page.
     */
    public function index()
    {
        $announcements = Announcement::where('status', 'ACTIVE')
            ->orderBy('created_date', 'desc')
            ->get();

        $featuredVarieties = SeedVariety::where('workflow_status', 'PUBLISHED')
            ->where(function ($query) {
                $query->where('is_biofortified', true)
                      ->orWhere('category', 'qpm');
            })
            ->take(6)
            ->get();

        $totalVarieties = SeedVariety::where('workflow_status', 'PUBLISHED')->count();
        $totalCategories = CropCategory::count();

        // Format ICAR centres for the GIS India vector map
        $centres = IcarCentre::all();
        $sitesData = $centres->map(function ($centre) {
            return [
                'state' => $centre->state,
                'label' => $centre->city,
                'x' => (float) $centre->pin_x,
                'y' => (float) $centre->pin_y,
                'centres' => [
                    [
                        'name' => $centre->centre_name,
                        'url' => $centre->url,
                        'pis' => $centre->pis_data,
                    ]
                ],
                'hasLead' => (bool) $centre->has_lead,
            ];
        });

        return view('home', compact(
            'announcements',
            'featuredVarieties',
            'totalVarieties',
            'totalCategories',
            'sitesData'
        ));
    }
}

