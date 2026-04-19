<!-- Main Sidebar Container -->
<aside class="main-sidebar main-sidebar-custom sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="/" class="brand-link">
        <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
            style="opacity: .8">
        <span class="brand-text font-weight-light">AdminLTE 3</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset(optional(Auth::user()->profile)->pfimage ? 'storage/' . Auth::user()->profile->pfimage : 'dist/img/AdminLTELogo.png') }}"
                    class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#"
                    class="d-block">{{ Auth::check() ? auth()->user()->name . ' (' . ucfirst(auth()->user()->roles->first()?->name) . ')' : 'Not Registered' }}</a>
            </div>
        </div>

        <!-- SidebarSearch Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search"
                    aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link {{ Request::is('/', 'dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>

                @auth
                    @if (auth()->user()->hasRole('admin'))
                        <li class="nav-header">User Management</li>

                        <li class="nav-item {{ Request::is('add-user', 'view-users') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ Request::is('add-user', 'view-users', 'users/*/edit') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <p>
                                    Users
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('/add-user') }}"
                                        class="nav-link {{ Request::is('add-user') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Add a new user</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('/view-users') }}"
                                        class="nav-link {{ Request::is('view-users') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>View all users</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif
                @endauth

                <li class="nav-header">Sample Pages</li>

                <li class="nav-item {{ Request::is('general-forms', 'advanced-forms') ? 'menu-open' : '' }}">
                    <a href="#"
                        class="nav-link {{ Request::is('general-forms', 'advanced-forms') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-edit"></i>
                        <p>
                            Forms
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('/general-forms') }}"
                                class="nav-link {{ Request::is('general-forms') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>General Forms</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/advanced-forms') }}"
                                class="nav-link {{ Request::is('advanced-forms') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Advanced Forms</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item {{ Request::is('simple-tables', 'data-tables') ? 'menu-open' : '' }}">
                    <a href="#"
                        class="nav-link {{ Request::is('simple-tables', 'data-tables') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-table"></i>
                        <p>
                            Tables
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('/simple-tables') }}"
                                class="nav-link {{ Request::is('simple-tables') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Simple Tables</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/data-tables') }}"
                                class="nav-link {{ Request::is('data-tables') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Tables</p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->

    @guest
        <div class="sidebar-custom">
            <a href="/login" class="btn btn-sm btn-secondary pos-left">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
        </div>
        <!-- /.sidebar-custom -->
    @endguest

    @auth
        <div class="sidebar-custom">
            <a href="#" class="btn btn-sm btn-secondary pos-left" data-toggle="modal" data-target="#LogoutModal">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
        <!-- /.sidebar-custom -->
    @endauth
</aside>

@include('admin.components.LogoutModal')
