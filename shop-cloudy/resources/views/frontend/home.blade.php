@extends('frontend.layout')

@section('content')
    @if($sliders->count() > 0)
    <div id="sliderShopCloudy" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000" data-bs-pause="false">
        <div class="carousel-inner">
            @foreach($sliders as $key => $slide)
            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                <img src="{{ asset('storage/sliders/' . $slide->image) }}" class="d-block w-100" style="height: 500px; object-fit: cover;" alt="Slide">
                @if($slide->title)
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                    <h5>{{ $slide->title }}</h5>
                </div>
                @endif
            </div>
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#sliderShopCloudy" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#sliderShopCloudy" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
    </div>
    @endif

    <div class="container mt-5">
        <h2 class="text-center mb-4 border-bottom pb-2">Sản Phẩm Mới Nhất</h2>
        <div class="row">
            @foreach($products as $sp)
            <div class="col-md-3 mb-4">
                <div class="card product-card h-100 border-0 shadow-sm">
                    <img src="{{ asset('storage/products/' . $sp->image) }}" class="card-img-top" style="height: 250px; object-fit: cover;" alt="{{ $sp->name }}">
                    <div class="card-body text-center">
                        <h5 class="card-title text-truncate">{{ $sp->name }}</h5>
                        <p class="text-muted small mb-2">{{ $sp->category->name ?? 'Giới tính' }} - {{ $sp->brand->name ?? 'Hãng' }}</p>
                        <h6 class="text-danger fw-bold">{{ number_format($sp->price) }} VNĐ</h6>
                        <a href="{{ route('product.detail', $sp->id) }}" class="btn btn-outline-primary w-100 mt-2">Xem chi tiết</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
@endsection