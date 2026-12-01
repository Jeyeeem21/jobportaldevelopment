<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Models\EducationLevel;
use App\Models\ExperienceLevel;
use App\Models\JobCategory;
use App\Models\JobType;
use App\Models\Skill;
use App\Models\WorkSetup;
use App\Support\AdminActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LookupController extends Controller
{
    private const LOOKUPS = [
        'skills' => [
            'model' => Skill::class,
            'title' => 'Skills',
            'singular' => 'Skill',
            'icon' => 'list-checks',
        ],
        'job-categories' => [
            'model' => JobCategory::class,
            'title' => 'Job Categories',
            'singular' => 'Job Category',
            'icon' => 'layers-3',
        ],
        'job-types' => [
            'model' => JobType::class,
            'title' => 'Job Types',
            'singular' => 'Job Type',
            'icon' => 'clock-3',
        ],
        'work-setups' => [
            'model' => WorkSetup::class,
            'title' => 'Work Setups',
            'singular' => 'Work Setup',
            'icon' => 'laptop',
        ],
        'experience-levels' => [
            'model' => ExperienceLevel::class,
            'title' => 'Experience Levels',
            'singular' => 'Experience Level',
            'icon' => 'badge-check',
        ],
        'education-levels' => [
            'model' => EducationLevel::class,
            'title' => 'Education Levels',
            'singular' => 'Education Level',
            'icon' => 'graduation-cap',
        ],
        'educations' => [
            'model' => Education::class,
            'title' => 'Educations',
            'singular' => 'Education',
            'icon' => 'book-open',
        ]
    ];

    public function index(Request $request, string $type): View
    {
        $config = $this->config($type);
        $modelClass = $config['model'];
        $model = new $modelClass();
        $table = $model->getTable();

        $query = $modelClass::query();

        if ($type === 'educations') {
            $query->with('educationLevel');
        }

        $query
            ->when($request->filled('keyword'), function ($query) use ($request) {
                $keyword = trim((string) $request->keyword);

                $query->where(function ($subQuery) use ($keyword) {
                    $subQuery
                        ->where('name', 'like', "%{$keyword}%");

                    if (Schema::hasColumn($subQuery->getModel()->getTable(), 'description')) {
                        $subQuery->orWhere('description', 'like', "%{$keyword}%");
                    }
                });
            });

        if (
            $request->filled('status') &&
            Schema::hasColumn($table, 'is_active')
        ) {
            $query->where('is_active', $request->status === 'active');
        }

        if (
            $type === 'educations' &&
            $request->filled('education_level_id')
        ) {
            $query->where('education_level_id', $request->education_level_id);
        }

        if (Schema::hasColumn($table, 'sort_order')) {
            $query->orderBy('sort_order');
        }

        $items = $query
            ->orderBy('name')
            ->get();

        return view('admin.lookups.index', [
            'type' => $type,
            'config' => $config,
            'items' => $items,
            'fields' => $this->fields($type, $table),
            'educationLevels' => EducationLevel::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $config = $this->config($type);
        $modelClass = $config['model'];
        $model = new $modelClass();
        $table = $model->getTable();

        $data = $request->validate(
            $this->rules($request, $type, $table)
        );

        $data = $this->normalizeData(
            $request,
            $data,
            $type,
            $table
        );

        $item = $modelClass::query()->create($data);

        AdminActivity::log(
            'lookup.created',
            $item,
            "Created {$config['singular']}: {$item->name}."
        );

        return back()->with(
            'success',
            "{$config['singular']} created successfully."
        );
    }

    public function update(
        Request $request,
        string $type,
        int $id
    ): RedirectResponse {
        $config = $this->config($type);
        $modelClass = $config['model'];

        /** @var Model $item */
        $item = $modelClass::query()->findOrFail($id);
        $table = $item->getTable();

        $data = $request->validate(
            $this->rules($request, $type, $table, $item->getKey())
        );

        $data = $this->normalizeData(
            $request,
            $data,
            $type,
            $table,
            $item->getKey()
        );

        $item->update($data);

        AdminActivity::log(
            'lookup.updated',
            $item,
            "Updated {$config['singular']}: {$item->name}."
        );

        return back()->with(
            'success',
            "{$config['singular']} updated successfully."
        );
    }

    public function destroy(
        string $type,
        int $id
    ): RedirectResponse {
        $config = $this->config($type);
        $modelClass = $config['model'];

        /** @var Model $item */
        $item = $modelClass::query()->findOrFail($id);
        $name = $item->name;

        if ($item instanceof Skill && ($item->jobSkills()->exists() || $item->applicantSkills()->exists())) {
            return back()->withErrors(['delete' => 'This skill is in use. Deactivate it instead.']);
        }

        try {
            $item->delete();
        } catch (\Throwable $exception) {
            return back()->withErrors([
                'delete' => "Unable to delete {$name}. It may already be used by jobs or applicant records. Deactivate it instead.",
            ]);
        }

        AdminActivity::log(
            'lookup.deleted',
            $item,
            "Deleted {$config['singular']}: {$name}."
        );

        return back()->with(
            'success',
            "{$config['singular']} deleted successfully."
        );
    }

    private function config(string $type): array
    {
        abort_unless(isset(self::LOOKUPS[$type]), 404);

        return self::LOOKUPS[$type];
    }

    private function fields(string $type, string $table): array
    {
        $fields = [
            [
                'name' => 'name',
                'label' => 'Name',
                'type' => 'text',
                'required' => true,
            ],
        ];

        if (
            $type === 'educations' &&
            Schema::hasColumn($table, 'education_level_id')
        ) {
            $fields[] = [
                'name' => 'education_level_id',
                'label' => 'Education Level',
                'type' => 'education_level',
                'required' => false,
            ];
        }

        if (Schema::hasColumn($table, 'description')) {
            $fields[] = [
                'name' => 'description',
                'label' => 'Description',
                'type' => 'textarea',
                'required' => false,
            ];
        }

        if (
            $type === 'job-categories' &&
            Schema::hasColumn($table, 'icon')
        ) {
            $fields[] = [
                'name' => 'icon',
                'label' => 'Lucide Icon',
                'type' => 'text',
                'required' => false,
            ];
        }

        if (
            $type === 'experience-levels' &&
            Schema::hasColumn($table, 'minimum_years')
        ) {
            $fields[] = [
                'name' => 'minimum_years',
                'label' => 'Minimum Years',
                'type' => 'number',
                'required' => false,
            ];
        }

        if (
            $type === 'experience-levels' &&
            Schema::hasColumn($table, 'maximum_years')
        ) {
            $fields[] = [
                'name' => 'maximum_years',
                'label' => 'Maximum Years',
                'type' => 'number',
                'required' => false,
            ];
        }

        if (Schema::hasColumn($table, 'sort_order')) {
            $fields[] = [
                'name' => 'sort_order',
                'label' => 'Sort Order',
                'type' => 'number',
                'required' => false,
            ];
        }

        if (Schema::hasColumn($table, 'is_active')) {
            $fields[] = [
                'name' => 'is_active',
                'label' => 'Active',
                'type' => 'checkbox',
                'required' => false,
            ];
        }

        return $fields;
    }

    private function rules(
        Request $request,
        string $type,
        string $table,
        ?int $ignoreId = null
    ): array {
        $rules = [
            'name' => [
                'required',
                'string',
                'max:180',
                Rule::unique($table, 'name')->ignore($ignoreId),
            ],
        ];

        if (
            $type === 'educations' &&
            Schema::hasColumn($table, 'education_level_id')
        ) {
            $rules['education_level_id'] = [
                'nullable',
                'exists:education_levels,id',
            ];
        }

        if (Schema::hasColumn($table, 'description')) {
            $rules['description'] = [
                'nullable',
                'string',
                'max:3000',
            ];
        }

        if (
            $type === 'job-categories' &&
            Schema::hasColumn($table, 'icon')
        ) {
            $rules['icon'] = [
                'nullable',
                'string',
                'max:100',
            ];
        }

        if (
            $type === 'experience-levels' &&
            Schema::hasColumn($table, 'minimum_years')
        ) {
            $rules['minimum_years'] = [
                'nullable',
                'integer',
                'min:0',
                'max:100',
            ];
        }

        if (
            $type === 'experience-levels' &&
            Schema::hasColumn($table, 'maximum_years')
        ) {
            $rules['maximum_years'] = [
                'nullable',
                'integer',
                'min:0',
                'max:100',
                'gte:minimum_years',
            ];
        }

        if (Schema::hasColumn($table, 'sort_order')) {
            $rules['sort_order'] = [
                'nullable',
                'integer',
                'min:0',
            ];
        }

        if (Schema::hasColumn($table, 'is_active')) {
            $rules['is_active'] = [
                'nullable',
                'boolean',
            ];
        }

        return $rules;
    }

    private function normalizeData(
        Request $request,
        array $data,
        string $type,
        string $table,
        ?int $ignoreId = null
    ): array {
        if (Schema::hasColumn($table, 'slug')) {
            $base = Str::slug($data['name']) ?: 'item';
            $data['slug'] = $base;
            $suffix = 2;
            while (\Illuminate\Support\Facades\DB::table($table)->where('slug', $data['slug'])
                ->when($ignoreId, fn ($query) => $query->where('id', '<>', $ignoreId))->exists()) {
                $data['slug'] = $base.'-'.$suffix++;
            }
        }

        if (Schema::hasColumn($table, 'sort_order')) {
            $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        }

        if (Schema::hasColumn($table, 'is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }

        return $data;
    }
}
