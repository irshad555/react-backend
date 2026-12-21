 <header class="topbar">
     <div class="container-fluid">
          <div class="navbar-header">
               <div class="d-flex align-items-center gap-2">
                    <!-- Menu Toggle Button -->
                    <div class="topbar-item">
                         <button type="button" class="button-toggle-menu topbar-button">
                              <iconify-icon icon="solar:hamburger-menu-broken"
                                   class="fs-24 align-middle"></iconify-icon>
                         </button>
                    </div>
                    <div class="header-text">
                         <h3 class="fw-bold">{{ $pagetitle ?? '' }}</h3>
                    </div>
               </div>

               <div class="d-flex align-items-center gap-1">
                    <!-- App Search-->
                    <form class="app-search d-none d-md-block me-auto">
                         <div class="position-relative">
                              <input type="search" class="form-control" placeholder="Search..." autocomplete="off" value="">
                              <iconify-icon icon="solar:magnifer-broken" class="search-widget-icon"></iconify-icon>
                         </div>
                    </form>

                    <!-- Theme Color (Light/Dark) -->
                    <div class="topbar-item">
                         <button type="button" class="topbar-button" id="light-dark-mode">
                              <iconify-icon icon="solar:moon-broken" class="fs-24 align-middle light-mode"></iconify-icon>
                              <iconify-icon icon="solar:sun-broken" class="fs-24 align-middle dark-mode"></iconify-icon>
                         </button>
                    </div>

                    <!-- Category -->
                    <div class="dropdown topbar-item d-none d-lg-flex">
                         <button type="button" class="topbar-button" data-toggle="fullscreen">
                              <iconify-icon icon="solar:full-screen-broken" class="fs-24 align-middle fullscreen"></iconify-icon>
                              <iconify-icon icon="solar:quit-full-screen-broken" class="fs-24 align-middle quit-fullscreen"></iconify-icon>
                         </button>
                    </div>              

                    <!-- User -->
                    <div class="dropdown topbar-item">
                         <a type="button" class="topbar-button" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                              <span class="d-flex align-items-center">
                                   
                                   @if (auth()->user()?->image)
                                        <img src="{{ asset('storage/'.auth()->user()->image) }}" width="32" class="rounded-circle" alt="Profile">
                                   @else
                                        <img class="rounded-circle" width="32" src="{{ asset('admin-assets/images/users/dummy-avatar.jpg') }}" alt="avatar">
                                   @endif
                    
                              </span>
                         </a>
                         <div class="dropdown-menu dropdown-menu-end">

                              <div class="dropdown-divider my-1"></div>
                              <div class="small text-muted">
                                   <i class="fas fa-user-circle me-2"></i>
                                   {{ auth()->user()->name ?? 'Admin' }}
                              </div> 
                              <a class="dropdown-item text-muted" href="{{ route('admin.profile.index') }}">
                                   <i class="bx bx-user fs-18 align-middle me-1"></i>
                                   <span class="align-middle">Profile</span>
                              </a> 
                              <a class="dropdown-item text-muted" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                   <i class="bx bx-log-out fs-18 align-middle me-1"></i>
                                   <span class="align-middle">Logout</span>
                              </a>
                              <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                   @csrf
                              </form>

                         </div>
                    </div>
               </div>
          </div>
     </div>
</header>
