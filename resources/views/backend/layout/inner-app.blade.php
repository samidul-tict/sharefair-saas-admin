<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
<title>Share Fair</title>
<!-- General CSS Files -->
<link rel="stylesheet" href="{{ asset('backend-assets/css/app.min.css') }}"/>
<!-- Template CSS -->
<link rel="stylesheet" href="{{ asset('backend-assets/css/style.css') }}"/>
<link rel="stylesheet" href="{{ asset('backend-assets/css/components.css') }}"/>
<!-- Custom style CSS -->
<link rel="stylesheet" href="{{ asset('backend-assets/css/custom.css') }}"/>
<link rel="icon" type="image/x-icon" href="{{ asset('backend-assets/img/favicon.ico') }}?v=2" />
<style>
.main-content {padding-top: 95px!important;}
.table:not(.table-sm):not(.table-md):not(.dataTable) td, .table:not(.table-sm):not(.table-md):not(.dataTable) th {height: 40px!important;}
</style>
</head>

<body>
<a href="#main-content" class="skip-link skip-link-backend">Skip to main content</a>
<div class="loader"></div>
<div id="app">
<div class="main-wrapper main-wrapper-1">
    <div class="navbar-bg"></div>
    <nav class="navbar navbar-expand-lg main-navbar sticky" role="navigation" aria-label="Main navigation">
        <div class="form-inline mr-auto">
            <ul class="navbar-nav mr-3">
                <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg collapse-btn" aria-label="Toggle sidebar"> <i data-feather="align-justify" aria-hidden="true"></i></a></li>
                <li><a href="#" class="nav-link nav-link-lg fullscreen-btn" aria-label="Toggle fullscreen"> <i data-feather="maximize" aria-hidden="true"></i> </a></li>
                <!--<li>-->
                <!--    <form class="form-inline mr-auto">-->
                <!--        <div class="search-element">-->
                <!--            <input class="form-control" type="search" placeholder="Search" aria-label="Search" data-width="200">-->
                <!--            <button class="btn" type="submit">-->
                <!--            <i class="fas fa-search"></i>-->
                <!--            </button>-->
                <!--        </div>-->
                <!--    </form>-->
                <!--</li>-->
            </ul>
        </div>
        <ul class="navbar-nav navbar-right">
            <!--<li class="dropdown dropdown-list-toggle"><a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle"><i data-feather="mail"></i> <span class="badge headerBadge1"> 6 </span> </a>-->
            <!--    <div class="dropdown-menu dropdown-list dropdown-menu-right pullDown">-->
            <!--        <div class="dropdown-header">-->
            <!--            Messages <div class="float-right"> <a href="#">Mark All As Read</a> </div>-->
            <!--        </div>-->
            <!--        <div class="dropdown-list-content dropdown-list-message">-->
            <!--            <a href="#" class="dropdown-item"> -->
            <!--                <span class="dropdown-item-avatar text-white"> -->
            <!--                    <img alt="image" src="{{ asset('backend-assets/img/users/user-1.png') }}" class="rounded-circle">-->
            <!--                </span> -->
            <!--                <span class="dropdown-item-desc"> -->
            <!--                    <span class="message-user">John Deo</span>-->
            <!--                    <span class="time messege-text">Please check your mail !!</span>-->
            <!--                    <span class="time">2 Min Ago</span>-->
            <!--                </span>-->
            <!--            </a> -->
            <!--        </div>-->
            <!--        <div class="dropdown-footer text-center">-->
            <!--            <a href="#">View All <i class="fas fa-chevron-right"></i></a>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</li>-->
            <!--<li class="dropdown dropdown-list-toggle">-->
            <!--    <a href="#" data-toggle="dropdown" class="nav-link notification-toggle nav-link-lg">-->
            <!--        <i data-feather="bell" class="bell"></i>-->
            <!--    </a>-->
            <!--    <div class="dropdown-menu dropdown-list dropdown-menu-right pullDown">-->
            <!--        <div class="dropdown-header">-->
            <!--            Notifications <div class="float-right"> <a href="#">Mark All As Read</a> </div>-->
            <!--        </div>-->
            <!--        <div class="dropdown-list-content dropdown-list-icons">-->
            <!--            <a href="#" class="dropdown-item dropdown-item-unread"> -->
            <!--                <span class="dropdown-item-icon bg-primary text-white"> <i class="fas fa-code"></i></span> -->
            <!--                <span class="dropdown-item-desc"> -->
            <!--                    Template update is available now! <span class="time">2 Min Ago</span>-->
            <!--                </span>-->
            <!--            </a> -->
            <!--        </div>-->
            <!--        <div class="dropdown-footer text-center">-->
            <!--            <a href="#">View All <i class="fas fa-chevron-right"></i></a>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</li>-->
            <li class="dropdown">
                <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user" aria-label="User menu" aria-haspopup="true" aria-expanded="false"> 
                    <img alt="" src="{{ asset('backend-assets/img/user.png') }}" class="user-img-radious-style" aria-hidden="true"> 
                    <span class="d-sm-none d-lg-inline-block"></span>
                </a>
                <div class="dropdown-menu dropdown-menu-right pullDown">
                    <div class="dropdown-title">Hello {{ Auth::user()->name }}</div>
                    <!--<a href="#" class="dropdown-item has-icon"> -->
                    <!--    <i class="far fa-user"></i> Profile-->
                    <!--</a> -->
                    <!--<a href="timeline.html" class="dropdown-item has-icon"> -->
                    <!--    <i class="fas fa-bolt"></i> Activities-->
                    <!--</a>-->
                    <a href="#" class="dropdown-item has-icon"> 
                        <i class="fas fa-cog" aria-hidden="true"></i> Settings
                    </a>
                    <div class="dropdown-divider"></div>
                    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                    <a href="#" class="dropdown-item has-icon text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt" aria-hidden="true"></i> Logout
                    </a>
                </div>
            </li>
        </ul>
    </nav>
    <div class="main-sidebar sidebar-style-2" role="navigation" aria-label="Sidebar">
        <aside id="sidebar-wrapper">
            <div class="sidebar-brand">
                <a href="{{ route('admin.dashboard') }}"> 
                    <img alt="Share Fair logo" src="{{ asset('backend-assets/img/logo.svg') }}" class="header-logo" /> 
                    <span class="logo-name">Share Fair</span>
                </a>
            </div>
        
            <ul class="sidebar-menu">
                <li class="menu-header">Main</li>
                
                <li class="dropdown {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">
                        <i data-feather="monitor"></i><span>Dashboard</span>
                    </a>
                </li>
        
                <li class="dropdown {{ request()->routeIs('admin.tenants.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.tenants.index') }}" class="nav-link">
                        <i data-feather="user"></i><span>Tenants</span>
                    </a>
                </li>
        
                <li class="dropdown {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.users.index') }}" class="nav-link">
                        <i data-feather="user"></i><span>Users</span>
                    </a>
                </li>
        
                <li class="menu-header">Settings</li>

                
                <li class="dropdown {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.coupons.index') }}" class="nav-link">
                        <i data-feather="tag"></i><span>Coupons</span>
                    </a>
                </li>
                <li class="dropdown {{ request()->routeIs('admin.plans.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.plans.index') }}" class="nav-link">
                        <i data-feather="tag"></i><span>Plans</span>
                    </a>
                </li>
                {{-- <li class="dropdown {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.roles.index') }}" class="nav-link">
                        <i data-feather="tag"></i><span>Roles</span>
                    </a>
                </li> --}}
                <li class="dropdown {{ request()->routeIs('admin.countries.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.countries.index') }}" class="nav-link">
                        <i data-feather="tag"></i><span>Countries</span>
                    </a>
                </li>
                <li class="dropdown {{ request()->routeIs('admin.states.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.states.index') }}" class="nav-link">
                        <i data-feather="tag"></i><span>States</span>
                    </a>
                </li>
        
            </ul>
        </aside>

    </div>
    <!-- Main Content -->
    <main id="main-content" class="main-content" role="main">
        @yield('proxima')
    </main>
    <footer class="main-footer">
        <div class="footer-left">
            <a href="#">Share Fair</a>
        </div>
        <div class="footer-right"></div>
    </footer>
</div>
</div>

<!-- General JS Scripts -->
<script src="{{ asset('backend-assets/js/app.min.js') }}"></script>
<!-- JS Libraies -->
<script src="{{ asset('backend-assets/bundles/apexcharts/apexcharts.min.js') }}"></script>
<!-- Page Specific JS File -->
<script src="{{ asset('backend-assets/js/page/index.js') }}"></script>
<!-- Template JS File -->
<script src="{{ asset('backend-assets/js/scripts.js') }}"></script>
<!-- Custom JS File -->
<script src="{{ asset('backend-assets/js/custom.js') }}"></script>
@stack('scripts')
</body>
</html>