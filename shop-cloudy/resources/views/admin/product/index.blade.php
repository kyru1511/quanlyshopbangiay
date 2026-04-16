@extends('admin.main')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h3>Quản lý Sản phẩm</h3>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Thêm sản phẩm</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $sp)
            <tr>
                <td>{{ $sp->id }}</td>
                <td>
                    <img src="{{ asset('storage/products/' . $sp->image) }}" width="60" alt="Ảnh giày">
                </td>
                <td>{{ $sp->name }}</td>
                <td>{{ $sp->category->name ?? 'N/A' }}</td>
                <td>{{ number_format($sp->price) }} đ</td>
                <td>
                    @if($sp->status == 1)
                        <span class="badge bg-success">Hiển thị</span>
                    @else
                        <span class="badge bg-secondary">Đã ẩn</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.products.edit', $sp->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                    
                    <form action="{{ route('admin.products.destroy', $sp->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection