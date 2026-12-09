<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SeedVariety;
use App\Models\CropCategory;
use App\Models\IcarCentre;

class DashboardController extends Controller
{
    /**
     * Display the mission statistics and performance dashboard.
     */
    public function index()
    {
        $totalVarieties = SeedVariety::where('workflow_status', 'PUBLISHED')->count();
        $biofortifiedCount = SeedVariety::where('is_biofortified', true)->count();
        $qpmCount = SeedVariety::where('category', 'qpm')->count();
        $grainCount = SeedVariety::where('category', 'grain_hybrids')->count();
        $sweetCount = SeedVariety::where('category', 'specialty_sweet')->count();
        $babyCount = SeedVariety::where('category', 'specialty_baby')->count();
        $popCount = SeedVariety::where('category', 'specialty_pop')->count();
        $centresCount = IcarCentre::count();

        $varieties = SeedVariety::where('workflow_status', 'PUBLISHED')->get();

        return view('dashboard', compact(
            'totalVarieties',
            'biofortifiedCount',
            'qpmCount',
            'grainCount',
            'sweetCount',
            'babyCount',
            'popCount',
            'centresCount',
            'varieties'
        ));
    }
}

