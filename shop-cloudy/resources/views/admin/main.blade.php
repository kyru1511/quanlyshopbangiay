<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Shop Cloudy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; }
        .sidebar { width: 250px; height: 100vh; background: #343a40; color: white; position: fixed; }
        .main-content { margin-left: 250px; padding: 20px; }
        .nav-link { color: #ccc; }
        .nav-link:hover, .nav-link.active { color: white; background: #495057; }
        .nav-link.transition-all {
    transition: all 0.3s ease-in-out; /* Hiệu ứng chuyển màu mượt mà */
}
<style>
    /* Chỉnh mượt mà và chữ đậm lên một chút */
    .nav-link.transition-all {
        transition: all 0.3s ease-in-out;
        font-weight: 500; 
    }
    
    /* Khi lướt chuột qua menu chưa chọn: nền xanh nhạt, chữ xanh dương sáng */
    .nav-link.transition-all:hover {
        background-color: #e3f2fd; 
        border-radius: 0.5rem;
        color: #0d6efd !important; 
    }

    /* CHẾ ĐỘ ACTIVE: Màu Gradient xanh dương rực rỡ + Bóng mờ phát sáng */
    .active-menu {
        background: linear-gradient(135deg, #42a5f5 0%, #1e88e5 100%) !important;
        color: #ffffff !important;
        border-radius: 0.5rem;
        box-shadow: 0 4px 12px rgba(30, 136, 229, 0.4) !important;
    }
</style>
    </style>
</head>
<body>
    <div class="sidebar d-flex flex-column p-3">
        <h4><i class="fas fa-cloud"></i> Shop Cloudy</h4>
        <hr>
        <ul class="nav flex-column mb-auto">
    <li class="nav-item mb-1">
        <a href="{{ route('admin.dashboard') }}" 
           class="nav-link p-2 transition-all {{ request()->routeIs('admin.dashboard') ? 'active-menu' : 'text-dark' }}">
            <i class="fas fa-chart-line me-2"></i> Tổng quan
        </a>
    </li>

    <li class="nav-item mb-1">
        <a href="{{ route('admin.categories.index') }}" 
           class="nav-link p-2 transition-all {{ request()->routeIs('admin.categories.*') ? 'active-menu' : 'text-dark' }}">
            <i class="fas fa-list me-2"></i> Danh mục
        </a>
    </li>

    <li class="nav-item mb-1">
        <a href="{{ route('admin.brands.index') }}" 
           class="nav-link p-2 transition-all {{ request()->routeIs('admin.brands.*') ? 'active-menu' : 'text-dark' }}">
            <i class="fas fa-tag me-2"></i> Thương hiệu
        </a>
    </li>

    <li class="nav-item mb-1">
        <a href="{{ route('admin.products.index') }}" 
           class="nav-link p-2 transition-all {{ request()->routeIs('admin.products.*') ? 'active-menu' : 'text-dark' }}">
            <i class="fas fa-shoe-prints me-2"></i> Sản phẩm
        </a>
    </li>

    <li class="nav-item mb-1">
        <a href="{{ route('admin.sliders.index') }}" 
           class="nav-link p-2 transition-all {{ request()->routeIs('admin.sliders.*') ? 'active-menu' : 'text-dark' }}">
            <i class="fas fa-images me-2"></i> Slide bar (Banner)
        </a>
    </li>
</ul>
        <hr>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-danger w-100">Đăng xuất</button>
        </form>
    </div>

    <div class="main-content">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
            <div class="container-fluid">
                <span class="navbar-brand">Hệ thống quản trị</span>
            </div>
        </nav>
        @yield('content')
    </div>
</body>
</html>