<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Puspa Swara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
        .sidebar { min-height: 100vh; background-color: #fff; box-shadow: 2px 0 5px rgba(0,0,0,0.05); }
        .sidebar-link { color: #333; text-decoration: none; padding: 12px 20px; display: block; transition: 0.2s; border-radius: 5px; margin-bottom: 5px; font-weight: 500; }
        .sidebar-link:hover, .sidebar-link.active { background-color: #0ea5e9; color: #fff; }
        .sidebar-link i { margin-right: 10px; width: 20px; text-align: center; }
        .navbar { background-color: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .main-content { padding: 30px; }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-radius: 10px; }
        .card-header { background-color: #fff; border-bottom: 1px solid #eee; font-weight: 600; padding: 15px 20px; border-radius: 10px 10px 0 0 !important; }
        .btn-pgri { background-color: #0ea5e9; color: white; border: none; }
        .btn-pgri:hover { background-color: #0284c7; color: white; }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar d-flex flex-column p-3" style="width: 260px;">
            <div class="text-center mb-4 mt-2">
                <h5 class="fw-bold" style="color: #0ea5e9;">Admin Panel</h5>
                <small class="text-muted">Puspa Swara</small>
            </div>
            
            <a href="{{ url('/admin') }}" class="sidebar-link {{ request()->is('admin') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="{{ url('/admin/settings') }}" class="sidebar-link {{ request()->is('admin/settings*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i> Pengaturan Web
            </a>
            <a href="{{ url('/admin/features') }}" class="sidebar-link {{ request()->is('admin/features*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> Program / Kegiatan
            </a>
            <a href="{{ url('/admin/news') }}" class="sidebar-link {{ request()->is('admin/news*') ? 'active' : '' }}">
                <i class="fas fa-newspaper"></i> Berita & Artikel
            </a>
            <a href="{{ url('/admin/teachers') }}" class="sidebar-link {{ request()->is('admin/teachers*') ? 'active' : '' }}">
                <i class="fas fa-users-cog"></i> Pengurus Komunitas
            </a>
            <a href="{{ url('/admin/galleries') }}" class="sidebar-link {{ request()->is('admin/galleries*') ? 'active' : '' }}">
                <i class="fas fa-images"></i> Galeri
            </a>
            <hr class="text-muted">
            <a href="{{ url('/admin/users') }}" class="sidebar-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Users
            </a>
            
            <div class="mt-auto">
                <a href="{{ url('/') }}" target="_blank" class="sidebar-link text-primary bg-light mb-2">
                    <i class="fas fa-external-link-alt"></i> Lihat Website
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-link text-danger border-0 bg-transparent text-start w-100">
                        <i class="fas fa-sign-out-alt"></i> Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content Wrapper -->
        <div class="w-100 bg-light">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg border-bottom px-4 py-3 bg-white">
                <div class="container-fluid">
                    <span class="navbar-brand mb-0 h1 fw-bold">@yield('title', 'Dashboard')</span>
                    <div class="ms-auto d-flex align-items-center">
                        <!-- User Dropdown (Simulated for now, replace with Auth logic later) -->
                        <div class="dropdown">
                            <a class="text-decoration-none dropdown-toggle text-dark fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle fs-4 me-1 align-middle text-primary"></i> {{ auth()->check() ? auth()->user()->name : 'Administrator' }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#">Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <div class="main-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-1"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-1"></i> Terjadi kesalahan:
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Add sweetalert or other global scripts here -->
    @stack('scripts')
</body>
</html>
