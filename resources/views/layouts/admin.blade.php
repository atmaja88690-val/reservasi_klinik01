<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Clinic Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body { margin: 0; }
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: 250px;
            height: 100vh;
            background-color: #212529;
            color: #fff;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 100;
        }
        .sidebar .brand {
            padding: 1.25rem 1rem;
            font-size: 1.2rem;
            font-weight: 700;
            border-bottom: 1px solid #444;
        }
        .sidebar .nav-link {
            color: #adb5bd;
            padding: .5rem 1rem;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background-color: #343a40;
            border-radius: .25rem;
        }
        .sidebar .admin-info {
            padding: 1rem;
            border-top: 1px solid #444;
            margin-top: auto;
            font-size: .85rem;
        }
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            background-color: #f8f9fa;
        }
        .topbar {
            background-color: #fff;
            padding: .75rem 1.5rem;
            border-bottom: 1px solid #dee2e6;
            font-size: 1.1rem;
            font-weight: 600;
        }
        .content-area {
            padding: 1.5rem;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand">Clinic Admin</div>
    <nav class="nav flex-column mt-2 px-2">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
           href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}"
           href="{{ route('admin.appointments.index') }}">Appointment</a>
        <a class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}"
           href="{{ route('admin.services.index') }}">Service</a>
        <a class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}"
           href="{{ route('admin.banners.index') }}">Banner</a>
        <a class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}"
           href="{{ route('admin.messages.index') }}">Pesan</a>
        <a class="nav-link {{ request()->routeIs('admin.chat-responses.*') ? 'active' : '' }}"
           href="{{ route('admin.chat-responses.index') }}">Chat Response</a>
        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
           href="{{ route('admin.users.index') }}">User</a>
        <a class="nav-link {{ request()->routeIs('admin.chat.*') ? 'active' : '' }}"
           href="{{ route('admin.chat.index') }}">Chat Pasien</a>
    </nav>
    <div class="admin-info">
        <div class="fw-semibold">{{ session('admin_user.name') }}</div>
        <div class="text-muted">{{ session('admin_user.email') }}</div>
        <form method="POST" action="{{ route('admin.logout') }}" class="mt-2">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light w-100">Logout</button>
        </form>
    </div>
</div>

<div class="main-content">
    <div class="topbar">@yield('title')</div>
    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
