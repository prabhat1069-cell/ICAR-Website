<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OfficialDocument;

class OfficialDocumentSeeder extends Seeder
{
    public function run(): void
    {
        $docs = [
            [
                'doc_reference_no' => 'ICAR/SEED/2026/089',
                'title_en' => 'Central Sub-Committee on Crop Standards Notification of 8 Maize Hybrids',
                'title_hi' => 'फसल मानक केंद्रीय उपसमिति द्वारा 8 मक्का संकरों की अधिसूचना',
                'category' => 'Gazette Notification',
                'issuing_authority' => 'Ministry of Agriculture & Farmers Welfare',
                'publication_date' => '2026-09-01',
                'file_format' => 'PDF',
                'file_size_bytes' => 1845210,
                'sha256_checksum' => 'e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855',
                'storage_path' => 'docs/gazette_maize_2026_089.pdf',
                'is_archived' => false,
            ],
            [
                'doc_reference_no' => 'IIMR/BREEDER/2026/014',
                'title_en' => 'National Breeder Seed Allocation Indent Schedule for Kharif 2026-27',
                'title_hi' => 'खरीफ 2026-27 हेतु राष्ट्रीय प्रजनक बीज आवंटन मांग समय-सारणी',
                'category' => 'Circular',
                'issuing_authority' => 'ICAR-IIMR Ludhiana',
                'publication_date' => '2026-08-20',
                'file_format' => 'PDF',
                'file_size_bytes' => 945120,
                'sha256_checksum' => '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945',
                'storage_path' => 'docs/breeder_seed_schedule_2026.pdf',
                'is_archived' => false,
            ],
            [
                'doc_reference_no' => 'DARE/SOP/2026/003',
                'title_en' => 'Standard Operating Procedure (SOP) for Biofortified Provitamin-A Seed Certification',
                'title_hi' => 'जैव-संवर्धित प्रोविटामिन-ए बीज प्रमाणीकरण हेतु मानक संचालन प्रक्रिया (एसओपी)',
                'category' => 'Technical Guideline',
                'issuing_authority' => 'Department of Agricultural Research & Education (DARE)',
                'publication_date' => '2026-07-15',
                'file_format' => 'PDF',
                'file_size_bytes' => 2341500,
                'sha256_checksum' => 'b94d27b9934d3e08a52e52d7da7dabfac484efe37a5380ee9088f7ace2efcde9',
                'storage_path' => 'docs/sop_biofortified_certification_2026.pdf',
                'is_archived' => false,
            ],
            [
                'doc_reference_no' => 'ICAR/TENDER/2026/041',
                'title_en' => 'E-Tender for Cold Storage Facility and Seed Processing Plant at ICAR-IIMR',
                'title_hi' => 'भा.कृ.अनु.प.-आईआईएमआर में शीत भंडारण सुविधा एवं बीज प्रसंस्करण संयंत्र हेतु ई-निविदा',
                'category' => 'Tender',
                'issuing_authority' => 'ICAR-IIMR Ludhiana',
                'publication_date' => '2026-09-10',
                'file_format' => 'PDF',
                'file_size_bytes' => 812400,
                'sha256_checksum' => 'a591a6d40bf420404a011733cfb7b190d62c65bf0bcda32b57b277d9ad9f146e',
                'storage_path' => 'docs/tender_processing_plant_2026.pdf',
                'is_archived' => false,
            ],
        ];

        foreach ($docs as $d) {
            OfficialDocument::updateOrCreate(['doc_reference_no' => $d['doc_reference_no']], $d);
        }
    }
}

