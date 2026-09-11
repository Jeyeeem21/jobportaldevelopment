<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanySizeSeeder extends Seeder
{
    public function run(): void
    {
        $companySizes = [
            [
                'name' => '1 - 10 employees',
                'min_employees' => 1,
                'max_employees' => 10,
                'sort_order' => 1,
            ],
            [
                'name' => '11 - 50 employees',
                'min_employees' => 11,
                'max_employees' => 50,
                'sort_order' => 2,
            ],
            [
                'name' => '51 - 100 employees',
                'min_employees' => 51,
                'max_employees' => 100,
                'sort_order' => 3,
            ],
            [
                'name' => '101 - 250 employees',
                'min_employees' => 101,
                'max_employees' => 250,
                'sort_order' => 4,
            ],
            [
                'name' => '251 - 500 employees',
                'min_employees' => 251,
                'max_employees' => 500,
                'sort_order' => 5,
            ],
            [
                'name' => '501 - 1,000 employees',
                'min_employees' => 501,
                'max_employees' => 1000,
                'sort_order' => 6,
            ],
            [
                'name' => '1,001 - 5,000 employees',
                'min_employees' => 1001,
                'max_employees' => 5000,
                'sort_order' => 7,
            ],
            [
                'name' => '5,001 - 10,000 employees',
                'min_employees' => 5001,
                'max_employees' => 10000,
                'sort_order' => 8,
            ],
            [
                'name' => '10,001+ employees',
                'min_employees' => 10001,
                'max_employees' => null,
                'sort_order' => 9,
            ],
        ];

        foreach ($companySizes as $companySize) {
            DB::table('company_sizes')->updateOrInsert(
                [
                    'name' => $companySize['name'],
                ],
                [
                    'min_employees' => $companySize['min_employees'],
                    'max_employees' => $companySize['max_employees'],
                    'sort_order' => $companySize['sort_order'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}