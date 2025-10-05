```blade
@extends('layout')

@section('title', 'Stall List')

@section('extra-css')
<link rel="stylesheet" href="{{ asset('css/StallsList.css') }}">
<style>
    /* Make sidebar fixed */
    #sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh; /* full height */
        width: 250px; /* adjust width as needed */
        background: #fff; /* keep sidebar visible */
        border-right: 1px solid #ddd;
        overflow-y: auto; /* scroll inside sidebar if content is long */
        z-index: 1000;
    }

    /* Push main content to the right of sidebar */
    .main-content {
        margin-left: 250px; /* same as sidebar width */
        padding: 20px;
        flex-grow: 1;
    }
</style>
@endsection

@section('content')
<div class="d-flex">

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar d-flex flex-column justify-content-between p-0">
        <!-- Mobile close button -->
        <div class="d-md-none p-2 border-bottom">
            <button id="sidebarClose" class="btn btn-sm btn-outline-secondary w-100">Close ×</button>
        </div>

        <!-- Sidebar links -->
        <div class="flex-grow-2">
            <a href="{{ route('student.home') }}" class="hover-home d-flex align-items-center p-3">
                <i class="fas fa-home me-4"></i> Home
            </a>
            <a href="{{ route('stall-list') }}" class="hover-stalls d-flex align-items-center p-3">
                <i class="fas fa-store me-4"></i> Stalls
            </a>
            <a href="{{ route('about-us') }}" class="hover-about d-flex align-items-center p-3">
                <i class="fas fa-info-circle me-4"></i> About Us
            </a>
        </div>

        <!-- Logout -->
        <form method="POST" action="">
            @csrf
            <button type="submit" class="hover-logout w-100 d-flex align-items-center p-3 border-0 text-start bg-white">
                <i class="fas fa-sign-out-alt me-4"></i> Logout
            </button>
        </form>
    </aside>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Mobile toggle button -->
        <button id="sidebarToggle" class="btn btn-outline-secondary d-md-none mb-3">☰ Menu</button>

        <!-- Top row: Search + Welcome + Profile -->
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between mb-4 flex-wrap">

            <!-- Search Box (left) -->
            <form class="d-flex mb-2 mb-md-0" role="search">
                <input class="form-control me-2" type="search" placeholder="Search..." aria-label="Search">
                <button class="btn btn-search" type="submit">Search</button>
            </form>

            <!-- Welcome Text + User Image (right, edge-aligned) -->
            <div class="d-flex align-items-center ms-auto">
                <span class="me-3 fw-medium">Welcome, {{ $userName ?? 'Student' }}!</span>
                <img src="{{ asset('images/user.jpg') }}" alt="User Image" class="rounded-circle" style="width:40px; height:40px; object-fit:cover;">
            </div>

        </div>

        <div class="container">
            <p class="stall-text">Choose your favorite stall and have a great meal</p>
        </div>

        <!-- Stall Section -->
        <div class="stall-section row g-4">

        <!-- Stall 1 -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-4">
            <a href="{{ route('stall-info') }}" class="stall-link text-decoration-none text-dark">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('images/weekend-fest.jpg') }}" class="card-img-top" alt="Weekend Fest">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold fst-italic">WEEKEND FEST</h5>
                    </div>
                </div>
            </a>
        </div>

        <!-- Stall 2 -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-4">
            <a href="{{ route('stall-info') }}" class="stall-link text-decoration-none text-dark">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('images/asian-noodle.jpg') }}" class="card-img-top" alt="Asian Noodle Corner">
                    <div class="card-body text-center">
                        <h5 class="card-title">ASIAN NOODLE CORNER</h5>
                    </div>
                </div>
            </a>
        </div>

        <!-- Stall 3 -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-4">
            <a href="{{ route('stall-info') }}" class="stall-link text-decoration-none text-dark">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('images/harmony-plates.jpg') }}" class="card-img-top" alt="Harmony Plates">
                    <div class="card-body text-center">
                        <h5 class="card-title" style="font-family: 'Times New Roman', serif;">HARMONY PLATES</h5>
                    </div>
                </div>
            </a>
        </div>

        <!-- Stall 4 -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-4">
            <a href="{{ route('stall-info') }}" class="stall-link text-decoration-none text-dark">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('images/dining-delight.jpg') }}" class="card-img-top" alt="Dining Delight">
                    <div class="card-body text-center">
                        <h5 class="card-title">DINING DELIGHT</h5>
                    </div>
                </div>
            </a>
        </div>

        <!-- Stall 5 -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-4">
            <a href="{{ route('stall-info') }}" class="stall-link text-decoration-none text-dark">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('images/tasty-trends.jpg') }}" class="card-img-top" alt="Tasty Trends">
                    <div class="card-body text-center">
                        <h5 class="card-title" style="font-family: 'Times New Roman', serif;">TASTY TRENDS</h5>
                    </div>
                </div>
            </a>
        </div>

        <!-- Stall 6 -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-4">
            <a href="{{ route('stall-info') }}" class="stall-link text-decoration-none text-dark">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('images/savor-street.jpg') }}" class="card-img-top" alt="Savor Street">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold">SAVOR STREET</h5>
                    </div>
                </div>
            </a>
        </div>

        </div>
    </div>
</div>

<!-- Sidebar toggle script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebarToggle');
    const closeBtn = document.getElementById('sidebarClose');

    toggle?.addEventListener('click', () => sidebar.classList.add('active'));
    closeBtn?.addEventListener('click', () => sidebar.classList.remove('active'));
});
</script>
@endsection
```
