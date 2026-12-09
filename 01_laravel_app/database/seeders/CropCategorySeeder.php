<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CropCategory;

class CropCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'id' => 'grain_hybrids',
                'name_en' => 'Grain / Field Hybrids',
                'name_hi' => 'सामान्य दाना मक्का संकर',
                'description' => 'High-yielding commercial field hybrids for grain production and industrial starch.',
            ],
            [
                'id' => 'qpm',
                'name_en' => 'Quality Protein Maize (QPM)',
                'name_hi' => 'उच्च गुणवत्ता प्रोटीन मक्का (QPM)',
                'description' => 'Nutritionally superior maize enriched with essential amino acids lysine and tryptophan.',
            ],
            [
                'id' => 'biofortified_vitA',
                'name_en' => 'Biofortified Provitamin-A',
                'name_hi' => 'प्रोविटामिन-ए जैव-संवर्धित मक्का',
                'description' => 'Enriched with Provitamin-A beta-carotene to combat micronutrient malnutrition.',
            ],
            [
                'id' => 'specialty_sweet',
                'name_en' => 'Sweet Corn',
                'name_hi' => 'स्वीट कॉर्न (मीठी मक्का)',
                'description' => 'High sugar cultivars harvested at green stage for fresh consumption and processing.',
            ],
            [
                'id' => 'specialty_baby',
                'name_en' => 'Baby Corn',
                'name_hi' => 'बेबी कॉर्न',
                'description' => 'Unhusked young ears harvested before fertilization for culinary and export markets.',
            ],
            [
                'id' => 'specialty_pop',
                'name_en' => 'Popcorn',
                'name_hi' => 'पॉपकॉर्न',
                'description' => 'Flint grains with exceptional popping expansion ratio and kernel quality.',
            ],
        ];

        foreach ($categories as $cat) {
            CropCategory::updateOrCreate(['id' => $cat['id']], $cat);
        }
    }
}

