<?php

namespace Database\Seeders;

use App\Models\SliderSlide;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    public function run(): void
    {
        if (SliderSlide::query()->exists()) {
            return;
        }

        foreach ([
            ['img/s1.png', 'Medivance Banner 1'],
            ['img/s2.png', 'Medivance Banner 2'],
            ['img/s3.png', 'Medivance Banner 3'],
            ['img/s4.png', 'Medivance Banner 4'],
        ] as $order => [$imagePath, $altText]) {
            SliderSlide::create([
                'image_path' => $imagePath,
                'alt_text' => $altText,
                'sort_order' => $order,
                'is_active' => true,
            ]);
        }
    }
}
