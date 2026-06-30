<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · Tanaman Kebun Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>
<body>
    <div class="d-flex app-shell">
        <div class="d-none d-lg-block" style="width:260px; flex-shrink:0;">
            @include('backend.layouts.sidebar')
        </div>

        <div class="flex-grow-1" style="min-width:0;">
            @include('backend.layouts.navbar')

            <main class="app-main">
                @if(session('success'))
                    <div class="alert alert-success border-0 rounded-4 shadow-sm d-flex align-items-center gap-2">
                        <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger border-0 rounded-4 shadow-sm d-flex align-items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}
                    </div>
                @endif

                @yield('content')

                @include('backend.layouts.footer')
            </main>
        </div>
    </div>
</body>
</html>
