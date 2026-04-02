@extends('layouts.app')
@section('title', 'تسجيل الدخول')
@section('content')
<div class="auth-wrapper">
    <div class="auth-card card">
        <div class="auth-logo"><i class="bi bi-check2-square"></i> TodoList</div>
        <p class="auth-subtitle">سجّل دخولك للمتابعة</p>

        @if($errors->any())
            <div class="alert alert-danger mb-3">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" novalidate>
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">البريد الإلكتروني</label>
                <input type="email" id="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" placeholder="example@email.com" autofocus>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">كلمة المرور</label>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="••••••••">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                    <label class="form-check-label small" for="remember">تذكّرني</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary-custom w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>دخول
            </button>
        </form>
        <p class="text-center mt-4 mb-0 small text-muted">
            ليس لديك حساب؟
            <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none">سجّل الآن</a>
        </p>
    </div>
</div>
@endsection