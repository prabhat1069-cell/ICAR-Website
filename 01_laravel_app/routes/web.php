<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VarietyController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\GrievanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ResearchController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\SitemapController;
use App\Models\SeedVariety;
use App\Models\IcarCentre;
use App\Models\Announcement;

/*
|--------------------------------------------------------------------------
| Web Routes - ICAR National Mission on High Yielding Seeds
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/varieties', [VarietyController::class, 'index'])->name('varieties.index');
Route::get('/varieties/{id}', [VarietyController::class, 'show'])->name('varieties.show');
Route::get('/research', [ResearchController::class, 'index'])->name('research');
Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/grievance', [GrievanceController::class, 'index'])->name('grievance.index');
Route::post('/grievance', [GrievanceController::class, 'store'])->name('grievance.store');
Route::get('/policies', [PolicyController::class, 'index'])->name('policies');
Route::get('/sitemap', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/sitemap.xml', [SitemapController::class, 'xml'])->name('sitemap.xml');

// API Endpoints
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/varieties', [VarietyController::class, 'api'])->name('varieties');
    Route::get('/centres', function () {
        return response()->json(IcarCentre::all());
    })->name('centres');
    Route::get('/notices', function () {
        return response()->json(Announcement::where('status', 'ACTIVE')->get());
    })->name('notices');
    Route::get('/stats', function () {
        return response()->json([
            'totalVarieties' => SeedVariety::where('workflow_status', 'PUBLISHED')->count(),
            'biofortified' => SeedVariety::where('is_biofortified', true)->count(),
            'participatingInstitutes' => IcarCentre::count(),
            'kvkCentres' => 731,
            'certifiedSeedTargetLakhQuintals' => 24.8,
            'statesCovered' => 26,
            'farmersReachedLakh' => 42.5,
        ]);
    })->name('stats');
});
