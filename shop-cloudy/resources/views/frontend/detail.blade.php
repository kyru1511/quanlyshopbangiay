@extends('frontend.layout')

@section('content')
<div class="container mt-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">{{ $product->category->name ?? 'Danh mục' }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row bg-white p-4 shadow-sm rounded">
        <div class="col-md-5 mb-4">
            <img src="{{ asset('storage/products/' . $product->image) }}" class="img-fluid rounded w-100 shadow-sm" alt="{{ $product->name }}">
        </div>

        <div class="col-md-7">
            <h2 class="fw-bold mb-3">{{ $product->name }}</h2>
            
            <p class="text-muted mb-2">
                Thương hiệu: <strong class="text-primary">{{ $product->brand->name ?? 'Chưa cập nhật' }}</strong>
            </p>
            
            <h3 class="text-danger fw-bold my-3">{{ number_format($product->price) }} VNĐ</h3>

            <div class="my-4">
                <p><strong>Tình trạng:</strong> <span class="badge bg-success">Còn hàng</span></p>
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">
                <i class="fas fa-shopping-cart me-2"></i> Thêm vào giỏ hàng
            </button>
            </form>
            </div>

            <hr>

            <h5 class="fw-bold">Mô tả sản phẩm</h5>
            <div class="text-secondary" style="line-height: 1.8;">
                {!! nl2br(e($product->description)) !!}
            </div>
        </div>
    </div>

    @if($relatedProducts->count() > 0)
    <div class="mt-5">
        <h4 class="mb-4 border-bottom pb-2">Sản phẩm cùng danh mục</h4>
        <div class="row">
            @foreach($relatedProducts as $sp)
            <div class="col-md-3 mb-4">
                <div class="card product-card h-100 border-0 shadow-sm">
                    <img src="{{ asset('storage/products/' . $sp->image) }}" class="card-img-top" style="height: 250px; object-fit: cover;" alt="{{ $sp->name }}">
                    <div class="card-body text-center">
                        <h5 class="card-title text-truncate">{{ $sp->name }}</h5>
                        <h6 class="text-danger fw-bold">{{ number_format($sp->price) }} VNĐ</h6>
                        <a href="{{ route('product.detail', $sp->id) }}" class="btn btn-outline-primary w-100 mt-2">Xem chi tiết</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection