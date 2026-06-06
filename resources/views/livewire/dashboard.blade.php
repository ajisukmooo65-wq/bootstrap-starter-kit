<x-slot:sidebar>
    <x-layouts.sidebar />
</x-slot:sidebar>

<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
        <h3 class="fw-semibold">Dashboard</h3>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('dashboard.share') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-share me-1"></i> Share
                </a>
                <a href="{{ route('dashboard.export') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-download me-1"></i> Export
                </a>
            </div>
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                    data-bs-toggle="dropdown">
                    <i class="bi bi-calendar3 me-1"></i> {{ ucfirst($period) }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item bi bi-calendar-day {{ $period === 'today' ? 'active' : '' }}" href="{{ route('dashboard', ['period' => 'today']) }}"> Today</a></li>
                    <li><a class="dropdown-item bi bi-calendar-week {{ $period === 'week' ? 'active' : '' }}" href="{{ route('dashboard', ['period' => 'week']) }}"> This week</a></li>
                    <li><a class="dropdown-item bi bi-calendar-month {{ $period === 'month' ? 'active' : '' }}" href="{{ route('dashboard', ['period' => 'month']) }}"> This month</a></li>
                    <li><a class="dropdown-item bi bi-calendar3 {{ $period === 'year' ? 'active' : '' }}" href="{{ route('dashboard', ['period' => 'year']) }}"> This year</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div>
                            <h6 class="card-title mb-2">Projects</h6>
                            <h2 class="mb-1 fw-bold">{{ $projectsCount }}</h2>
                            <p class="mb-0 text-muted small">Your current project total</p>
                        </div>
                        <div class="p-2 bg-primary bg-opacity-10 rounded-3">
                            <i class="bi bi-kanban fs-5 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div>
                            <h6 class="card-title mb-2">Team Invites</h6>
                            <h2 class="mb-1 fw-bold">{{ $teamInvitesCount }}</h2>
                            <p class="mb-0 text-muted small">Invitations sent to your team</p>
                        </div>
                        <div class="p-2 bg-success bg-opacity-10 rounded-3">
                            <i class="bi bi-people fs-5 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div>
                            <h6 class="card-title mb-2">Pending Items</h6>
                            <h2 class="mb-1 fw-bold">0</h2>
                            <p class="mb-0 text-muted small">Add your own workflow stats here</p>
                        </div>
                        <div class="p-2 bg-warning bg-opacity-10 rounded-3">
                            <i class="bi bi-hourglass-split fs-5 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div>
                            <h6 class="card-title mb-2">Documentation</h6>
                            <h2 class="mb-1 fw-bold">Ready</h2>
                            <p class="mb-0 text-muted small">Use these quick actions to add content</p>
                        </div>
                        <div class="p-2 bg-info bg-opacity-10 rounded-3">
                            <i class="bi bi-book fs-5 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Latest Projects</h5>
                    <a href="{{ route('projects.index') }}" class="btn btn-sm btn-link">View all</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recentProjects as $project)
                            <div class="list-group-item border-0">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h6 class="mb-1">{{ $project->title }}</h6>
                                        <p class="text-muted small mb-0">{{ Str::limit($project->description, 80) }}</p>
                                    </div>
                                    <span class="badge bg-primary">{{ $project->status }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="list-group-item border-0">
                                <p class="mb-0 text-muted">No projects yet. Create one using Quick Actions.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Latest Team Invites</h5>
                    <a href="{{ route('team.invites.index') }}" class="btn btn-sm btn-link">View all</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recentInvites as $invite)
                            <div class="list-group-item border-0">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h6 class="mb-1">{{ $invite->email }}</h6>
                                        <p class="text-muted small mb-0">{{ Str::limit($invite->message, 80) }}</p>
                                    </div>
                                    <span class="badge bg-success">{{ ucfirst($invite->status) }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="list-group-item border-0">
                                <p class="mb-0 text-muted">No team invites yet. Send one using Quick Actions.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <!-- Recent Activity -->
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Recent Activity</h5>
                        <a href="{{ route('dashboard.activity') }}" class="btn btn-sm btn-link">View All</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach(['success', 'danger', 'warning', 'info', 'primary'] as $color)
                            <div class="list-group-item border-0">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="p-2 bg-{{ $color }} bg-opacity-10 rounded-3">
                                            <i class="bi bi-bell fs-5 text-{{ $color }}"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h6 class="mb-0">New order placed</h6>
                                            <small class="text-muted">2 hours ago</small>
                                        </div>
                                        <p class="text-muted small mb-0">John Doe placed a new order worth $150</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('projects.create') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-plus-circle me-2"></i>New Project</span>
                            <i class="bi bi-chevron-right"></i>
                        </a>
                        <a href="{{ route('team.invite') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-people me-2"></i>Invite Team</span>
                            <i class="bi bi-chevron-right"></i>
                        </a>
                        <a href="{{ route('settings.profile') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-gear me-2"></i>Settings</span>
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>