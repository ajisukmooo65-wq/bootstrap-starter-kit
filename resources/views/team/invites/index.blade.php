<x-layouts.app>
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom">
            <div>
                <h3 class="fw-semibold">Team Invites</h3>
                <p class="text-muted mb-0">All invitations you've sent to team members.</p>
            </div>
            <a href="{{ route('team.invite') }}" class="btn btn-primary">Send Invite</a>
        </div>

        @if($teamInvites->isEmpty())
            <div class="alert alert-info">You haven't sent any team invites yet.</div>
        @else
            <div class="row g-3">
                @foreach($teamInvites as $invite)
                    <div class="col-12 col-lg-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between mb-3">
                                    <div>
                                        <h5 class="card-title mb-1">{{ $invite->email }}</h5>
                                        <p class="text-muted small mb-0">Sent {{ $invite->created_at->diffForHumans() }}</p>
                                    </div>
                                    <span class="badge bg-success">{{ ucfirst($invite->status) }}</span>
                                </div>
                                <p class="text-muted mb-0">{{ $invite->message ?: 'No message provided.' }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $teamInvites->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>
