<x-layouts.app>
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom">
            <div>
                <h3 class="fw-semibold">Recent Activity</h3>
                <p class="text-muted mb-0">All recent project and invite activity for your account.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Back to Dashboard</a>
        </div>

        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0">
                        <h5 class="mb-0">Project Activity</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @forelse($projects as $project)
                                <div class="list-group-item border-0">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <h6 class="mb-1">{{ $project->title }}</h6>
                                            <p class="text-muted small mb-0">{{ $project->created_at->diffForHumans() }}</p>
                                        </div>
                                        <span class="badge bg-primary">{{ ucfirst($project->status) }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="list-group-item border-0">
                                    <p class="mb-0 text-muted">No project activity yet.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0">
                        <h5 class="mb-0">Invite Activity</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @forelse($teamInvites as $invite)
                                <div class="list-group-item border-0">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <h6 class="mb-1">{{ $invite->email }}</h6>
                                            <p class="text-muted small mb-0">{{ $invite->created_at->diffForHumans() }}</p>
                                        </div>
                                        <span class="badge bg-success">{{ ucfirst($invite->status) }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="list-group-item border-0">
                                    <p class="mb-0 text-muted">No invite activity yet.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
