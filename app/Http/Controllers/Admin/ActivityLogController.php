<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $activities = AdminActivityLog::with('admin')
            ->when($request->filled('action'), fn ($query) =>
                $query->where('action', 'like', '%'.trim((string) $request->action).'%')
            )
            ->latest('created_at')->paginate(25)->withQueryString();

        return view('admin.activities.index', compact('activities'));
    }
}
