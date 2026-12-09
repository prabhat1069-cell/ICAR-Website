<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SeedVariety;
use App\Models\CropCategory;

class VarietyController extends Controller
{
    /**
     * Display a listing of notified seed varieties.
     */
    public function index(Request $request)
    {
        $query = SeedVariety::where('workflow_status', 'PUBLISHED');

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('season') && $request->season !== 'all') {
            $query->where('growing_season', 'like', '%' . $request->season . '%');
        }

        if ($request->filled('biofortified') && $request->biofortified !== 'all') {
            $query->where('is_biofortified', (bool) $request->biofortified);
        }

        if ($request->filled('q')) {
            $term = '%' . trim($request->q) . '%';
            $query->where(function ($sub) use ($term) {
                $sub->where('variety_name', 'like', $term)
                    ->orWhere('code', 'like', $term)
                    ->orWhere('recommended_states', 'like', $term)
                    ->orWhere('special_traits', 'like', $term)
                    ->orWhere('breeder_institute', 'like', $term)
                    ->orWhere('agro_climatic_zone', 'like', $term);
            });
        }

        $varieties = $query->orderBy('maturity_days', 'asc')->get();
        $categories = CropCategory::all();

        return view('varieties.index', compact('varieties', 'categories'));
    }

    /**
     * Display the specified seed variety details.
     */
    public function show($id)
    {
        $variety = SeedVariety::findOrFail($id);
        return view('varieties.show', compact('variety'));
    }

    /**
     * JSON API for asynchronous variety search & filtering.
     */
    public function api(Request $request)
    {
        $query = SeedVariety::where('workflow_status', 'PUBLISHED');

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('q')) {
            $term = '%' . trim($request->q) . '%';
            $query->where(function ($sub) use ($term) {
                $sub->where('variety_name', 'like', $term)
                    ->orWhere('code', 'like', $term)
                    ->orWhere('recommended_states', 'like', $term)
                    ->orWhere('special_traits', 'like', $term);
            });
        }

        $results = $query->get()->map(function ($row) {
            return [
                'id' => $row->id,
                'code' => $row->code,
                'variety' => $row->variety_name,
                'category' => $row->category,
                'categoryHi' => $row->category_hi,
                'season' => $row->growing_season,
                'yieldPotential' => $row->yield_potential,
                'averageYield' => $row->average_yield,
                'maturityDays' => (string) $row->maturity_days,
                'maturityCategory' => $row->maturity_category,
                'recommendedStates' => array_map('trim', explode(',', $row->recommended_states)),
                'notificationNo' => $row->notification_number,
                'notificationDate' => $row->notification_date ? $row->notification_date->format('Y-m-d') : '',
                'breederInstitute' => $row->breeder_institute,
                'specialTraits' => $row->special_traits,
                'biofortified' => (bool) $row->is_biofortified,
                'proteinContent' => $row->protein_content,
            ];
        });

        return response()->json($results);
    }
}

