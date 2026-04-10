@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 py-2">
    <h3 class="fw-bold text-dark mb-0">Cập Nhật Lớp Học</h3>
    <a href="{{ route('classrooms.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Quay Lại</a>
</div>

<div class="card glass-card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('classrooms.update', $classroom->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Mã Lớp Học <span class="text-danger">*</span></label>
                <input type="text" class="form-control bg-light border-0 @error('code') is-invalid @enderror" name="code" value="{{ old('code', $classroom->code) }}" required>
                @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Tên Lớp Học <span class="text-danger">*</span></label>
                <input type="text" class="form-control bg-light border-0 @error('name') is-invalid @enderror" name="name" value="{{ old('name', $classroom->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Mô Tả</label>
                <textarea class="form-control bg-light border-0 @error('description') is-invalid @enderror" name="description" rows="3">{{ old('description', $classroom->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Trạng Thái</label>
                <select class="form-select bg-light border-0" name="status">
                    <option value="1" {{ old('status', $classroom->status) == 1 ? 'selected' : '' }}>Đang mở</option>
                    <option value="0" {{ old('status', $classroom->status) == 0 ? 'selected' : '' }}>Đã đóng</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Cập Nhật</button>
        </form>
    </div>
</div>
@endsection
