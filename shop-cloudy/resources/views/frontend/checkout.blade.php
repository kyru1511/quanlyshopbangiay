@extends('frontend.layout')

@section('content')
<div class="container mt-5">
    <h3 class="mb-4">Thông tin đặt hàng</h3>
    <div class="row">
        <div class="col-md-7">
            <form action="{{ route('cart.placeOrder') }}" method="POST" class="bg-white p-4 shadow-sm rounded">
                @csrf
                <div class="mb-3">
                    <label>Họ và tên</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Số điện thoại</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Địa chỉ giao hàng</label>
                    <input type="text" name="address" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Ghi chú (Tùy chọn)</label>
                    <textarea name="note" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-success btn-lg w-100 mt-3">Xác nhận Đặt hàng</button>
            </form>
        </div>

        <div class="col-md-5">
            <div class="bg-light p-4 shadow-sm rounded">
                <h5 class="mb-3">Tóm tắt đơn hàng</h5>
                <ul class="list-group mb-3">
                    @php $total = 0; @endphp
                    @foreach($cart as $item)
                        @php $total += $item['price'] * $item['quantity']; @endphp
                        <li class="list-group-item d-flex justify-content-between lh-sm">
                            <div>
                                <h6 class="my-0">{{ $item['name'] }}</h6>
                                <small class="text-muted">SL: {{ $item['quantity'] }}</small>
                            </div>
                            <span class="text-muted">{{ number_format($item['price'] * $item['quantity']) }} đ</span>
                        </li>
                    @endforeach
                </ul>
                <div class="d-flex justify-content-between fw-bold text-danger fs-5 border-top pt-3">
                    <span>Tổng cộng (VNĐ)</span>
                    <span>{{ number_format($total) }} đ</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection