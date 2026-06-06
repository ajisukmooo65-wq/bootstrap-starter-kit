<x-layouts.app>
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom">
            <div>
                <h3 class="fw-semibold">Invite Team</h3>
                <p class="text-muted mb-0">Send an invitation email and review past invites from the list.</p>
            </div>
            <a href="{{ route('team.invites.index') }}" class="btn btn-outline-secondary">View Invites</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3">Invite your team</h5>
                <form method="POST" action="{{ route('team.invite.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label" for="email">Team Member Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="message">Message</label>
                        <textarea id="message" name="message"
                            class="form-control @error('message') is-invalid @enderror" rows="4">{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Send Invite</button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
