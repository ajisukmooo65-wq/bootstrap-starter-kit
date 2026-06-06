<?php

namespace App\Livewire;

use App\Models\Project;
use App\Models\TeamInvite;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.app')]
class Dashboard extends Component
{
    public string $period = 'week';

    protected $queryString = [
        'period' => ['except' => 'week'],
    ];

    public function render()
    {
        $userId = auth()->id();
        [$start, $end] = $this->getPeriodRange();

        return view('livewire.dashboard', [
            'period' => $this->period,
            'projectsCount' => Project::where('user_id', $userId)
                ->whereBetween('created_at', [$start, $end])
                ->count(),
            'teamInvitesCount' => TeamInvite::where('user_id', $userId)
                ->whereBetween('created_at', [$start, $end])
                ->count(),
            'recentProjects' => Project::where('user_id', $userId)
                ->whereBetween('created_at', [$start, $end])
                ->latest()
                ->take(3)
                ->get(),
            'recentInvites' => TeamInvite::where('user_id', $userId)
                ->whereBetween('created_at', [$start, $end])
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }

    private function getPeriodRange(): array
    {
        return match ($this->period) {
            'today' => [Carbon::today()->startOfDay(), Carbon::today()->endOfDay()],
            'month' => [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()],
            'year' => [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()],
            default => [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()],
        };
    }
}
