@extends('admin.main')
@section('content')
<div class="container-fluid">
    <h3>Thêm Danh mục mới</h3>
    <form action="{{ route('admin.categories.store') }}" method="POST" class="bg-white p-4 shadow-sm">
        @csrf
        <div class="mb-3">
            <label>Tên danh mục (VD: Giày Thể Thao, Dép Quai Hậu)</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <button class="btn btn-success">Lưu</button>
    </form>
</div>
@endsection