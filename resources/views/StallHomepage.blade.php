@extends('layout')

@section('title', 'About Us')

@section('extra-css')
<link rel="stylesheet" href="{{ asset('css/StallHomepage.css') }}">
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
            <a href="" class="hover-home d-flex align-items-center p-3">
                <i class="fas fa-home me-4"></i> Home
            </a>
            <a href="{{ route('menu-list')}}" class="hover-stalls d-flex align-items-center p-3">
                <i class="fas fa-store me-4"></i> Menu List
            </a>
            <a href="" class="hover-about d-flex align-items-center p-3">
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
        <h2 class="fw-bold mb-1">Welcome! [Stall Name]</h2>
        <p class="text-muted mb-4">Here's your Menu Today</p>

      
        <div class="row g-4 mb-5">
             <!-- Card 1 -->
             <div class="col-md-4">
                <div class="card h-100 shadow-sm position-relative" style="background-color: #00000080;">
                    <img src="{{ asset('images/pasta.jpg') }}" class="card-img-top" alt="Food Image" style="height:200px; object-fit:cover;">

                   <!-- Floating Info Icon -->
                    <div class="info-icon position-absolute" style="top: 10px; right: 10px; cursor: pointer;">
                      <img src="{{ asset('images/stall/info-icon.png') }}" alt="Info Icon" style="width: 40px; height: 40px;">
                   </div>

                   <!-- Hidden Options Menu -->
                   <div class="info-menu position-absolute bg-white rounded shadow-sm p-2" 
                     style="top: 45px; right: 10px; display: none; z-index: 10;">
                       <ul class="list-unstyled mb-0">
                          <li class="dropdown-item text-dark py-1 px-2 hover-bg">Sold</li>
                          <li class="dropdown-item text-dark py-1 px-2 hover-bg">Delete</li>
                     </ul>
                    </div>

                    <div class="card-body d-flex flex-column">
                       <div class="d-flex justify-content-between align-items-center mb-2">
                          <h5 class="card-title mb-0" style="color: white;">Spaghetti</h5>
                          <span class="text-muted" style="color: white !important;">₱80</span>
                      </div>
                   </div>
               </div>
              </div>

               <!-- Card 2 -->
             <div class="col-md-4">
                <div class="card h-100 shadow-sm position-relative" style="background-color: #00000080;">
                    <img src="{{ asset('images/rice.jpg') }}" class="card-img-top" alt="Food Image" style="height:200px; object-fit:cover;">

                   <!-- Floating Info Icon -->
                    <div class="info-icon position-absolute" style="top: 10px; right: 10px; cursor: pointer;">
                      <img src="{{ asset('images/stall/info-icon.png') }}" alt="Info Icon" style="width: 40px; height: 40px;">
                   </div>

                   <!-- Hidden Options Menu -->
                   <div class="info-menu position-absolute bg-white rounded shadow-sm p-2" 
                     style="top: 45px; right: 10px; display: none; z-index: 10;">
                       <ul class="list-unstyled mb-0">
                          <li class="dropdown-item text-dark py-1 px-2 hover-bg">Sold</li>
                          <li class="dropdown-item text-dark py-1 px-2 hover-bg">Delete</li>
                     </ul>
                    </div>

                    <div class="card-body d-flex flex-column">
                       <div class="d-flex justify-content-between align-items-center mb-2">
                          <h5 class="card-title mb-0" style="color: white;">Rice</h5>
                          <span class="text-muted" style="color: white !important;">₱80</span>
                      </div>
                   </div>
               </div>
              </div>


               <!-- Card 3 -->
             <div class="col-md-4">
                <div class="card h-100 shadow-sm position-relative" style="background-color: #00000080;">
                    <img src="{{ asset('images/adobo.jpg') }}" class="card-img-top" alt="Food Image" style="height:200px; object-fit:cover;">

                   <!-- Floating Info Icon -->
                    <div class="info-icon position-absolute" style="top: 10px; right: 10px; cursor: pointer;">
                      <img src="{{ asset('images/stall/info-icon.png') }}" alt="Info Icon" style="width: 40px; height: 40px;">
                   </div>

                   <!-- Hidden Options Menu -->
                   <div class="info-menu position-absolute bg-white rounded shadow-sm p-2" 
                     style="top: 45px; right: 10px; display: none; z-index: 10;">
                       <ul class="list-unstyled mb-0">
                          <li class="dropdown-item text-dark py-1 px-2 hover-bg">Sold</li>
                          <li class="dropdown-item text-dark py-1 px-2 hover-bg">Delete</li>
                     </ul>
                    </div>

                    <div class="card-body d-flex flex-column">
                       <div class="d-flex justify-content-between align-items-center mb-2">
                          <h5 class="card-title mb-0" style="color: white;">Adobong Manok</h5>
                          <span class="text-muted" style="color: white !important;">₱120</span>
                      </div>
                   </div>
               </div>
             </div>
        </div>


              

          <div class="row g-4 mb-5">
             <!-- Card 1 -->
             <div class="col-md-4">
                <div class="card h-100 shadow-sm position-relative" style="background-color: #00000080;">
                    <img src="{{ asset('images/caldereta.jpg') }}" class="card-img-top" alt="Food Image" style="height:200px; object-fit:cover;">

                   <!-- Floating Info Icon -->
                    <div class="info-icon position-absolute" style="top: 10px; right: 10px; cursor: pointer;">
                      <img src="{{ asset('images/stall/info-icon.png') }}" alt="Info Icon" style="width: 40px; height: 40px;">
                   </div>

                   <!-- Hidden Options Menu -->
                   <div class="info-menu position-absolute bg-white rounded shadow-sm p-2" 
                     style="top: 45px; right: 10px; display: none; z-index: 10;">
                       <ul class="list-unstyled mb-0">
                          <li class="dropdown-item text-dark py-1 px-2 hover-bg">Sold</li>
                          <li class="dropdown-item text-dark py-1 px-2 hover-bg">Delete</li>
                     </ul>
                    </div>

                    <div class="card-body d-flex flex-column">
                       <div class="d-flex justify-content-between align-items-center mb-2">
                          <h5 class="card-title mb-0" style="color: white;">Caldereta</h5>
                          <span class="text-muted" style="color: white !important;">₱80</span>
                      </div>
                   </div>
               </div>
              </div>

               <!-- Card 2 -->
             <div class="col-md-4">
                <div class="card h-100 shadow-sm position-relative" style="background-color: #00000080;">
                    <img src="{{ asset('images/palamig.jpg') }}" class="card-img-top" alt="Food Image" style="height:200px; object-fit:cover;">

                   <!-- Floating Info Icon -->
                    <div class="info-icon position-absolute" style="top: 10px; right: 10px; cursor: pointer;">
                      <img src="{{ asset('images/stall/info-icon.png') }}" alt="Info Icon" style="width: 40px; height: 40px;">
                   </div>

                   <!-- Hidden Options Menu -->
                   <div class="info-menu position-absolute bg-white rounded shadow-sm p-2" 
                     style="top: 45px; right: 10px; display: none; z-index: 10;">
                       <ul class="list-unstyled mb-0">
                          <li class="dropdown-item text-dark py-1 px-2 hover-bg">Sold</li>
                          <li class="dropdown-item text-dark py-1 px-2 hover-bg">Delete</li>
                     </ul>
                    </div>

                    <div class="card-body d-flex flex-column">
                       <div class="d-flex justify-content-between align-items-center mb-2">
                          <h5 class="card-title mb-0" style="color: white;">Sago't Gulaman</h5>
                          <span class="text-muted" style="color: white !important;">₱10</span>
                      </div>
                   </div>
               </div>
              </div>

            <!-- Add new card -->
            <div class="col-md-6 col-lg-4">
                <div class="card d-flex align-items-center justify-content-center p-5 shadow-sm" style="height: 262px;">
                    <img src="{{ asset('images/stall/add-icon.png') }}" class="card-img-top" alt="Food Image" style="height:200px; object-fit:cover;">
                </div>
            </div>
        </div>



       
    

    <script>
document.addEventListener("DOMContentLoaded", function() {
    const cards = document.querySelectorAll('.card');

    cards.forEach(card => {
        const icon = card.querySelector('.info-icon');
        const menu = card.querySelector('.info-menu');

        if (icon && menu) {
            icon.addEventListener('click', (e) => {
                e.stopPropagation();
                menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
            });
        }

        // Hide the menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!card.contains(e.target)) {
                menu.style.display = 'none';
            }
        });
    });
});
</script>



    

@endsection
