<x-layouts.app>
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom">
            <div>
                <h3 class="fw-semibold">Share Dashboard</h3>
                <p class="text-muted mb-0">Copy the dashboard link to share with your team.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Back to Dashboard</a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="mb-3">
                    <label for="dashboardLink" class="form-label">Dashboard Link</label>
                    <div class="input-group">
                        <input id="dashboardLink" type="text" class="form-control" readonly value="{{ route('dashboard') }}">
                        <button id="copyDashboardLink" class="btn btn-primary" type="button">Copy</button>
                    </div>
                </div>
                <p class="text-muted small mb-0">Paste this link in chat or email to share access with other authorized users.</p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const button = document.getElementById('copyDashboardLink');
            const input = document.getElementById('dashboardLink');

            button?.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(input.value);
                    button.textContent = 'Copied!';
                    setTimeout(() => {
                        button.textContent = 'Copy';
                    }, 1500);
                } catch (error) {
                    console.error(error);
                }
            });
        });
    </script>
</x-layouts.app>
