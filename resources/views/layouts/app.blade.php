
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Parking Management System')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background-color: #f0f5f2;
            color: #518076;
            min-height: 100vh;
        }

        .navbar {
            background-color: #164E63;
        }

        .navbar-brand {
            color: #FFFFFF;
            font-weight: 600;
        }

        .navbar-brand:hover {
            color: #D5E9DF;
        }

        .page-title {
            color: #164E63;
            font-weight: 700;
        }

        .dashboard-card {
            border: none;
            border-radius: 12px;
            height: 100%;
        }

        .card-capacity {
            background-color: #f5f5dd;
        }

        .card-occupied {
            background-color: #E8EFF5;
        }

        .card-available {
            background-color: #D2E9DD;
        }

        .dashboard-card h3 {
            color: #164E63;
            font-weight: 700;
        }

        .card-unavailable {
            background-color: #F3E5DA;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <div class="d-flex align-items-center">
                <a class="navbar-brand me-5" href="{{ route('dashboard') }}">
                    Parking Management
                </a>

                <div class="d-flex align-items-center gap-4">
                    <a href="{{ route('sessions.index') }}"
                        class="text-white text-decoration-none">
                        Sessions
                    </a>

                    <a href="{{ route('pricing-rules.index') }}"
                        class="text-white text-decoration-none">
                        Pricing
                    </a>

                    @if (auth()->user()->role === 'Admin')
                        <a href="{{ route('staff.index') }}"
                            class="text-white text-decoration-none">
                            Staff
                        </a>
                    @endif
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="text-white">
                    {{ auth()->user()->name }} ({{ auth()->user()->role }})
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>

</body>
</html>
