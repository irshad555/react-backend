<div class="main-nav">
     <!-- Sidebar Logo -->
     <div class="logo-box">
          <a href="{{ route('admin.dashboard') }}" class="logo-dark">
            
               <img src="{{ asset('admin-assets/images/users/dummy-avatar.jpg') }}" class="logo-lg" alt="logo light">
          </a>

          <a href="{{ route('admin.dashboard') }}" class="logo-light">
              
               <img src="{{ asset('admin-assets/images/users/dummy-avatar.jpg') }}" class="logo-lg" alt="logo light">
          </a>
     </div>

     <!-- Menu Toggle Button (sm-hover) -->
     <button type="button" class="button-sm-hover" aria-label="Show Full Sidebar">
          <iconify-icon icon="solar:hamburger-menu-broken" class="button-sm-hover-icon"></iconify-icon>
     </button>

     <div class="scrollbar" data-simplebar>
          <ul class="navbar-nav" id="navbar-nav">
               <li class="menu-title">Menu</li>

               <li class="nav-item">
                    <a class="nav-link @active('admin.dashboard')" href="{{ route('admin.dashboard') }}">
                         <span class="nav-icon">
                              <iconify-icon icon="solar:home-2-broken"></iconify-icon>
                         </span>
                         <span class="nav-text">Dashboard</span>
                    </a>
               </li>

               @hasanyrole('admin|super_admin')
               <li class="menu-title">Administration</li>

               <li class="nav-item">
                    <a class="nav-link @active('admin.users.*')" href="{{ route('admin.users.index') }}">
                         <span class="nav-icon">
                              <iconify-icon icon="solar:users-group-two-rounded-bold-duotone"></iconify-icon>
                         </span>
                         <span class="nav-text">Users</span>
                    </a>
               </li>
               @endhasanyrole

               <li class="menu-title">Account</li>

               <li class="nav-item">
                    <a class="nav-link @active('admin.profile.*')" href="{{ route('admin.profile.index') }}">
                         <span class="nav-icon">
                              <iconify-icon icon="solar:user-block-line-duotone"></iconify-icon>
                         </span>
                         <span class="nav-text">Profile</span>
                    </a>
               </li>

               <li class="nav-item">
                    <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();">
                         <span class="nav-icon">
                              <iconify-icon icon="solar:logout-2-line-duotone"></iconify-icon>
                         </span>
                         <span class="nav-text">Logout</span>
                    </a>
                    <form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                         @csrf
                    </form>
               </li>
          </ul>
     </div>
</div>
