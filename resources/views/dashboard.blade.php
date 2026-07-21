@extends('layouts.admin-layout')

@section('title', 'Dashboard')

@section('content')
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-flex justify-content-between align-items-center mb-4 text-center">
            <h1 class="h3 fw-bold text-primary text-center">Welcome to Admin Dashboard </h1>
        </div>

        <!-- Quick Stats Section -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-3 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="me-3 text-primary fs-3">📂</div>
                        <div>
                            <h5 class="card-title mb-1">Categories</h5>
                            <p class="mb-0 text-muted">{{ $categoriesCount ?? 0 }} Total</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-3 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="me-3 text-success fs-3">🍴</div>
                        <div>
                            <h5 class="card-title mb-1">Meals</h5>
                            <p class="mb-0 text-muted">{{ $mealsCount ?? 0 }} Available</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-3 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="me-3 text-danger fs-3">👥</div>
                        <div>
                            <h5 class="card-title mb-1">ِAdmins</h5>
                            <p class="mb-0 text-muted">{{ $usersCount ?? 0 }} Registered</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Announcements / Info Section -->
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body">
                <h5 class="card-title">📢 Announcements</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">✔ System running smoothly</li>
                    <li class="list-group-item">✔ New category added yesterday</li>
                    <li class="list-group-item">✔ Don’t forget to review meal updates</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
