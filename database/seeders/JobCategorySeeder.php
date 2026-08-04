<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JobCategory;
use Illuminate\Support\Str;

class JobCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Accounting',
            'Administration',
            'Architecture',
            'Arts & Design',
            'Banking & Finance',
            'BPO / Call Center',
            'Construction',
            'Customer Service',
            'Education',
            'Engineering',
            'Food & Beverage',
            'Government',
            'Healthcare',
            'Hospitality & Tourism',
            'Human Resources',
            'Information Technology',
            'Legal',
            'Logistics & Supply Chain',
            'Manufacturing',
            'Marketing & Advertising',
            'Media & Communications',
            'Real Estate',
            'Retail',
            'Sales',
            'Science & Research',
            'Security',
            'Telecommunications',
            'Transportation',
            'Writing & Content',
            'Others',
        ];

        foreach ($categories as $category) {
            JobCategory::updateOrCreate(
                ['name' => $category],
                [
                    'slug' => Str::slug($category),
                    'is_active' => true,
                ]
            );
        }
    }
}