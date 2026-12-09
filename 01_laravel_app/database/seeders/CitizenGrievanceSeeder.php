<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CitizenGrievance;

class CitizenGrievanceSeeder extends Seeder
{
    public function run(): void
    {
        $grievances = [
            [
                'tracking_id' => 'GRV-MAZ-2026-40196',
                'complainant_name' => 'Ramesh Kumar',
                'contact_phone' => '9876543210',
                'contact_email' => 'ramesh.farmer@gmail.com',
                'state_region' => 'Punjab',
                'category' => 'Seed Quality / Germination Failure',
                'subject' => 'Germination rate query for Pusa Vivek QPM 9 Kharif batch',
                'detailed_description' => 'Purchased certified seed batch PB-26-441. Field germination recorded at 62% against minimum certified standard of 85%. Requesting technical investigation.',
                'assigned_nodal_officer' => 'ICAR-IIMR Ludhiana Seed Testing Lab',
                'status' => 'UNDER_INVESTIGATION',
                'resolution_notes' => 'Assigned to ICAR-IIMR Ludhiana Seed Testing Lab for seed lot testing.',
                'created_at' => '2026-09-17 10:15:00',
            ],
            [
                'tracking_id' => 'GRV-MAZ-2026-38104',
                'complainant_name' => 'Sukhwinder Singh',
                'contact_phone' => '9812345678',
                'contact_email' => 'sukhwinder.kvk@nic.in',
                'state_region' => 'Haryana',
                'category' => 'Breeder / Foundation Seed Availability',
                'subject' => 'Request for breeder seed indent allocation for KVK demonstration (HQPM 1)',
                'detailed_description' => 'Demonstration trial indent for 15 quintals HQPM 1 submitted to State Seed Corporation, tracking dispatch schedule.',
                'assigned_nodal_officer' => 'ADG (Seeds), ICAR New Delhi',
                'status' => 'RESOLVED',
                'resolution_notes' => 'Breeder seed allocation order ICAR/SEED/MAIZE/2026/89 issued. Dispatch confirmed via NSC Rohtak.',
                'created_at' => '2026-09-16 14:30:00',
            ],
            [
                'tracking_id' => 'GRV-MAZ-2026-29155',
                'complainant_name' => 'Bhikhu Bhai Patel',
                'contact_phone' => '9426012345',
                'contact_email' => 'bhikhu.patel@yahoo.co.in',
                'state_region' => 'Gujarat',
                'category' => 'Spurious / Counterfeit Seed Reporting',
                'subject' => 'Suspected uncertified sweet corn seed packets in Anand local market',
                'detailed_description' => 'Retailers selling uncertified seed bags labelled as hybrid sweet corn without mandatory certification tags and lot numbers.',
                'assigned_nodal_officer' => 'State Seed Quality Control Inspector, Anand',
                'status' => 'UNDER_INVESTIGATION',
                'resolution_notes' => 'State Seed Inspector notified for spot sample collection and legal verification.',
                'created_at' => '2026-09-15 09:20:00',
            ],
        ];

        foreach ($grievances as $g) {
            CitizenGrievance::updateOrCreate(['tracking_id' => $g['tracking_id']], $g);
        }
    }
}

