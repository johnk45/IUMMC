<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\ModerationLog;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminReportController extends Controller
{
    /**
     * List all reports with filters.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');
        $reason = $request->query('reason', '');
        $type   = $request->query('type', '');

        $query = Report::query()
            ->with(['reporter.profile', 'reportable'])
            ->orderByDesc('created_at');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($reason !== '') {
            $query->where('reason', $reason);
        }

        if ($type !== '') {
            $map = [
                'post'    => Post::class,
                'comment' => Comment::class,
                'user'    => User::class,
            ];
            if (isset($map[$type])) {
                $query->where('reportable_type', $map[$type]);
            }
        }

        $reports = $query->paginate(20)->withQueryString();

        // Counts per status for tab labels
        $counts = [
            'pending'  => Report::where('status', 'pending')->count(),
            'reviewed' => Report::where('status', 'reviewed')->count(),
            'dismissed'=> Report::where('status', 'dismissed')->count(),
            'actioned' => Report::where('status', 'actioned')->count(),
            'all'      => Report::count(),
        ];

        return view('admin.reports.index', compact('reports', 'status', 'reason', 'type', 'counts'));
    }

    /**
     * Report detail with the reported content.
     */
    public function show(Report $report): View
    {
        $report->load(['reporter.profile', 'reviewer', 'reportable']);

        return view('admin.reports.show', compact('report'));
    }

    /**
     * Mark report as reviewed (no action taken).
     */
    public function markReviewed(Request $request, Report $report): RedirectResponse
    {
        if ($report->status !== 'pending') {
            return back()->withErrors(['error' => 'Report is already resolved.']);
        }

        DB::transaction(function () use ($report, $request) {
            $report->update([
                'status'      => 'reviewed',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            ModerationLog::create([
                'moderator_id' => $request->user()->id,
                'action'       => 'dismiss_report',
                'target_type'  => Report::class,
                'target_id'    => $report->id,
                'reason'       => $request->input('note', 'Marked as reviewed'),
            ]);
        });

        return redirect()->route('admin.reports')->with('status', 'Report marked as reviewed.');
    }

    /**
     * Dismiss report (no violation found).
     */
    public function dismiss(Request $request, Report $report): RedirectResponse
    {
        if ($report->status !== 'pending') {
            return back()->withErrors(['error' => 'Report is already resolved.']);
        }

        DB::transaction(function () use ($report, $request) {
            $report->update([
                'status'      => 'dismissed',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            ModerationLog::create([
                'moderator_id' => $request->user()->id,
                'action'       => 'dismiss_report',
                'target_type'  => Report::class,
                'target_id'    => $report->id,
                'reason'       => $request->input('note', 'Dismissed'),
            ]);
        });

        return redirect()->route('admin.reports')->with('status', 'Report dismissed.');
    }

    /**
     * Action report — hide the reported content + mark as actioned.
     */
    public function action(Request $request, Report $report): RedirectResponse
    {
        if ($report->status !== 'pending') {
            return back()->withErrors(['error' => 'Report is already resolved.']);
        }

        $request->validate([
            'action_taken' => ['required', 'string', 'max:500'],
        ]);

        $target = $report->reportable;

        if (! $target) {
            return back()->withErrors(['error' => 'Reported content no longer exists.']);
        }

        DB::transaction(function () use ($report, $request, $target) {
            // If the target is a Post or Comment, hide it
            if ($target instanceof Post) {
                $target->update([
                    'status'        => 'hidden',
                    'hidden_reason' => $request->input('action_taken'),
                    'hidden_by'     => $request->user()->id,
                    'hidden_at'     => now(),
                ]);

                ModerationLog::create([
                    'moderator_id' => $request->user()->id,
                    'action'       => 'hide_post',
                    'target_type'  => Post::class,
                    'target_id'    => $target->id,
                    'reason'       => $request->input('action_taken'),
                ]);
            } elseif ($target instanceof Comment) {
                $target->update([
                    'status'        => 'hidden',
                    'hidden_reason' => $request->input('action_taken'),
                    'hidden_by'     => $request->user()->id,
                    'hidden_at'     => now(),
                ]);

                ModerationLog::create([
                    'moderator_id' => $request->user()->id,
                    'action'       => 'hide_comment',
                    'target_type'  => Comment::class,
                    'target_id'    => $target->id,
                    'reason'       => $request->input('action_taken'),
                ]);
            } elseif ($target instanceof User) {
                // Warn: don't auto-lock, just mark report actioned.
                // User locking requires explicit action from user detail page.
            }

            $report->update([
                'status'      => 'actioned',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);
        });

        return redirect()->route('admin.reports')->with('status', 'Report actioned and content hidden.');
    }
}