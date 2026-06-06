<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="{{ data_get(app('settings'), 'theme', 'light') }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>
    <script>
        (function() {
            const theme = @json(data_get(app('settings'), 'theme', 'light'));
            const resolvedTheme = theme === 'system'
                ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
                : theme;
            document.documentElement.dataset.bsTheme = resolvedTheme;

            if (theme === 'system') {
                window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
                    document.documentElement.dataset.bsTheme = e.matches ? 'dark' : 'light';
                });
            }
        })();
    </script>

    <!-- Scripts -->
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>

<body>
    <div class="min-vh-100 d-flex align-items-center py-4 bg-body-tertiary">
        <main class="w-100">
            @if (isset($status))
                <div class="container mb-4">
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="alert alert-success">
                                {{ $status }}
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>

</html>