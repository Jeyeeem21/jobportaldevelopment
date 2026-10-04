<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AdminActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->when($request->filled('keyword'), function ($query) use ($request) {
                $keyword = trim((string) $request->keyword);

                $query->where(function ($subQuery) use ($keyword) {
                    $subQuery->where('first_name', 'like', "%{$keyword}%")
                        ->orWhere('last_name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->role))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->orderBy('last_name')->orderBy('first_name')->get();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user): View
    {
        $user->load(['applicantProfile', 'employerProfile.company']);

        return view('admin.users.show', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', Rule::in(['admin', 'employer', 'applicant'])],
            'status' => ['required', Rule::in(['active', 'inactive', 'suspended'])],
        ]);

        abort_if(
            $request->user()->id === $user->id && ($data['status'] !== 'active' || $data['role'] !== 'admin'),
            422,
            'You cannot deactivate or remove the admin role from your own account.'
        );

        $user->update($data);
        AdminActivity::log('user.updated', $user, "Updated user {$user->full_name}.");

        return back()->with('success', 'User updated successfully.');
    }
}
