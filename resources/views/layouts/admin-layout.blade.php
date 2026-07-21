<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Admin Dashboard')</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

    <!-- Custom Styling -->
    <style>
        body {
            background-color: #f8f9fa;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            border-radius: 10px;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
        }
        .sidebar h4 {
            padding: 15px;
            font-weight: bold;
            color: #0d6efd;
        }
        .sidebar .nav-link {
            color: #333;
            font-size: 16px;
            padding: 12px 15px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #0d6efd;
            color: #fff !important;
        }
        .logout-btn {
            width: 100%;
            border-radius: 6px;
            font-weight: bold;
        }
        .content-wrapper {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 bg-light sidebar">
                <nav class="d-flex flex-column h-100 p-3">
                    <h4>Restaurant Admin</h4>
                    <ul class="nav flex-column mb-auto">
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}"
                               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                📊 Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('categories.index') }}"
                               class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                                📂 Categories
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('meals.index') }}"
                               class="nav-link {{ request()->routeIs('meals.*') ? 'active' : '' }}">
                                🍴 Meals
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/"
                               class="nav-link custom-hover ">
                                🏡 View Website
                            </a>
                        </li>
                    </ul>
                    <form action="{{ route('logout') }}" method="post" class="mt-auto">
                        @csrf
                        <button type="submit" class="btn btn-danger logout-btn">🚪Logout</button>
                    </form>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 py-4">
                <div class="content-wrapper">
                    @yield('content')
                </div>
            </div>

        </div><!-- row -->
    </div><!-- container-fluid -->

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
