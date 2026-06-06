<x-layouts.app>
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom">
            <div>
                <h3 class="fw-semibold">New Project</h3>
                <p class="text-muted mb-0">Create a project and return to the project list when ready.</p>
            </div>
            <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">View Projects</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3">Create a new project</h5>
                <form method="POST" action="{{ route('projects.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label" for="title">Project Title</label>
                        <input id="title" type="text" name="title" value="{{ old('title') }}"
                            class="form-control @error('title') is-invalid @enderror" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="description">Description</label>
                        <textarea id="description" name="description"
                            class="form-control @error('description') is-invalid @enderror" rows="5">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Create Project</button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
