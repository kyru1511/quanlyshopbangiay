@extends('admin.main')
@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Sửa Sản Phẩm: {{ $product->name }}</h3>
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 shadow-sm rounded">
        @csrf
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Tên sản phẩm</label>
                <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Giá (VNĐ)</label>
                <input type="number" name="price" class="form-control" value="{{ $product->price }}" required>
            </div>
            
            <div class="col-md-6 mb-3">
                <label>Danh mục</label>
                <select name="category_id" class="form-control">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Thương hiệu</label>
                <select name="brand_id" class="form-control">
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-12 mb-3">
                <label>Ảnh đại diện mới (Bỏ trống nếu giữ nguyên ảnh cũ)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <div class="mt-2">
                    <img src="{{ asset('storage/products/' . $product->image) }}" width="100" alt="Ảnh hiện tại">
                </div>
            </div>

            <div class="col-md-12 mb-3">
                <label>Mô tả chi tiết</label>
                <textarea name="description" rows="4" class="form-control">{{ $product->description }}</textarea>
            </div>

            <div class="col-md-12 mb-3">
                <label>Trạng thái</label>
                <select name="status" class="form-control">
                    <option value="1" {{ $product->status == 1 ? 'selected' : '' }}>Hiển thị</option>
                    <option value="0" {{ $product->status == 0 ? 'selected' : '' }}>Ẩn</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Cập nhật</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
@endsection