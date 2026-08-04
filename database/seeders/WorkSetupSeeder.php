<?php

namespace Database\Seeders;

use App\Models\WorkSetup;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WorkSetupSeeder extends Seeder
{
    public function run(): void
    {
        $setups = [
            ['On-site', 1],
            ['Hybrid', 2],
            ['Remote', 3],
            ['Work From Home', 4],
            ['Field Work', 5],
        ];

        foreach ($setups as $setup) {
            WorkSetup::updateOrCreate(
                ['name' => $setup[0]],
                [
                    'slug' => Str::slug($setup[0]),
                    'sort_order' => $setup[1],
                    'is_active' => true,
                ]
            );
        }
    }
}