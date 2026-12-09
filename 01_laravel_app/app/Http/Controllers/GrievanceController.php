<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CitizenGrievance;
use App\Models\AuditTrailLog;

class GrievanceController extends Controller
{
    /**
     * Display the grievance redressal and tracking page.
     */
    public function index(Request $request)
    {
        $lookupResult = null;
        $lookupError = null;

        if ($request->filled('track_id')) {
            $trackId = trim($request->track_id);
            $lookupResult = CitizenGrievance::where('tracking_id', $trackId)->first();
            if (!$lookupResult) {
                $lookupError = "No registered grievance found with Tracking ID: " . e($trackId);
            }
        }

        return view('grievance.index', compact('lookupResult', 'lookupError'));
    }

    /**
     * Store a newly submitted citizen grievance.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'complainant_name' => 'required|string|max:255',
            'contact_info' => 'required|string|max:255',
            'state_region' => 'required|string|max:100',
            'category' => 'required|string|max:150',
            'subject' => 'required|string|max:255',
            'detailed_description' => 'required|string',
        ]);

        $trackingId = 'GRV-MAZ-' . date('Y') . '-' . mt_rand(10000, 99999);

        $isEmail = filter_var($validated['contact_info'], FILTER_VALIDATE_EMAIL);
        $phone = $isEmail ? null : $validated['contact_info'];
        $email = $isEmail ? $validated['contact_info'] : null;

        $grievance = CitizenGrievance::create([
            'tracking_id' => $trackingId,
            'complainant_name' => $validated['complainant_name'],
            'contact_phone' => $phone,
            'contact_email' => $email,
            'state_region' => $validated['state_region'],
            'category' => $validated['category'],
            'subject' => $validated['subject'],
            'detailed_description' => $validated['detailed_description'],
            'status' => 'REGISTERED',
        ]);

        // Audit Trail Log
        AuditTrailLog::create([
            'event_timestamp' => now()->toDateTimeString() . ' IST',
            'user_id' => 'citizen',
            'user_role' => 'PUBLIC_USER',
            'action_type' => 'GRIEVANCE_LODGED',
            'target_entity' => $trackingId,
            'ip_address' => $request->ip() ?? '127.0.0.1',
            'status' => 'SUCCESS',
            'details_json' => json_encode([
                'category' => $validated['category'],
                'state' => $validated['state_region']
            ]),
        ]);

        return redirect()->route('grievance.index', ['track_id' => $trackingId])
            ->with('success', "Your grievance has been successfully lodged! Your official Tracking ID is: {$trackingId}. Keep this ID safe for reference.");
    }
}

