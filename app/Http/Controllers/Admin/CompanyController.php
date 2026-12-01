<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Support\AdminActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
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

    public function create(): View
    {
        return view('admin.companies.form', ['company' => new Company()]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $data = $this->companyData($request);
        $company = Company::create($data + [
            'created_by' => $request->user()->id,
            'slug' => $this->uniqueSlug($data['name']),
            'verification_status' => 'verified',
            'verified_at' => now(),
            'status' => 'active',
        ]);

        AdminActivity::log('company.created', $company, 'Created company: '.$company->name);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Company added successfully.',
                'company' => $company->only(['id', 'name']),
            ], 201);
        }

        return redirect()->route('admin.companies.show', $company)->with('success', 'Company added successfully.');
    }

    public function edit(Request $request, Company $company): View
    {
        abort_unless($company->created_by === $request->user()->id, 403);

        return view('admin.companies.form', compact('company'));
    }

    public function update(Request $request, Company $company): RedirectResponse
    {
        abort_unless($company->created_by === $request->user()->id, 403);

        $company->update($this->companyData($request, $company));
        AdminActivity::log('company.updated', $company, 'Updated company: '.$company->name);

        return redirect()->route('admin.companies.show', $company)->with('success', 'Company updated successfully.');
    }

    private function companyData(Request $request, ?Company $company = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('companies', 'name')->ignore($company?->id)],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'url:http,https', 'max:255'],
            'industry_id' => ['nullable', 'integer', 'exists:industries,id'],
            'company_size_id' => ['nullable', 'integer', 'exists:company_sizes,id'],
            'founded_year' => ['nullable', 'integer', 'min:1800', 'max:'.now()->year],
            'registration_number' => ['nullable', 'string', 'max:100', Rule::unique('companies', 'registration_number')->ignore($company?->id)],
            'address' => ['nullable', 'string', 'max:1000'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);
    }

    public function destroy(Request $request, Company $company): RedirectResponse
    {
        if ($company->created_by === $request->user()->id) {
            abort_if($company->jobs()->exists() || $company->employerProfiles()->exists(), 422, 'A company linked to jobs or employer profiles cannot be deleted.');
        } else {
            abort_unless($company->verification_status === 'rejected', 422, 'Only rejected companies can be deleted here.');
        }
        $company->delete();
        AdminActivity::log('company.deleted', $company, 'Deleted company: '.$company->name);
        return redirect()->route('admin.companies.index')->with('success', 'Company deleted.');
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

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'company';
        $slug = $base;
        $counter = 2;

        while (
            Company::withTrashed()
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
