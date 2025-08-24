<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            padding-top: 56px;
            background-color: #f8f9fa;
        }
        .sidebar {
            height: 100vh;
            position: fixed;
            top: 56px;
            left: 0;
            width: 220px;
            background-color: #343a40;
            padding-top: 1rem;
        }
        .sidebar a {
            color: #fff;
            display: block;
            padding: 0.75rem 1.25rem;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .main-content {
            margin-left: 220px;
            padding: 2rem;
        }
        /* Add to admin layout's styles */
        @media (max-width: 768px) {
            .sidebar {
                width: 60px;
                overflow: hidden;
            }
            .sidebar a span {
                display: none;
            }
            .sidebar a i {
                font-size: 1.2rem;
            }
            .main-content {
                margin-left: 60px;
            }
        }
        
    </style>
</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Admin Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                         <form action="{{ route('logout') }}" method="POST">
                         @csrf
                        <button type="submit" class="btn btn-primary ml-lg-3">Logout</button>
        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Sidebar --}}
    <div class="sidebar">
        <a href="/home"><i class="bi bi-house"></i> Dashboard</a>
        <a href="/doctors"class="{{ request()->is('doctors*') ? 'active' : '' }}"><i class="bi bi-person-lines-fill"></i> Doctors</a>
        <a href="/patients"><i class="bi bi-people"></i> Patients</a>
        <a href="/appointments"><i class="bi bi-calendar-check"></i> Appointments</a>
        <a href="/posts"><i class="bi bi-newspaper"></i> Posts</a>
        <a href="/site" target="_blank"><i class="bi bi-globe2"></i> View Site</a>
    </div>

    {{-- Content --}}
    <div class="main-content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
