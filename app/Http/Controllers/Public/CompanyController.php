<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Industry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(Request $request): View
    {
        $companies = Company::query()
            ->withCount([
                'jobs as active_jobs_count' => function ($query) {
                    $query
                        ->where('status', 'published')
                        ->where('approval_status', 'approved')
                        ->where(function ($subQuery) {
                            $subQuery
                                ->whereNull('expires_at')
                                ->orWhere('expires_at', '>=', now());
                        });
                },
            ])
            ->where('status', 'active')

            ->when($request->filled('keyword'), function (Builder $query) use ($request) {
                $keyword = trim((string) $request->keyword);

                $query->where(function (Builder $subQuery) use ($keyword) {
                    $subQuery
                        ->where('name', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%")
                        ->orWhereHas('industry', function (Builder $industryQuery) use ($keyword) {
                            $industryQuery->where('name', 'like', "%{$keyword}%");
                        });
                });
            })

            ->when($request->filled('location'), function (Builder $query) use ($request) {
                $location = trim((string) $request->location);

                $query->where(function (Builder $subQuery) use ($location) {
                    $subQuery
                        ->where('address', 'like', "%{$location}%")
                        ->orWhereHas('city', function (Builder $cityQuery) use ($location) {
                            $cityQuery->where('name', 'like', "%{$location}%");
                        });
                });
            })

            ->when($request->filled('industry'), function (Builder $query) use ($request) {
                $query->whereHas('industry', function (Builder $industryQuery) use ($request) {
                    $industryQuery->where('slug', $request->industry);
                });
            })

            ->orderByDesc('verification_status')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $industries = Industry::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('companies.index', compact('companies', 'industries'));
    }

    public function show(Company $company): View
    {
        abort_unless($company->status === 'active', 404);

        $company->load([
            'industry',
            'companySize',
            'jobs' => function ($query) {
                $query
                    ->where('status', 'published')
                    ->where('approval_status', 'approved')
                    ->latest('published_at');
            },
        ]);

        return view('companies.show', compact('company'));
    }
}
