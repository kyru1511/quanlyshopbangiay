@extends('frontend.layout')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4"><i class="fas fa-shopping-cart text-primary"></i> Giỏ hàng của bạn</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(count($cart) > 0)
        <div class="table-responsive bg-white p-4 shadow-sm rounded">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($cart as $id => $details)
                        @php $total += $details['price'] * $details['quantity']; @endphp
                        <tr>
                            <td>
                                <img src="{{ asset('storage/products/' . $details['image']) }}" width="60" class="rounded me-2 shadow-sm">
                                <strong>{{ $details['name'] }}</strong>
                            </td>
                            <td class="text-danger fw-bold">{{ number_format($details['price']) }} đ</td>
                            <td>{{ $details['quantity'] }}</td>
                            <td class="text-danger fw-bold">{{ number_format($details['price'] * $details['quantity']) }} đ</td>
                            <td>
                                <a href="{{ route('cart.remove', $id) }}" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Xóa</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div class="d-flex justify-content-between align-items-center mt-4 border-top pt-3">
                <a href="{{ route('home') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Tiếp tục mua sắm</a>
                <h4 class="mb-0">Tổng tiền: <span class="text-danger fw-bold">{{ number_format($total) }} VNĐ</span></h4>
            </div>
            <div class="text-end mt-3">
                <a href="{{ route('cart.checkout') }}" class="btn btn-success btn-lg px-5 rounded-pill shadow-sm">Tiến hành Thanh toán <i class="fas fa-check"></i></a>
            </div>
        </div>
    @else
        <div class="text-center bg-white p-5 shadow-sm rounded">
            <img src="https://cdn-icons-png.flaticon.com/512/11329/11329060.png" width="150" class="mb-3 opacity-50">
            <h4 class="text-muted">Giỏ hàng của bạn đang trống</h4>
            <a href="{{ route('home') }}" class="btn btn-primary mt-3">Quay lại trang chủ</a>
        </div>
    @endif
</div>
@endsection