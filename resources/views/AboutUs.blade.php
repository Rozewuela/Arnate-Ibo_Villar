@extends('layout')

@section('title', 'About Us')

@section('extra-css')
<link rel="stylesheet" href="{{ asset('css/AboutUs.css') }}">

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
    <div class="main-content container py-5">

        <!-- About Us Header -->
        <div class="about-section">
            <h1 class="about-title">About Us</h1>
            <p class="about-text">
                Welcome to our Student Meal Portal! Our platform is designed to help students easily browse meals, check nutritional information, and pre-order their favorites.
                We aim to create a convenient, healthy, and fun dining experience on campus.
            </p>
        </div>

        <!-- Our Story -->
        <div class="about-section">
            <h3 class="about-subtitle">Our Story</h3>
            <p class="about-text">
                Founded in 2024, our portal was created to simplify campus dining for students. We noticed the need for a digital solution where students could quickly see menu options, dietary information, and even reserve meals in advance to save time.
            </p>
        </div>

        <!-- Mission & Vision -->
        <div class="about-section">
            <h3 class="about-subtitle">Our Mission</h3>
            <p class="about-text">
                To provide a convenient and user-friendly way for students to access healthy meal options on campus.
            </p>

            <h3 class="about-subtitle mt-4">Our Vision</h3>
            <p class="about-text">
                To become the leading digital student meal platform in the country, promoting health, convenience, and satisfaction.
            </p>

            <h3 class="about-subtitle mt-4">Our Values</h3>
            <p class="about-text">
                <strong>Convenience:</strong> Making meal selection and ordering easy.<br>
                <strong>Health:</strong> Promoting nutritious choices.<br>
                <strong>Community:</strong> Supporting students and campus eateries.<br>
                <strong>Transparency:</strong> Clear menu info and pricing.
            </p>
        </div>

        <!-- Contact Information -->
        <div class="about-section">
            <h3 class="about-subtitle">Contact Us</h3>
            <div class="contact-item"><i class="fas fa-envelope"></i> support@studentmeals.com</div>
            <div class="contact-item"><i class="fas fa-phone"></i> +63 912 345 6789</div>
            <div class="contact-item"><i class="fas fa-map-marker-alt"></i> 123 Campus Drive, City, Country</div>
        </div>

    </div>
</div>

@endsection
