@extends('layout')

@section('title', 'Student Homepage')

@section('extra-css')
<link rel="stylesheet" href="{{ asset('css/StudentHomepage.css') }}">
<style>
    /* Fixed Sidebar */
    #sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 220px;
        height: 100vh;
        background-color: #fff;
        z-index: 1000;
        overflow-y: auto; /* scroll if content exceeds height */
        box-shadow: 2px 0 5px rgba(0,0,0,0.1);
    }

    /* Main content spacing */
    .main-content {
        margin-left: 220px; /* same as sidebar width */
        padding: 1rem 2rem;
    }

    /* Adjust card image height */
    .card-img-top {
        height: 150px;
        object-fit: cover;
    }

    /* Custom Available button color */
    .btn-available {
        background-color: #524E4E;
        color: #fff;
    }

    /* Student Meal Nav alignment */
    .student-meal-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        align-items: center;
    }
    .student-meal-nav a {
        text-decoration: none;
    }
</style>
@endsection

@section('content')
<div class="d-flex">

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar d-flex flex-column justify-content-between p-0">

        <!-- Sidebar links -->
        <div class="flex-grow-2">
            <a href="{{route('student.home') }}" class="hover-home d-flex align-items-center p-3">
                <i class="fas fa-home me-4"></i> Home
            </a>
            <a href="{{ route('stall-list')}}" class="hover-stalls d-flex align-items-center p-3">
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

        <!-- Top row: Search + Welcome + Profile -->
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between mb-4 flex-wrap">

            <!-- Search Box -->
            <form class="d-flex mb-2 mb-md-0" role="search">
                <input class="form-control me-2" type="search" placeholder="Search..." aria-label="Search">
                <button class="btn btn-search" type="submit">Search</button>
            </form>

            <!-- Welcome Text + User Image -->
            <div class="d-flex align-items-center ms-auto">
                <span class="me-3 fw-medium">Welcome, {{ $userName ?? 'Student' }}!</span>
                <img src="{{ asset('images/user.jpg') }}" alt="User Image" class="rounded-circle" style="width:40px; height:40px; object-fit:cover;">
            </div>

        </div>

        <!-- Student Meal Navigation -->
        <div class="student-meal-nav d-flex flex-wrap align-items-center mb-4">
            <a href="#" class="me-3">Student Meal</a>
            <a href="#" class="me-3">Breakfast</a>
            <a href="#" class="me-3">Lunch</a>
            <a href="#" class="me-3">Snacks</a>
            <a href="#" class="me-3">Drinks</a>
            <a href="#">Solo Meal</a>
            <button class="btn btn-primary ms-auto">Pre-Order</button>
        </div>

        <!-- Food Section -->
        <div class="food-section row g-4">
            <!-- Example Food Items -->
            @php
            $foods = [
                ['name'=>'Adobong Manok','price'=>'₱120','img'=>'adobo.jpg','ratings'=>'★★★★☆','calories'=>'350 kcal'],
                ['name'=>'Caldereta','price'=>'₱80','img'=>'caldereta.jpg','ratings'=>'★★★★☆','calories'=>'180 kcal'],
                ['name'=>'Rice','price'=>'₱80','img'=>'rice.jpg','ratings'=>'★★★★☆','calories'=>'180 kcal'],
                ['name'=>'Fried Chicken','price'=>'₱80','img'=>'chicken.jpg','ratings'=>'★★★★☆','calories'=>'180 kcal'],
                ['name'=>'Spaghetti','price'=>'₱80','img'=>'pasta.jpg','ratings'=>'★★★★☆','calories'=>'180 kcal'],
                ['name'=>"Sago't Gulaman",'price'=>'₱10','img'=>'palamig.jpg','ratings'=>'★★★★☆','calories'=>'50 kcal'],
            ];
            @endphp

            @foreach($foods as $food)
            <div class="col-12 col-sm-6 col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('images/'.$food['img']) }}" class="card-img-top" alt="{{ $food['name'] }}">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title mb-0">{{ $food['name'] }}</h5>
                            <span class="text-muted">{{ $food['price'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><strong>Ratings:</strong> {{ $food['ratings'] }}</span>
                            <span><strong>Calories:</strong> {{ $food['calories'] }}</span>
                        </div>
                        <button class="btn btn-available mt-auto">Available</button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</div>
@endsection
