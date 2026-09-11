<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class IndustrySeeder extends Seeder
{
    public function run(): void
    {
        $industries = [
            'Accounting',
            'Advertising',
            'Aerospace',
            'Agriculture',
            'Architecture',
            'Automotive',
            'Banking',
            'Business Process Outsourcing (BPO)',
            'Construction',
            'Consulting',
            'Consumer Goods',
            'Customer Service',
            'E-Commerce',
            'Education',
            'Electronics',
            'Energy',
            'Engineering',
            'Entertainment',
            'Environmental Services',
            'Financial Services',
            'Food and Beverage',
            'Government',
            'Healthcare',
            'Hospitality',
            'Human Resources',
            'Information Technology',
            'Insurance',
            'Legal Services',
            'Logistics and Supply Chain',
            'Manufacturing',
            'Marketing',
            'Media and Communications',
            'Mining',
            'Non-Profit Organization',
            'Pharmaceutical',
            'Professional Services',
            'Property Management',
            'Public Relations',
            'Real Estate',
            'Recruitment and Staffing',
            'Research and Development',
            'Retail',
            'Security Services',
            'Semiconductor',
            'Software Development',
            'Telecommunications',
            'Tourism',
            'Transportation',
            'Travel',
            'Utilities',
            'Warehousing',
            'Wholesale',
        ];

        foreach ($industries as $industry) {
            DB::table('industries')->updateOrInsert(
                [
                    'slug' => Str::slug($industry),
                ],
                [
                    'name' => $industry,
                    'description' => null,
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}