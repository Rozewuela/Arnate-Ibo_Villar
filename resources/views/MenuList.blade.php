@extends('layout')

@section('title', 'Menu List')

@section('extra-css')
<link rel="stylesheet" href="{{ asset('css/MenuList.css') }}">
<style>
    /* Fix Sidebar */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh; /* full height */
        width: 250px;  /* fixed width */
        background: #fff; 
        border-right: 1px solid #ddd;
        overflow-y: auto; /* scroll if content too long */
        z-index: 1000;
    }

    /* Push main content so it doesn’t overlap */
    .main-content {
        margin-left: 250px; 
        width: calc(100% - 250px);
    }
</style>
@endsection

@section('content')
<div class="d-flex">

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar d-flex flex-column justify-content-between p-0">
        <!-- Sidebar links -->
        <div class="flex-grow-2">
            <a href="{{ route('stallhomepage') }}" class="hover-home d-flex align-items-center p-3">
                <i class="fas fa-home me-4"></i> Home
            </a>
            <a href="{{ route('stall-list') }}" class="hover-stalls d-flex align-items-center p-3">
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
    <div class="main-content p-4">

        <!-- Header Row -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="menu-title">Menu List</h2>
            <button class="btn btn-add"  onclick="window.location.href='{{ route('StallAddMenu') }}'">+ Add</button>
        </div>

        <!-- Menu Container (2 Columns) -->
        <div class="menu-container">
            <!-- Column 1 -->
            <div class="menu-column">
                <div class="menu-box">
                    <div class="menu-img"> 
                        <img src="{{ asset('images/chicken.jpg') }}" alt="Crispy Chicken">
                    </div>
                    <div class="menu-info">
                        <h5 class="menu-name">Crispy Chicken</h5>
                        <p class="menu-desc">Crunchy, Juicy and meaty strips</p>
                        <p class="menu-price">[60.00]</p>
                    </div>
                </div>
                <div class="menu-box">
                    <div class="menu-img">
                        <img src="{{ asset('images/adobo.jpg') }}" alt="Adobo">
                    </div>
                    <div class="menu-info">
                        <h5 class="menu-name">Adobo</h5>
                        <p class="menu-desc">Savory, meaty and yummy</p>
                        <p class="menu-price">[65.00]</p>
                    </div>
                </div>
                <div class="menu-box">
                    <div class="menu-img">
                        <img src="{{ asset('images/caldereta.jpg') }}" alt="caldereta">
                    </div>
                    <div class="menu-info">
                        <h5 class="menu-name">Caldereta</h5>
                        <p class="menu-desc">Yummy and savory</p>
                        <p class="menu-price">[5.00]</p>
                    </div>
                </div>
                <div class="menu-box">
                    <div class="menu-img">
                        <img src="{{ asset('images/pasta.jpg') }}" alt="pasta">
                    </div>
                    <div class="menu-info">
                        <h5 class="menu-name">Pasta</h5>
                        <p class="menu-desc">Tasty pasta for long life</p>
                        <p class="menu-price">[45.00]</p>
                    </div>
                </div>
            </div>

            <!-- Column 2 -->
            <div class="menu-column">
                <div class="menu-box">
                    <div class="menu-img">
                        <img src="{{ asset('images/menudo.jpg') }}" alt="Menudo">
                    </div>
                    <div class="menu-info">
                        <h5 class="menu-name">Menudo</h5>
                        <p class="menu-desc">Meaty and savory full of joy</p>
                        <p class="menu-price">[65.00]</p>
                    </div>
                </div>
                <div class="menu-box">
                    <div class="menu-img">
                        <img src="{{ asset('images/monggo.jpg') }}" alt="Monggo">
                    </div>
                    <div class="menu-info">
                        <h5 class="menu-name">Monggo</h5>
                        <p class="menu-desc">Yummy</p>
                        <p class="menu-price">[40.00]</p>
                    </div>
                </div>
                <div class="menu-box">
                    <div class="menu-img">
                        <img src="{{ asset('images/rice.jpg') }}" alt="Rice">
                    </div>
                    <div class="menu-info">
                        <h5 class="menu-name">Rice</h5>
                        <p class="menu-desc">Made with love</p>
                        <p class="menu-price">[15.00]</p>
                    </div>
                </div>
                <div class="menu-box">
                    <div class="menu-img">
                        <img src="{{ asset('images/palamig.jpg') }}" alt="Palamig">
                    </div>
                    <div class="menu-info">
                        <h5 class="menu-name">Palamig</h5>
                        <p class="menu-desc">Drink to refresh</p>
                        <p class="menu-price">[10-15.00]</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
