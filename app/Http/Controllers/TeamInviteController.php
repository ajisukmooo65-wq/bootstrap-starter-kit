<?php

namespace App\Http\Controllers;

use App\Models\TeamInvite;
use Illuminate\Http\Request;

class TeamInviteController extends Controller
{
    public function index(Request $request)
    {
        $teamInvites = TeamInvite::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('team.invites.index', compact('teamInvites'));
    }

    public function create()
    {
        return view('team.invite');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'message' => ['nullable', 'string'],
        ]);

        TeamInvite::create([
            'user_id' => $request->user()->id,
            'email' => $request->email,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return redirect()->route('team.invite')
            ->with('success', 'Team invite has been recorded successfully.');
    }
}
