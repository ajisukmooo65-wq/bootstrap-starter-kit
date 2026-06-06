<x-layouts.app>
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom">
            <div>
                <h3 class="fw-semibold">Projects</h3>
                <p class="text-muted mb-0">All projects you have created.</p>
            </div>
            <a href="{{ route('projects.create') }}" class="btn btn-primary">New Project</a>
        </div>

        @if($projects->isEmpty())
            <div class="alert alert-info">You haven't created any projects yet.</div>
        @else
            <div class="row g-3">
                @foreach($projects as $project)
                    <div class="col-12 col-lg-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between mb-3">
                                    <div>
                                        <h5 class="card-title mb-1">{{ $project->title }}</h5>
                                        <p class="text-muted small mb-0">Created {{ $project->created_at->diffForHumans() }}</p>
                                    </div>
                                    <span class="badge bg-primary">{{ ucfirst($project->status) }}</span>
                                </div>
                                <p class="text-muted mb-0">{{ $project->description ?: 'No description provided.' }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $projects->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>
