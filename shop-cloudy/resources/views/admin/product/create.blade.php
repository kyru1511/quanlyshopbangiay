@extends('admin.main')
@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Thêm Sản Phẩm Mới</h3>
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 shadow-sm rounded">
        @csrf <div class="row">
            <div class="col-md-6 mb-3">
                <label>Tên sản phẩm</label>
                <input type="text" name="name" class="form-control" required placeholder="VD: Nike Air Force 1">
            </div>
            <div class="col-md-6 mb-3">
                <label>Giá (VNĐ)</label>
                <input type="number" name="price" class="form-control" required>
            </div>
            
            <div class="col-md-6 mb-3">
                <label>Danh mục (Giày/Dép)</label>
                <select name="category_id" class="form-control">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Thương hiệu</label>
                <select name="brand_id" class="form-control">
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-12 mb-3">
                <label>Ảnh đại diện</label>
                <input type="file" name="image" class="form-control" required accept="image/*">
            </div>

            <div class="col-md-12 mb-3">
                <label>Mô tả chi tiết</label>
                <textarea name="description" rows="4" class="form-control"></textarea>
            </div>

            <div class="col-md-12 mb-3">
                <label>Trạng thái</label>
                <select name="status" class="form-control">
                    <option value="1">Hiển thị</option>
                    <option value="0">Ẩn</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Lưu Sản Phẩm</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
@endsection