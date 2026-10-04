<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Applicant\StoreResumeRequest;
use App\Models\Resume;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ResumeController extends Controller
{
    public function index(Request $request): View
    {
        return view('applicant.resumes.index', [
            'resumes' => $request->user()
                ->resumes()
                ->when($request->filled('q'), function ($query) use ($request) {
                    $search = trim((string) $request->q);
                    $query->where(function ($subQuery) use ($search) {
                        $subQuery->where('title', 'like', "%{$search}%")
                            ->orWhere('file_name', 'like', "%{$search}%");
                    });
                })
                ->latest()
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function store(StoreResumeRequest $request): RedirectResponse
    {
        $user = $request->user();
        $file = $request->file('resume');

        DB::transaction(function () use ($request, $user, $file): void {
            if ($request->boolean('is_default')) {
                $user->resumes()->update(['is_default' => false]);
            }

            $path = $file->store("resumes/{$user->id}", 'local');

            $user->resumes()->create([
                'title' => $request->validated('title'),
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'is_default' => $request->boolean('is_default') || ! $user->resumes()->exists(),
            ]);
        });

        return back()->with('success', 'Resume uploaded successfully.');
    }

    public function setDefault(Request $request, Resume $resume): RedirectResponse
    {
        $this->authorizeResume($request, $resume);

        DB::transaction(function () use ($request, $resume): void {
            $request->user()->resumes()->update(['is_default' => false]);
            $resume->update(['is_default' => true]);
        });

        return back()->with('success', 'Default resume updated.');
    }

    public function destroy(Request $request, Resume $resume): RedirectResponse
    {
        $this->authorizeResume($request, $resume);

        DB::transaction(function () use ($request, $resume): void {
            abort_if(
                $resume->applications()->exists(),
                422,
                'This resume cannot be deleted because it is attached to a job application.'
            );

            $wasDefault = $resume->is_default;

            Storage::disk('local')->delete($resume->file_path);
            // Clean up legacy public copy if this resume was uploaded before private storage was enabled.
            Storage::disk('public')->delete($resume->file_path);
            $resume->delete();

            if ($wasDefault) {
                $nextResume = $request->user()->resumes()->latest()->first();
                $nextResume?->update(['is_default' => true]);
            }
        });

        return back()->with('success', 'Resume deleted successfully.');
    }

    private function authorizeResume(Request $request, Resume $resume): void
    {
        abort_unless($resume->user_id === $request->user()->id, 403);
    }
}
