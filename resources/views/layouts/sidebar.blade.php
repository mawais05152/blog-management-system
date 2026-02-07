<div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="{{route('dashboard')}}" class="logo">
              <img
                src="{{ asset('assets/img/kaiadmin/logo_light.svg') }}"
                alt="navbar brand"
                class="navbar-brand"
                height="20"
              />
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">

              <li class="nav-item">
                <a href="{{ route('dashboard') }}">
                  <i class="fas fa-home"></i>
                  <p>Dashboard</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('users.index') }}">
                  <i class="fas fa-users"></i>
                  <p>Users</p>
                </a>
              </li>

              @if(auth()->check() && auth()->user()->role === 'admin')
                <li class="nav-item">
                <a href="{{ route('categories.index') }}">
                    <i class="fas fa-tags"></i>
                    <p>Categories</p>
                </a>
                </li>
              @endif

              <li class="nav-item">
                <a href="{{ route('posts.index') }}">
                  <i class="fas fa-file-alt"></i>
                  <p>Posts</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('roles.index') }}">
                  <i class="fas fa-user-shield"></i>
                  <p>Roles</p>
                </a>

              <li class="nav-item">
                <a href="{{ route('permissions.index') }}">
                  <i class="fas fa-key"></i>
                  <p>Permissions</p>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
