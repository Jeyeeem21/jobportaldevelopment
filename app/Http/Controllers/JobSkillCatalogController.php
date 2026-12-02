<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class JobSkillCatalogController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        if ($request->routeIs('employer.*')) {
            $company = $request->user()->employerProfile?->company;
            abort_unless($company, 403, 'Complete your company profile before adding skills.');
            abort_if(SiteSetting::getValue('require_company_verification', true)
                && $company->verification_status !== 'verified', 403, 'Your company must be verified before adding skills.');
        }

        $request->merge(['name' => is_string($request->name) ? Str::squish($request->name) : $request->name]);
        $name = $request->validate(['name' => ['required', 'string', 'max:150', 'regex:/[\p{L}\p{N}]/u']])['name'];
        $normalized = mb_strtolower($name);
        $slug = (Str::slug(Str::limit($name, 60, '')) ?: 'skill').'-'.hash('sha256', $normalized);
        $skill = Skill::query()->whereRaw('LOWER(name) = ?', [$normalized])->first()
            ?? Skill::query()->firstOrCreate(['slug' => $slug], ['name' => $name, 'is_active' => true]);

        if (! $skill->is_active) {
            throw ValidationException::withMessages(['name' => 'This skill exists but is inactive. Contact an administrator.']);
        }

        return response()->json([
            'id' => $skill->id,
            'name' => $skill->name,
        ], $skill->wasRecentlyCreated ? 201 : 200);
    }
}
