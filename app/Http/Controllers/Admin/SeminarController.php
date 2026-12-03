<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveSeminarRequest;
use App\Http\Requests\Admin\UpdateSeminarRegistrationStatusRequest;
use App\Models\Seminar;
use App\Models\SeminarRegistration;
use App\Support\AdminActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SeminarController extends Controller
{
    public function index(Request $request): View
    {
        $seminars = Seminar::query()
            ->with('creator')
            ->withCount([
                'activeRegistrations as registrations_count',
            ])
            ->when($request->filled('keyword'), function ($query) use ($request) {
                $keyword = trim((string) $request->keyword);

                $query->where(function ($subQuery) use ($keyword) {
                    $subQuery
                        ->where('title', 'like', "%{$keyword}%")
                        ->orWhere('speaker_name', 'like', "%{$keyword}%")
                        ->orWhere('additional_speakers', 'like', "%{$keyword}%")
                        ->orWhere('platform', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->orderBy('title')
            ->get();

        return view('admin.seminars.index', compact('seminars'));
    }

    public function create(): View
    {
        return view('admin.seminars.create', [
            'seminar' => new Seminar(),
        ]);
    }

    public function store(
        SaveSeminarRequest $request
    ): RedirectResponse {
        $data = $this->prepareData($request);
        $data['created_by'] = $request->user()->id;
        $data['slug'] = $this->uniqueSlug($data['title']);

        $seminar = Seminar::query()->create($data);

        AdminActivity::log(
            'seminar.created',
            $seminar,
            "Created seminar: {$seminar->title}."
        );

        return redirect()
            ->route('admin.seminars.show', $seminar)
            ->with('success', 'Seminar created successfully.');
    }

    public function show(Seminar $seminar): View
    {
        $seminar->load([
            'creator',
            'registrations.applicant.applicantProfile',
        ])->loadCount([
            'activeRegistrations as registrations_count',
        ]);

        // Keep the management list alphabetical by applicant surname, then first name.
        $seminar->setRelation(
            'registrations',
            $seminar->registrations
                ->sortBy(fn ($registration) => sprintf(
                    '%s|%s',
                    strtolower((string) ($registration->applicant?->last_name ?? '')),
                    strtolower((string) ($registration->applicant?->first_name ?? ''))
                ))
                ->values()
        );

        return view('admin.seminars.show', compact('seminar'));
    }

    public function edit(Seminar $seminar): View
    {
        $this->ensureAdminCanEdit($seminar);

        return view('admin.seminars.edit', compact('seminar'));
    }

    public function update(
        SaveSeminarRequest $request,
        Seminar $seminar
    ): RedirectResponse {
        $this->ensureAdminCanEdit($seminar);

        $data = $this->prepareData($request, $seminar);

        if ($seminar->title !== $data['title']) {
            $data['slug'] = $this->uniqueSlug(
                $data['title'],
                $seminar->id
            );
        }

        $seminar->update($data);

        AdminActivity::log(
            'seminar.updated',
            $seminar,
            "Updated seminar: {$seminar->title}."
        );

        return redirect()
            ->route('admin.seminars.show', $seminar)
            ->with('success', 'Seminar updated successfully.');
    }

    public function destroy(Seminar $seminar): RedirectResponse
    {
        $this->ensureAdminCanEdit($seminar);

        if ($seminar->cover_image) {
            Storage::disk('public')->delete($seminar->cover_image);
        }

        if ($seminar->speaker_photo) {
            Storage::disk('public')->delete($seminar->speaker_photo);
        }

        AdminActivity::log(
            'seminar.deleted',
            $seminar,
            "Deleted seminar: {$seminar->title}."
        );

        $seminar->delete();

        return redirect()
            ->route('admin.seminars.index')
            ->with('success', 'Seminar deleted successfully.');
    }

    public function updateRegistrationStatus(
        UpdateSeminarRegistrationStatusRequest $request,
        Seminar $seminar,
        SeminarRegistration $registration
    ): RedirectResponse {
        abort_unless(
            $registration->seminar_id === $seminar->id,
            404
        );

        $status = $request->validated('status');

        $registration->update([
            'status' => $status,
            'notes' => $request->validated('notes'),
            'confirmed_at' => $status === 'confirmed'
                ? now()
                : $registration->confirmed_at,
            'attended_at' => $status === 'attended'
                ? now()
                : $registration->attended_at,
            'cancelled_at' => $status === 'cancelled'
                ? now()
                : $registration->cancelled_at,
        ]);

        AdminActivity::log(
            'seminar.registration_status_updated',
            $registration,
            "Updated seminar registration status to {$status}."
        );

        return back()->with(
            'success',
            'Registration status updated successfully.'
        );
    }


    public function attendance(Seminar $seminar): View
    {
        $registrations = $this->alphabeticalRegistrations($seminar);

        return view('admin.seminars.attendance', compact('seminar', 'registrations'));
    }

    public function attendancePdf(Seminar $seminar)
    {
        $registrations = $this->alphabeticalRegistrations($seminar);

        return Pdf::loadView('admin.seminars.attendance-pdf', compact('seminar', 'registrations'))
            ->setPaper('a4', 'portrait')
            ->download('seminar-attendance-'.$seminar->id.'.pdf');
    }

    public function attendanceExcel(Seminar $seminar): StreamedResponse
    {
        $registrations = $this->alphabeticalRegistrations($seminar);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Attendance');

        $sheet->fromArray([
            [$seminar->title],
            ['Date', optional($seminar->seminar_date)->format('M d, Y')],
            ['Speakers', $seminar->speaker_names],
            [],
            ['No.', 'Applicant', 'Email', 'Registration No.', 'Status', 'Signature'],
        ], null, 'A1');

        $row = 6;
        foreach ($registrations as $index => $registration) {
            $sheet->fromArray([[
                $index + 1,
                $registration->applicant?->full_name ?? '',
                $registration->applicant?->email ?? '',
                $registration->registration_no,
                ucfirst((string) $registration->status),
                '',
            ]], null, 'A'.$row++);
        }

        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A5:F5')->getFont()->setBold(true);
        foreach (range('A', 'F') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->getColumnDimension('F')->setWidth(24);

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, 'seminar-attendance-'.$seminar->id.'.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function alphabeticalRegistrations(Seminar $seminar)
    {
        return SeminarRegistration::query()
            ->with(['applicant.applicantProfile'])
            ->where('seminar_id', $seminar->id)
            ->get()
            ->sortBy(fn ($registration) => sprintf(
                '%s|%s',
                strtolower((string) ($registration->applicant?->last_name ?? '')),
                strtolower((string) ($registration->applicant?->first_name ?? ''))
            ))
            ->values();
    }

    private function ensureAdminCanEdit(Seminar $seminar): void
    {
        $seminar->loadMissing('creator');

        // Administrators manage seminar details and speakers regardless of creator.
    }

    private function prepareData(
        SaveSeminarRequest $request,
        ?Seminar $seminar = null
    ): array {
        $data = $request->safe()->except([
            'cover_image',
            'speaker_photo',
        ]);
        $data['additional_speakers'] = array_values($request->validated('additional_speakers', []) ?? []);

        if ($request->boolean('is_free')) {
            $data['registration_fee'] = 0;
        }

        if ($request->hasFile('cover_image')) {
            if ($seminar?->cover_image) {
                Storage::disk('public')
                    ->delete($seminar->cover_image);
            }

            $data['cover_image'] = $request
                ->file('cover_image')
                ->store('seminars/covers', 'public');
        }

        if ($request->hasFile('speaker_photo')) {
            if ($seminar?->speaker_photo) {
                Storage::disk('public')
                    ->delete($seminar->speaker_photo);
            }

            $data['speaker_photo'] = $request
                ->file('speaker_photo')
                ->store('seminars/speakers', 'public');
        }

        return $data;
    }

    private function uniqueSlug(
        string $title,
        ?int $ignoreId = null
    ): string {
        $base = Str::slug($title) ?: 'seminar';
        $slug = $base;
        $counter = 2;

        while (
            Seminar::query()
                ->where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) => $query->whereKeyNot($ignoreId)
                )
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
