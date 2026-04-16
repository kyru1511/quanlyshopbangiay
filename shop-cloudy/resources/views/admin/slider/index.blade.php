@extends('admin.main')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h3>Quản lý Slide Bar</h3>
        <a href="{{ route('admin.sliders.create') }}" class="btn btn-primary">Thêm Slide</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Ảnh Slider</th>
                <th>Tiêu đề</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sliders as $slide)
            <tr>
                <td>{{ $slide->id }}</td>
                <td><img src="{{ asset('storage/sliders/' . $slide->image) }}" height="80" alt="Slide"></td>
                <td>{{ $slide->title }}</td>
                <td>
                    {!! $slide->status == 1 ? '<span class="badge bg-success">Hiện</span>' : '<span class="badge bg-secondary">Ẩn</span>' !!}
                </td>
                <td>
                    <form action="{{ route('admin.sliders.destroy', $slide->id) }}" method="POST" onsubmit="return confirm('Xóa slide này?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection