@extends('admin.main')
@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Thêm Thương hiệu mới</h3>
    <form action="{{ route('admin.brands.store') }}" method="POST" class="bg-white p-4 shadow-sm rounded">
        @csrf
        <div class="mb-3">
            <label>Tên Thương hiệu (VD: Nike, Adidas, Puma...)</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        
        <button type="submit" class="btn btn-success">Lưu Thương hiệu</button>
        <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
@endsection