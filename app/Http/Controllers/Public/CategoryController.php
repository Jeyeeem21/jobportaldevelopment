<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\JobCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = JobCategory::query()
            ->withCount([
                'jobs as published_jobs_count' => function ($query) {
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
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = trim((string) $request->q);
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->with([
                'children' => function ($query) {
                    $query
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('name');
                },
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('categories.index', compact('categories'));
    }
}
