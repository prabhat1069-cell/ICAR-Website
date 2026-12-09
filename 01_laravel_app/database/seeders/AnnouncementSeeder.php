<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Announcement;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $announcements = [
            [
                'id' => 'NOT-MAZ-001',
                'text_en' => 'ICAR-IIMR announces release of biofortified provitamin-A maize hybrids for Kharif 2026 season.',
                'text_hi' => 'भा.कृ.अनु.प.-आईआईएमआर ने खरीफ 2026 हेतु प्रोविटामिन-ए जैव-संवर्धित मक्का संकरों के विमोचन की घोषणा की।',
                'category' => 'Variety Release',
                'status' => 'ACTIVE',
                'created_date' => '2026-09-17',
            ],
            [
                'id' => 'NOT-MAZ-002',
                'text_en' => 'Subsidized breeder seed indents open for state seed corporations and certified growers.',
                'text_hi' => 'राज्य बीज निगमों एवं प्रमाणित उत्पादकों हेतु अनुदानित प्रजनक बीज मांग पोर्टल खुला।',
                'category' => 'Breeder Seed',
                'status' => 'ACTIVE',
                'created_date' => '2026-09-15',
            ],
            [
                'id' => 'NOT-MAZ-003',
                'text_en' => 'Demonstration trials for High Quality Protein Maize (QPM) underway across 731 Krishi Vigyan Kendras.',
                'text_hi' => '731 कृषि विज्ञान केंद्रों में उच्च गुणवत्ता प्रोटीन मक्का (QPM) के अग्रिम पंक्ति प्रदर्शन जारी।',
                'category' => 'KVK Demonstration',
                'status' => 'ACTIVE',
                'created_date' => '2026-09-12',
            ],
        ];

        foreach ($announcements as $a) {
            Announcement::updateOrCreate(['id' => $a['id']], $a);
        }
    }
}

