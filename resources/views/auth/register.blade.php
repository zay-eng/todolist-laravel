@extends('layouts.app')
@section('title', 'إنشاء حساب')
@section('content')
<div class="auth-wrapper">
    <div class="auth-card card">
        <div class="auth-logo"><i class="bi bi-check2-square"></i> TodoList</div>
        <p class="auth-subtitle">أنشئ حسابك مجاناً</p>

        @if($errors->any())
            <div class="alert alert-danger mb-3">
                <i class="bi bi-exclamation-circle-fill me-2"></i>يرجى تصحيح الأخطاء أدناه.
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" novalidate>
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">الاسم الكامل</label>
                <input type="text" id="name" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" placeholder="أحمد محمد" autofocus>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">البريد الإلكتروني</label>
                <input type="email" id="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" placeholder="example@email.com">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">كلمة المرور</label>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="8 أحرف على الأقل">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="form-control" placeholder="أعد كتابة كلمة المرور">
            </div>
            <button type="submit" class="btn btn-primary-custom w-100">
                <i class="bi bi-person-plus me-2"></i>إنشاء الحساب
            </button>
        </form>
        <p class="text-center mt-4 mb-0 small text-muted">
            لديك حساب؟
            <a href="{{ route('login') }}" class="text-primary fw-bold text-decoration-none">سجّل الدخول</a>
        </p>
    </div>
</div>
@endsection