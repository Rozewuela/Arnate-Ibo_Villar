@extends('layout')

@section('title', ' Stall Add Menu')

@section('extra-css')
<link rel="stylesheet" href="{{ asset('css/StallAddMenu.css') }}">
@endsection

@section('content')

<div class="d-flex flex-column flex-md-row">

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar d-flex flex-column justify-content-between p-0">
        <!-- Mobile close button -->
        <div class="d-md-none p-2 border-bottom">
            <button id="sidebarClose" class="btn btn-sm btn-outline-secondary w-100">Close ×</button>
        </div>

        <!-- Sidebar links -->
        <div class="flex-grow-2">
            <a href="{{ route('stallhomepage') }}" class="hover-home d-flex align-items-center p-3">
                <i class="fas fa-home me-4"></i> Home
            </a>
            <a href="" class="hover-stalls d-flex align-items-center p-3">
                <i class="fas fa-store me-4"></i> Menu List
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
      <div class="container py-5">
        <h1 class="about-us-title mb-4">Add Menu</h1>
        

         <!-- Add Menu Form -->
        <form class="add-menu-form">
            <div class="row g-3" style="margin-top:50px;">
                <div class="col-md-6">
                    <input type="text" class="form-control custom-input" placeholder="Name">
                </div>
                <div class="col-md-6">
                    <input type="number" class="form-control custom-input" placeholder="Price">
                </div>
                <div class="col-md-6">
                    <input type="text" class="form-control custom-input" placeholder="Calorie Count">
                </div>
                <div class="col-md-6">
                    <input type="file" class="form-control custom-input" placeholder="Upload Image">
                </div>
                <div class="col-md-6">
                    <input type="text" class="form-control custom-input" placeholder="Type">
                </div>
            </div>

            <!-- Add Menu Button -->
            <div class="text-end mt-4">
                <button type="submit" class="btn btn-dark px-4 py-2 d-flex align-items-center">
                    <i class="fas fa-plus me-2"></i> Add Menu
                </button>
            </div>
        </form>
    </div>
    </div>
   

@endsection
