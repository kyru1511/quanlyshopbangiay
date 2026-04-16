<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Cloudy - Giày Dép Hiện Đại</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; }
        .navbar-brand { font-weight: bold; font-size: 1.5rem; color: #0d6efd !important; }
        .product-card:hover { transform: translateY(-5px); transition: 0.3s; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        footer { background: #2c3e50; color: white; }
        /* Hiệu ứng zoom nhẹ khi di chuột vào sản phẩm */
.product-card {
    transition: all 0.3s ease-in-out;
    border-radius: 15px;
    overflow: hidden;
}

.product-card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15) !important;
}

.product-card img {
    transition: all 0.5s ease;
}

.product-card:hover img {
    transform: scale(1.1);
}

/* Nút bấm hiện đại */
.btn-outline-primary {
    border-radius: 20px;
    font-weight: 600;
}

/* Hiệu ứng hiện dần khi load trang */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.container {
    animation: fadeInUp 0.8s ease-out;
}
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-cloud text-primary"></i> Shop Cloudy
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Giày Nam</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Giày Nữ</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Thương Hiệu</a></li>
                </ul>
                <ul class="navbar-nav">
                    @if(auth()->check())
                        <li class="nav-item"><a class="nav-link" href="#">Chào, {{ auth()->user()->name }}</a></li>
                        @if(auth()->user()->role == 1)
                            <li class="nav-item"><a class="nav-link text-danger" href="{{ route('admin.dashboard') }}">Vào Admin</a></li>
                        @endif
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Đăng nhập</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Đăng ký</a></li>
                    @endif
                        <li class="nav-item">
    <a class="nav-link" href="{{ route('cart.index') }}">
        <i class="fas fa-shopping-cart"></i> Giỏ hàng 
        @if(session('cart'))
            <span class="badge bg-danger rounded-pill">{{ count(session('cart')) }}</span>
        @endif
    </a>
</li>   
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="py-4 mt-5">
        <div class="container text-center">
            <h5><i class="fas fa-cloud"></i> Shop Cloudy</h5>
            <p>Chuyên cung cấp các loại giày dép chính hãng, uy tín và chất lượng.</p>
            <p>&copy; 2026 Shop Cloudy. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>