<?php

namespace App\View\Components\Admin;

use App\Models\Company;
use App\Models\CompanySize;
use App\Models\Industry;
use Illuminate\View\Component;
use Illuminate\View\View;

class CompanyFields extends Component
{
    public function __construct(public ?Company $company = null, public bool $quick = false)
    {
    }

    public function render(): View
    {
        return view('components.admin.company-fields', [
            'industries' => Industry::query()->orderBy('name')->pluck('name', 'id'),
            'sizes' => CompanySize::query()->orderBy('sort_order')->orderBy('name')->pluck('name', 'id'),
        ]);
    }
}
