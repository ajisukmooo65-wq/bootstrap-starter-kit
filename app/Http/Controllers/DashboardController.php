<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\TeamInvite;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function activity(Request $request)
    {
        $projects = Project::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $teamInvites = TeamInvite::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('dashboard.activity', compact('projects', 'teamInvites'));
    }

    public function share(Request $request)
    {
        return view('dashboard.share');
    }

    public function export(Request $request)
    {
        $projects = Project::where('user_id', $request->user()->id)->get();
        $teamInvites = TeamInvite::where('user_id', $request->user()->id)->get();

        $lines = ["type,title_or_email,description_or_message,status,created_at"];

        foreach ($projects as $project) {
            $lines[] = sprintf(
                'project,"%s","%s",%s,%s',
                str_replace('"', '""', $project->title),
                str_replace('"', '""', $project->description ?? ''),
                $project->status,
                $project->created_at->toIso8601String(),
            );
        }

        foreach ($teamInvites as $invite) {
            $lines[] = sprintf(
                'invite,%s,"%s",%s,%s',
                $invite->email,
                str_replace('"', '""', $invite->message ?? ''),
                $invite->status,
                $invite->created_at->toIso8601String(),
            );
        }

        $csv = implode("\n", $lines);

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="dashboard-export.csv"',
        ]);
    }
}
