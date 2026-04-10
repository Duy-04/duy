@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card glass-card border-0 shadow-sm">
            <div class="card-body p-5">
                <h3 class="text-center mb-4 fw-bold text-dark">Đăng Ký Tài Khoản</h3>
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Họ và Tên</label>
                        <input type="text" class="form-control form-control-lg bg-light border-0 @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autofocus>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Email đăng nhập</label>
                        <input type="email" class="form-control form-control-lg bg-light border-0 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Mật khẩu</label>
                        <input type="password" class="form-control form-control-lg bg-light border-0 @error('password') is-invalid @enderror" name="password" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold">Xác nhận Mật khẩu</label>
                        <input type="password" class="form-control form-control-lg bg-light border-0" name="password_confirmation" required>
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-success btn-lg rounded-pill shadow-sm">Tạo Tài Khoản</button>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('login') }}" class="text-decoration-none">Đã có tài khoản? Đăng nhập</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
