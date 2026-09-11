<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class QuickCompanyController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        abort_unless(
            $request->user()
                && $request->user()->role === 'admin',
            403
        );

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('companies', 'name'),
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:50',
            ],
            'website' => [
                'nullable',
                'url',
                'max:255',
            ],
            'address' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        /*
         * Build the insert only from columns that really exist in the
         * current companies table. This keeps the quick-create endpoint
         * compatible with installations where optional company columns
         * differ slightly.
         */
        $data = [
            'name' => $validated['name'],
        ];

        foreach (['email', 'phone', 'website', 'address'] as $column) {
            if (
                Schema::hasColumn('companies', $column)
                && array_key_exists($column, $validated)
            ) {
                $data[$column] = $validated[$column];
            }
        }

        if (Schema::hasColumn('companies', 'slug')) {
            $data['slug'] = $this->uniqueSlug($validated['name']);
        }

        if (Schema::hasColumn('companies', 'verification_status')) {
            $data['verification_status'] = 'verified';
        }

        if (Schema::hasColumn('companies', 'verified_at')) {
            $data['verified_at'] = now();
        }

        if (Schema::hasColumn('companies', 'verified_by')) {
            $data['verified_by'] = $request->user()->id;
        }

        if (Schema::hasColumn('companies', 'is_active')) {
            $data['is_active'] = true;
        }

        if (Schema::hasColumn('companies', 'status')) {
            /*
             * Most Job Portal company schemas use active/pending-style
             * statuses. If your schema uses a different enum, remove this
             * block and let the database default handle the column.
             */
            $data['status'] = 'active';
        }

        $company = Company::unguarded(
            fn () => Company::create($data)
        );

        return response()->json([
            'message' => 'Company added successfully.',
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
            ],
        ], 201);
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'company';
        $slug = $base;
        $counter = 2;

        while (
            Company::query()
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
