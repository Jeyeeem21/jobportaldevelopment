<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Notifications\PortalNotification;
use App\Services\ApplicationConversationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApplicationMessageController extends Controller
{
    public function __construct(private readonly ApplicationConversationService $conversations) {}

    public function index(Request $request)
    {
        $user = $request->user();
        abort_unless(in_array($user->role, ['applicant', 'employer', 'admin'], true), 403);
        $request->validate(['q' => ['nullable', 'string', 'max:200']]);
        $applications = ($user->isAdmin() ? JobApplication::query() : $this->conversations->visibleTo($user))
            ->where(fn ($query) => $query->where('status', 'under_review')->orWhereHas('messages'))
            ->with(['applicant', 'job.company'])->withCount('messages')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.trim((string) $request->q).'%';
                $query->where(fn ($search) => $search->where('application_no', 'like', $term)
                    ->orWhereHas('job', fn ($job) => $job->where('title', 'like', $term))
                    ->orWhereHas('applicant', fn ($applicant) => $applicant->where('first_name', 'like', $term)->orWhere('last_name', 'like', $term)));
            })
            ->orderByDesc(\App\Models\ApplicationMessage::select('id')->whereColumn('job_application_id', 'job_applications.id')->latest('id')->limit(1))
            ->orderByDesc('id')->paginate(15)->withQueryString();

        $personal = $applications->getCollection();
        if ($user->isAdmin()) {
            $personal = $personal->filter(fn (JobApplication $application) => $application->job?->posted_by === $user->id);
        }

        $personal->load('latestMessage')
            ->loadCount(['messages as unread_messages_count' => function ($query) use ($user) {
                $query->where('sender_id', '<>', $user->id)->whereRaw(
                    'application_messages.id > COALESCE((SELECT last_read_message_id FROM application_message_reads WHERE application_message_reads.job_application_id = application_messages.job_application_id AND application_message_reads.user_id = ?), 0)',
                    [$user->id]
                );
            }]);

        return view('messages.index', ['applications' => $applications, 'layout' => 'layouts.'.$user->role]);
    }

    public function show(Request $request, JobApplication $application)
    {
        abort_unless($this->conversations->visibleTo($request->user())->whereKey($application->id)->exists(), 403);
        abort_unless($application->status === 'under_review' || $application->messages()->exists(), 403);
        $application->load(['applicant', 'job.company']);
        $messages = $application->messages()->with('sender')->latest('id')->paginate(30);
        $lastRead = (int) $messages->getCollection()->max('id');
        if ($lastRead) {
            DB::transaction(function () use ($request, $application, $lastRead) {
                $keys = ['job_application_id' => $application->id, 'user_id' => $request->user()->id];
                DB::table('application_message_reads')->insertOrIgnore($keys + ['last_read_message_id' => 0]);
                $read = DB::table('application_message_reads')->where($keys)->lockForUpdate()->first();
                DB::table('application_message_reads')->where($keys)->update(['last_read_message_id' => max($lastRead, $read->last_read_message_id)]);
            });
        }

        return view('messages.show', [
            'application' => $application, 'messages' => $messages,
            'layout' => 'layouts.'.$request->user()->role,
        ]);
    }

    public function store(Request $request, JobApplication $application)
    {
        abort_unless($this->conversations->visibleTo($request->user())->whereKey($application->id)->exists(), 403);
        if (is_string($request->input('body'))) {
            $request->merge(['body' => trim($request->input('body'))]);
        }
        $data = $request->validate(['body' => ['required', 'string', 'max:5000']]);

        DB::transaction(function () use ($request, $application, $data) {
            $application = $this->conversations->visibleTo($request->user())->whereKey($application->id)->lockForUpdate()->firstOrFail();
            abort_unless($application->status === 'under_review', 422, 'Messages can only be sent while the application is under review.');
            $application->messages()->create(['sender_id' => $request->user()->id, 'body' => $data['body']]);
            foreach ($this->conversations->recipients($application, $request->user()) as $recipient) {
                $recipient->notify(new PortalNotification(
                    'New application message',
                    $request->user()->full_name.' sent a message about application '.$application->application_no.'.',
                    route('messages.show', $application), 'message-circle'
                ));
            }
        });

        return redirect()->route('messages.show', $application)->with('success', 'Message sent.');
    }
}
