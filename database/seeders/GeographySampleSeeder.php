<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Geography\Models\Province;
use Modules\Geography\Models\Area;
use Modules\Geography\Models\Center;
use Modules\Geography\Models\Street;

class GeographySampleSeeder extends Seeder
{
    public function run(): void
    {
        // Create Ismailia Province
        $ismailia = Province::create([
            'name_en' => 'Ismailia',
            'name_ar' => 'الاسماعيلية',
        ]);

        // Create Tel El-Kabir Area
        $telElKabir = Area::create([
            'province_id' => $ismailia->id,
            'name_en' => 'Tel El-Kabir',
            'name_ar' => 'التل الكبير',
        ]);

        // Create Ismailia City Area
        $ismailiaCity = Area::create([
            'province_id' => $ismailia->id,
            'name_en' => 'Ismailia City',
            'name_ar' => 'مدينة الاسماعيلية',
        ]);

        // Create Centers for Tel El-Kabir
        $telElKabirCenter = Center::create([
            'area_id' => $telElKabir->id,
            'name_en' => 'Tel El-Kabir Center',
            'name_ar' => 'مركز التل الكبير',
        ]);

        // Create Centers for Ismailia City
        $downtownCenter = Center::create([
            'area_id' => $ismailiaCity->id,
            'name_en' => 'Downtown',
            'name_ar' => 'وسط المدينة',
        ]);

        $elAfrangCenter = Center::create([
            'area_id' => $ismailiaCity->id,
            'name_en' => 'El-Afrang',
            'name_ar' => 'الأفرنج',
        ]);

        // Create Streets for Tel El-Kabir Center
        Street::create([
            'center_id' => $telElKabirCenter->id,
            'name_en' => 'Main Street',
            'name_ar' => 'الشارع الرئيسي',
        ]);

        Street::create([
            'center_id' => $telElKabirCenter->id,
            'name_en' => 'El-Gomhoria Street',
            'name_ar' => 'شارع الجمهورية',
        ]);

        // Create Streets for Downtown Center
        Street::create([
            'center_id' => $downtownCenter->id,
            'name_en' => 'Orabi Street',
            'name_ar' => 'شارع عرابي',
        ]);

        Street::create([
            'center_id' => $downtownCenter->id,
            'name_en' => 'Saad Zaghloul Street',
            'name_ar' => 'شارع سعد زغلول',
        ]);

        // Create Streets for El-Afrang Center
        Street::create([
            'center_id' => $elAfrangCenter->id,
            'name_en' => 'El-Thawra Street',
            'name_ar' => 'شارع الثورة',
        ]);

        Street::create([
            'center_id' => $elAfrangCenter->id,
            'name_en' => 'El-Horreya Street',
            'name_ar' => 'شارع الحرية',
        ]);

        $this->command->info('Sample geography data created successfully!');
        $this->command->info('- Province: Ismailia (الاسماعيلية)');
        $this->command->info('- Areas: Tel El-Kabir (التل الكبير), Ismailia City');
        $this->command->info('- Centers: 3 centers with streets');
    }
}
