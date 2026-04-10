@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 py-2">
    <h3 class="fw-bold text-dark mb-0">Quản lý Lớp học</h3>
    <a href="{{ route('classrooms.create') }}" class="btn btn-success rounded-pill shadow-sm px-4">+ Thêm Mới</a>
</div>

<div class="card glass-card border-0 mb-4 overflow-hidden shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0 border-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Mã Lớp</th>
                    <th>Tên Lớp</th>
                    <th>Trạng Thái</th>
                    <th class="text-end pe-4">Hành Động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classrooms as $cls)
                <tr>
                    <td class="ps-4"><span class="badge bg-primary text-white p-2 rounded-pill">{{ $cls->code }}</span></td>
                    <td class="fw-semibold text-secondary">{{ $cls->name }}</td>
                    <td>
                        @if($cls->status)
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill"><i class="bi bi-circle-fill small me-1"></i>Đang mở</span>
                        @else
                            <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2 rounded-pill">Đã đóng</span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <a href="{{ route('classrooms.edit', $cls->id) }}" class="btn btn-sm btn-light text-primary fw-semibold rounded-3 me-2 px-3">Sửa</a>
                        <form action="{{ route('classrooms.destroy', $cls->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn chắc chắn muốn xóa lớp học này không?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-light text-danger fw-semibold rounded-3 px-3">Xóa</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-5 text-muted"><h4>📭</h4><p>Chưa có lớp học nào trong hệ thống.</p></td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $classrooms->links('pagination::bootstrap-5') }}
</div>
@endsection
