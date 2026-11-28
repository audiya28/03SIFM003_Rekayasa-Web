<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="api-token" content="{{ session('api_token') }}">

    <title>@yield('title', 'Admin Dashboard')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('DataTables/DataTables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('toastr/toastr.min.css') }}">

    <script>
        const API_TOKEN = @json(session('api_token'));
    </script>

    <style>
        body {
            background-color: #f8f8f8;
        }

        .admin-sidebar {
            width: 250px;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 20px 0;
            background-color: #212529;
            color: #fff;
        }

        .admin-sidebar .nav-link {
            color: #adb5bd;
            padding: 10px 20px;
            font-weight: 500;
        }

        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            color: #fff;
            background-color: #0d6efd;
            border-radius: 4px;
            margin: 0 10px;
        }

        .admin-content {
            margin-left: 250px;
            padding: 30px;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }

            .admin-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <div class="admin-sidebar shadow">
        <h4 class="text-center fw-bold text-white pb-3 border-bottom border-secondary">
            Admin Panel
        </h4>

        <ul class="nav flex-column mt-3">
            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('admin.home') }}">
                    Home
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('admin.projects.index') }}">
                    Project
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('admin.users.index') }}">
                    Users
                </a>
            </li>
        </ul>
    </div>

    <div class="admin-content">

        <div class="d-flex justify-content-between align-items-center
                    pb-3 mb-4 border-bottom bg-white rounded shadow-sm p-3">

            <h3 class="fw-bold mb-0">Dashboard</h3>

            <span class="text-muted fw-semibold">Halo, {{ Auth::user()->name }}</span>
        </div>

        @yield('content')

    </div>

    <script src="{{ asset('DataTables/DataTables/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('DataTables/DataTables/datatables.min.js') }}"></script>
    <script src="{{ asset('toastr/toastr.min.js') }}"></script>
    @include('partials.toastr')

    @stack('scripts')

</body>
</html>
