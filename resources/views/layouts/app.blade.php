<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Production & Quality Monitoring')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --orange: #f58220;
            --orange-dark: #dc6b10;
            --ink: #263445;
            --muted: #7b8794;
            --line: #e9edf2;
            --canvas: #f5f7fa;
        }

        * {
            font-family: Inter, system-ui, sans-serif;
        }

        body {
            background: var(--canvas);
            color: var(--ink);
            font-size: 13px;
            margin: 0;
        }

        /* BRAND */

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: var(--ink);
            min-width: 250px;
        }

        .brand-mark {
            width: 39px;
            height: 39px;
            border-radius: 10px;
            background: var(--orange);
            color: white;
            display: grid;
            place-items: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .brand strong {
            font-size: 12px;
            line-height: 1.3;
            font-weight: 800;
        }

        .brand small {
            color: var(--muted);
            font-size: 10px;
        }

        /* TOP NAVBAR */

        .main-navbar {
            background: #fff;
            border-bottom: 1px solid var(--line);
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .navbar-main {
            min-height: 75px;
            padding: 12px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 5px;
            flex: 1;
            margin-left: 25px;
        }

        .nav-menu .nav-link {
            color: #667382;
            font-weight: 600;
            font-size: 12px;
            padding: 10px 13px;
            border-radius: 8px;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 7px;
            transition: .2s;
        }

        .nav-menu .nav-link i {
            font-size: 15px;
        }

        .nav-menu .nav-link:hover {
            background: #fff5ec;
            color: var(--orange-dark);
        }

        .nav-menu .nav-link.active {
            background: #fff0e3;
            color: var(--orange-dark);
            font-weight: 700;
        }

        /* DROPDOWN MENU */

        .nav-menu .dropdown-menu {
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 7px;
            min-width: 210px;
            box-shadow: 0 8px 25px rgba(28, 45, 64, .08);
        }

        .nav-menu .dropdown-item {
            padding: 9px 11px;
            font-size: 12px;
            font-weight: 500;
            border-radius: 6px;
        }

        .nav-menu .dropdown-item:hover,
        .nav-menu .dropdown-item.active {
            background: #fff0e3;
            color: var(--orange-dark);
        }

        /* USER PROFILE */

        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #fff0e3;
            color: #c76513;
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .profile-button {
            border: 1px solid var(--line);
            background: white;
            border-radius: 9px;
            padding: 6px 10px;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .profile-button:hover {
            background: #fafafa;
        }

        /* PAGE CONTENT */

        .page-info {
            background: #fff;
            border-bottom: 1px solid var(--line);
            padding: 13px 30px;
        }

        .page-info-title {
            font-size: 12px;
            font-weight: 700;
        }

        .page-info-subtitle {
            color: var(--muted);
            font-size: 11px;
            margin-top: 3px;
        }

        .content {
            padding: 28px 30px;
            max-width: 1700px;
            margin: auto;
            min-height: calc(100vh - 155px);
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 22px;
        }

        .page-heading h1 {
            font-size: 22px;
            font-weight: 800;
            margin: 0 0 5px;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
        }

        /* CARDS */

        .card {
            border: 1px solid var(--line);
            border-radius: 13px;
            box-shadow: 0 2px 10px rgba(28, 45, 64, .025);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid var(--line);
            padding: 15px 18px;
            border-radius: 13px 13px 0 0 !important;
            font-weight: 700;
        }

        .card-body {
            padding: 18px;
        }

        /* BUTTONS */

        .btn {
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            padding: 9px 13px;
        }

        .btn-primary {
            background: var(--orange);
            border-color: var(--orange);
        }

        .btn-primary:hover {
            background: var(--orange-dark);
            border-color: var(--orange-dark);
        }

        .btn-outline-primary {
            color: var(--orange-dark);
            border-color: #f5c59e;
        }

        .btn-outline-primary:hover {
            background: var(--orange);
            border-color: var(--orange);
            color: white;
        }

        /* FORMS */

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: #526071;
        }

        .form-control,
        .form-select {
            border-color: #dfe5eb;
            border-radius: 8px;
            min-height: 39px;
            font-size: 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #f5a45e;
            box-shadow: 0 0 0 .2rem rgba(245, 130, 32, .12);
        }

        /* TABLE */

        .table {
            font-size: 12px;
            margin: 0;
        }

        .table thead th {
            background: #f8fafc;
            color: #647181;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .5px;
            font-weight: 800;
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
            padding: 12px;
        }

        .table tbody td {
            padding: 12px;
            vertical-align: middle;
            border-color: #eef1f4;
        }

        .table-hover tbody tr:hover {
            background: #fffaf6;
        }

        /* STATISTICS */

        .stat-card {
            padding: 18px;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
        }

        .stat-label {
            color: var(--muted);
            font-weight: 600;
            font-size: 11px;
        }

        .stat-value {
            font-size: 25px;
            font-weight: 800;
            margin-top: 7px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            background: #fff1e5;
            color: var(--orange);
            display: grid;
            place-items: center;
            font-size: 20px;
        }

        .badge-soft {
            background: #fff0e3;
            color: #c76513;
            padding: 6px 9px;
            border-radius: 20px;
            font-weight: 700;
        }

        .muted {
            color: var(--muted);
        }

        /* MOBILE */

        @media(max-width: 1199px) {
            .navbar-main {
                padding: 12px 18px;
            }

            .brand {
                min-width: auto;
            }

            .nav-menu {
                margin-left: 10px;
            }

            .nav-menu .nav-link {
                padding: 9px;
                font-size: 11px;
            }
        }

        @media(max-width: 991px) {
            .navbar-main {
                flex-wrap: wrap;
                padding: 12px 16px;
            }

            .navbar-top {
                width: 100%;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .nav-menu {
                display: none;
                width: 100%;
                flex: none;
                margin: 10px 0 0;
                flex-direction: column;
                align-items: stretch;
                border-top: 1px solid var(--line);
                padding-top: 10px;
            }

            .nav-menu.show {
                display: flex;
            }

            .nav-menu .nav-link {
                padding: 11px 13px;
                font-size: 12px;
            }

            .nav-menu .dropdown-menu {
                position: static !important;
                transform: none !important;
                width: 100%;
                box-shadow: none;
                border: none;
                background: #fafafa;
                margin-top: 5px;
            }

            .content {
                padding: 22px 16px;
            }

            .page-info {
                padding: 12px 16px;
            }
        }

        @media(max-width: 575px) {
            .brand strong {
                font-size: 10px;
            }

            .content {
                padding: 18px 12px;
            }

            .page-heading {
                flex-direction: column;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    @auth

    <!-- TOP NAVBAR -->

    <header class="main-navbar">

        <div class="navbar-main">

            <!-- BRAND + MOBILE BUTTON -->

            <div class="navbar-top">

                <a href="{{ route('dashboard') }}" class="brand">

                    <div class="brand-mark">
                        <i class="bi bi-activity"></i>
                    </div>

                    <div>
                        <strong>
                            PRODUCTION &<br>
                            QUALITY MONITORING
                        </strong>
                        <br>
                        <small>Management System</small>
                    </div>

                </a>

                <button class="btn btn-light d-lg-none"
                    type="button"
                    id="navbarToggle">
                    <i class="bi bi-list fs-5"></i>
                </button>

            </div>


            <!-- NAVIGATION MENU -->

            <nav class="nav-menu" id="navMenu">

                {{-- DASHBOARD --}}
                @if(auth()->user()->role !== 'Admin')
                <a href="{{ route('dashboard') }}"
                    class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i>
                    Dashboard
                </a>
                @endif


                {{-- PRODUCTION --}}
                @if(in_array(auth()->user()->role, [
                'Super Admin', 'Admin', 'Manager', 'Leader Production'
                ]))
                <a href="{{ route('productions.index') }}"
                    class="nav-link {{ request()->routeIs('productions.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    Production
                </a>
                @endif


                {{-- LQC --}}
                @if(in_array(auth()->user()->role, [
                'Super Admin', 'Admin', 'Manager', 'Leader LQC'
                ]))
                <a href="{{ route('lqc.index') }}"
                    class="nav-link {{ request()->routeIs('lqc.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i>
                    LQC Inspection
                </a>
                @endif


                {{-- QCA --}}
                @if(in_array(auth()->user()->role, [
                'Super Admin', 'Admin', 'Manager', 'Leader QCA'
                ]))
                <a href="{{ route('qca.index') }}"
                    class="nav-link {{ request()->routeIs('qca.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-check"></i>
                    QCA Inspection
                </a>
                @endif


                {{-- MASTER DATA --}}
                @if(in_array(auth()->user()->role, ['Super Admin', 'Admin']))

                <div class="dropdown">

                    <button type="button"
                        class="nav-link border-0 bg-transparent dropdown-toggle
                    {{ request()->routeIs('master.*') ? 'active' : '' }}"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">

                        <i class="bi bi-database"></i>
                        Master Data

                    </button>

                    <ul class="dropdown-menu">

                        <li>
                            <a class="dropdown-item {{ request()->routeIs('master.lines.*') ? 'active' : '' }}"
                                href="{{ route('master.lines.index') }}">
                                <i class="bi bi-diagram-3 me-2"></i>Lines
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item {{ request()->routeIs('master.models.*') ? 'active' : '' }}"
                                href="{{ route('master.models.index') }}">
                                <i class="bi bi-box me-2"></i>Models
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item {{ request()->routeIs('master.series.*') ? 'active' : '' }}"
                                href="{{ route('master.series.index') }}">
                                <i class="bi bi-collection me-2"></i>Series
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item {{ request()->routeIs('master.shifts.*') ? 'active' : '' }}"
                                href="{{ route('master.shifts.index') }}">
                                <i class="bi bi-clock me-2"></i>Shifts
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item {{ request()->routeIs('master.areas.*') ? 'active' : '' }}"
                                href="{{ route('master.areas.index') }}">
                                <i class="bi bi-geo-alt me-2"></i>Areas
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item {{ request()->routeIs('master.stations.*') ? 'active' : '' }}"
                                href="{{ route('master.stations.index') }}">
                                <i class="bi bi-gear me-2"></i>Stations
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item {{ request()->routeIs('master.categories.*') ? 'active' : '' }}"
                                href="{{ route('master.categories.index') }}">
                                <i class="bi bi-tags me-2"></i>Categories
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item {{ request()->routeIs('master.criterias.*') ? 'active' : '' }}"
                                href="{{ route('master.criterias.index') }}">
                                <i class="bi bi-list-check me-2"></i>Criteria
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item {{ request()->routeIs('master.ng-descriptions.*') ? 'active' : '' }}"
                                href="{{ route('master.ng-descriptions.index') }}">
                                <i class="bi bi-exclamation-circle me-2"></i>NG Descriptions
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item {{ request()->routeIs('master.inspection-types.*') ? 'active' : '' }}"
                                href="{{ route('master.inspection-types.index') }}">
                                <i class="bi bi-clipboard-data me-2"></i>Inspection Types
                            </a>
                        </li>

                    </ul>
                </div>


                {{-- USER MANAGEMENT --}}
                <a href="{{ route('users.index') }}"
                    class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    Users
                </a>

                @endif

            </nav>


            <!-- PROFILE DROPDOWN -->

            <div class="dropdown">

                <button class="profile-button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">

                    <span class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>

                    <span class="text-start d-none d-sm-block">

                        <b style="font-size:11px;">
                            {{ auth()->user()->name }}
                        </b>

                        <br>

                        <small class="muted">
                            {{ auth()->user()->role }}
                        </small>

                    </span>

                    <i class="bi bi-chevron-down small"></i>

                </button>


                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">

                    <li>
                        <a class="dropdown-item small py-2"
                            href="{{ route('profile.edit') }}">

                            <i class="bi bi-person me-2"></i>
                            My Profile

                        </a>
                    </li>

                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                class="dropdown-item small text-danger py-2">

                                <i class="bi bi-box-arrow-right me-2"></i>
                                Logout

                            </button>

                        </form>

                    </li>

                </ul>

            </div>

        </div>

    </header>


    <!-- PAGE INFORMATION -->

    <div class="page-info">

        <div class="page-info-title">
            @yield('top-title', 'Production & Quality Monitoring')
        </div>

        <div class="page-info-subtitle">
            Monitoring produksi dan kualitas
        </div>

    </div>

    @endauth


    <!-- MAIN CONTENT -->

    <main class="content">

        @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>

        @endif


        @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}

            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>

        @endif


        @if($errors->any())

        <div class="alert alert-danger">

            <b>Periksa kembali input:</b>

            <ul class="mb-0 mt-1">

                @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

        @endif


        @yield('content')

    </main>


    <!-- FOOTER -->

    @auth

    <footer class="text-center py-3 muted border-top bg-white"
        style="font-size:10px;">

        © {{ date('Y') }} Production & Quality Monitoring
        <br>
        Management System

    </footer>

    @endauth


    <!-- JAVASCRIPT -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Responsive Navbar

        document.getElementById('navbarToggle')?.addEventListener('click', function() {

            document.getElementById('navMenu')?.classList.toggle('show');

        });
    </script>

    @stack('scripts')

</body>

</html>