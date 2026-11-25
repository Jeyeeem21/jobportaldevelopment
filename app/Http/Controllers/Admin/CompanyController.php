<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Support\AdminActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(Request $request): View
    {
        $companies = Company::query()
            ->with(['industry', 'creator'])
            ->withCount(['jobs', 'employerProfiles'])
            ->when($request->filled('keyword'), fn ($query) =>
                $query->where('name', 'like', '%'.trim((string) $request->keyword).'%')
            )
            ->when($request->filled('verification_status'), fn ($query) =>
                $query->where('verification_status', $request->verification_status)
            )
            ->orderBy('name')->get();

        return view('admin.companies.index', compact('companies'));
    }

    public function show(Company $company): View
    {
        $company->load([
            'industry', 'companySize', 'city.region', 'country',
            'creator', 'employerProfiles.user', 'jobs',
        ])->loadCount(['jobs', 'employerProfiles']);

        return view('admin.companies.show', compact('company'));
    }

    public function destroy(Company $company): RedirectResponse
    {
        abort_unless($company->verification_status === 'rejected', 422, 'Only rejected companies can be deleted here.');
        $company->delete();
        AdminActivity::log('company.deleted', $company, 'Deleted rejected company: '.$company->name);
        return redirect()->route('admin.companies.index')->with('success', 'Rejected company deleted.');
    }

    public function updateStatus(Request $request, Company $company): RedirectResponse
    {
        $data = $request->validate([
            'verification_status' => ['required', Rule::in(['pending', 'verified', 'rejected'])],
            'status' => ['required', Rule::in(['active', 'inactive', 'suspended'])],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        $company->update([
            'verification_status' => $data['verification_status'],
            'status' => $data['status'],
            'verified_at' => $data['verification_status'] === 'verified' ? now() : null,
        ]);

        AdminActivity::log(
            'company.status_updated',
            $company,
            "Updated company status for {$company->name}.",
            ['remarks' => $data['remarks'] ?? null]
        );

        return back()->with('success', 'Company status updated successfully.');
    }
}
