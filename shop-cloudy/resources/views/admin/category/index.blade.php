@extends('admin.main')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h3>Danh mục (Giày/Dép)</h3>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Thêm mới</a>
    </div>
    <table class="table table-white bg-white shadow-sm">
        <thead>
            <tr><th>ID</th><th>Tên danh mục</th><th>Hành động</th></tr>
        </thead>
        <tbody>
            @foreach($categories as $cat)
            <tr>
                <td>{{ $cat->id }}</td>
                <td>{{ $cat->name }}</td>
                <td>
                    <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Xóa</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection