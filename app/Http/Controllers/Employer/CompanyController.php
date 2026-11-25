<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Employer\SaveCompanyRequest;
use App\Models\City;
use App\Models\CompanySize;
use App\Models\Country;
use App\Models\Industry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function edit(Request $request): View
    {
        $profile = $request->user()->employerProfile;
        $company = $profile?->company;

        return view('employer.company.edit', [
            'profile' => $profile,
            'company' => $company,
            'industries' => Industry::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
            'companySizes' => CompanySize::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
            'countries' => Country::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
            'cities' => City::query()
                ->with('region')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function save(SaveCompanyRequest $request): RedirectResponse
    {
        $user = $request->user();
        $profile = $user->employerProfile;

        DB::transaction(function () use ($request, $user, $profile): void {
            $company = $profile?->company;

            $data = $request->safe()->only([
                'industry_id',
                'company_size_id',
                'city_id',
                'country_id',
                'name',
                'email',
                'phone',
                'website',
                'description',
                'founded_year',
                'address',
                'postal_code',
                'registration_number',
            ]);

            $data['slug'] = $company?->slug ?: $this->uniqueSlug(
                $request->validated('name'),
                $company?->id
            );

            if (! $company) {
                $data['created_by'] = $user->id;
                $data['status'] = 'active';
                $data['verification_status'] = 'pending';
            }

            if ($request->boolean('remove_logo') && $company?->logo) {
                Storage::disk('public')->delete($company->logo);
                $data['logo'] = null;
            }

            if ($request->hasFile('logo')) {
                if ($company?->logo) {
                    Storage::disk('public')->delete($company->logo);
                }

                $data['logo'] = $request
                    ->file('logo')
                    ->store('companies/logos', 'public');
            }

            if ($request->boolean('remove_cover_image') && $company?->cover_image) {
                Storage::disk('public')->delete($company->cover_image);
                $data['cover_image'] = null;
            }

            if ($request->hasFile('cover_image')) {
                if ($company?->cover_image) {
                    Storage::disk('public')->delete($company->cover_image);
                }

                $data['cover_image'] = $request
                    ->file('cover_image')
                    ->store('companies/covers', 'public');
            }

            if ($company) {
                $company->update($data);
            } else {
                $company = $user->createdCompanies()->create($data);
            }

            $user->employerProfile()->updateOrCreate(['user_id' => $user->id], [
                'company_id' => $company->id,
                'is_primary_contact' => $profile?->is_primary_contact ?? true,
                'position' => $request->validated('position'),
                'department' => $request->validated('department'),
            ]);
        });
        $user->unsetRelation('employerProfile');

        return back()->with('success', 'Company profile saved successfully.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 2;

        while (
            \App\Models\Company::query()
                ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
