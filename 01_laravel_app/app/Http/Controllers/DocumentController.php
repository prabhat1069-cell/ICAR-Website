<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OfficialDocument;

class DocumentController extends Controller
{
    /**
     * Display a listing of official documents and circulars.
     */
    public function index(Request $request)
    {
        $query = OfficialDocument::where('is_archived', false);

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        $documents = $query->orderBy('publication_date', 'desc')->get();
        $categories = OfficialDocument::distinct()->pluck('category');

        return view('documents.index', compact('documents', 'categories'));
    }
}

