<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
        }

        .sidebar {
            width: 240px;
            background-color: #343a40;
        }

        .sidebar .nav-link {
            color: #ddd;
        }

        .sidebar .nav-link.active {
            background-color: #495057;
            color: #fff;
        }

        .content-wrapper {
            flex: 1;
            background: #f8f9fa;
        }
    </style>

    @stack('styles')
</head>

<body>

<!-- Sidebar -->
<nav class="sidebar d-flex flex-column p-3">
    <h4 class="text-white mb-4">Admin</h4>

    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="{{ route('admin.home') }}" class="nav-link {{ request()->is('admin') ? 'active' : '' }}">
                Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('admin.articles') }}" class="nav-link {{ request()->is('admin/articles*') ? 'active' : '' }}">
                Articles
            </a>
        </li>
        <li>
            <a href="/admin/settings" class="nav-link {{ request()->is('admin/settings') ? 'active' : '' }}">
                Settings
            </a>
        </li>
    </ul>
</nav>

<!-- Main Content -->
<div class="content-wrapper">

    <!-- Top Navbar -->
    <nav class="navbar navbar-light bg-white shadow-sm p-3">
        <span class="navbar-brand mb-0 h5">Admin Panel</span>

        <div>
            <span class="me-3">Hello, Admin</span>
            <a href="/logout" class="btn btn-sm btn-outline-danger">Logout</a>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="p-4">
        <div class="container mt-3 mb-3">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>There were some problems with your input:</strong>
                    <ul class="mt-2 mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
        </div>

        @yield('content')
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
</body>
</html>