@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card glass-card border-0">
            <div class="card-body p-5">
                <h3 class="text-center mb-4 fw-bold text-dark">Đăng Nhập</h3>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Email tĩnh</label>
                        <input type="email" class="form-control form-control-lg bg-light border-0 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold">Mật khẩu</label>
                        <input type="password" class="form-control form-control-lg bg-light border-0" name="password" required>
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow-sm">Đăng Nhập</button>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('register') }}" class="text-decoration-none">Chưa có tài khoản? Đăng ký ngay</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
