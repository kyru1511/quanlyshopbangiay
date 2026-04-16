@extends('admin.main')
@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Thêm Slide Mới</h3>
    <form action="{{ route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 shadow-sm rounded">
        @csrf
        <div class="mb-3">
            <label>Tiêu đề (Tùy chọn)</label>
            <input type="text" name="title" class="form-control" placeholder="VD: Khuyến mãi mùa hè">
        </div>
        <div class="mb-3">
            <label>Ảnh Slide (Nên chọn ảnh ngang, tỷ lệ 16:9)</label>
            <input type="file" name="image" class="form-control" required accept="image/*">
        </div>
        <div class="mb-3">
            <label>Trạng thái</label>
            <select name="status" class="form-control">
                <option value="1">Hiển thị</option>
                <option value="0">Ẩn</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Lưu Slide</button>
        <a href="{{ route('admin.sliders.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
@endsection