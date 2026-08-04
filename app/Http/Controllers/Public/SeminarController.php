<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeminarController extends Controller
{
    public function index(Request $request): View
    {
        $seminars = Seminar::query()
            ->withCount([
                'activeRegistrations as registrations_count',
            ])
            ->where('status', 'published')
            ->when($request->filled('keyword'), function ($query) use ($request) {
                $keyword = trim((string) $request->keyword);

                $query->where(function ($subQuery) use ($keyword) {
                    $subQuery
                        ->where('title', 'like', "%{$keyword}%")
                        ->orWhere('speaker_name', 'like', "%{$keyword}%")
                        ->orWhere('short_description', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('schedule'), function ($query) use ($request) {
                if ($request->schedule === 'upcoming') {
                    $query->whereDate('seminar_date', '>=', today());
                }

                if ($request->schedule === 'past') {
                    $query->whereDate('seminar_date', '<', today());
                }
            }, function ($query) {
                $query->whereDate('seminar_date', '>=', today());
            })
            ->orderByDesc('is_featured')
            ->orderBy('seminar_date')
            ->paginate(12)
            ->withQueryString();

        return view('seminars.index', compact('seminars'));
    }

    public function show(Seminar $seminar): View
    {
        abort_unless(
            $seminar->status === 'published',
            404
        );

        $seminar->loadCount([
            'activeRegistrations as registrations_count',
        ]);

        $existingRegistration = null;

        if (
            auth()->check()
            && auth()->user()->isApplicant()
        ) {
            $existingRegistration = $seminar
                ->registrations()
                ->where('applicant_id', auth()->id())
                ->first();
        }

        return view('seminars.show', compact(
            'seminar',
            'existingRegistration'
        ));
    }
}
