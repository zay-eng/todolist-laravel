@extends('layouts.app')
@section('title', 'مهمة جديدة')
@section('content')

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('tasks.index') }}" class="btn-icon">
                <i class="bi bi-arrow-right"></i>
            </a>
            <div>
                <h1 class="fw-bold mb-0" style="font-size:1.5rem;">
                    <i class="bi bi-plus-circle text-primary me-2"></i>مهمة جديدة
                </h1>
                <p class="text-muted small mb-0">أضف مهمة جديدة إلى قائمتك</p>
            </div>
        </div>

        <div class="card p-4">
            @if($errors->any())
                <div class="alert alert-danger mb-3">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>يرجى تصحيح الأخطاء التالية:
                    <ul class="mb-0 mt-1 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('tasks.store') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label">عنوان المهمة <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title"
                           class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title') }}" placeholder="أدخل عنوان المهمة..." autofocus>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">الوصف</label>
                    <textarea id="description" name="description" rows="4"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="وصف تفصيلي (اختياري)...">{{ old('description') }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label for="status" class="form-label">الحالة <span class="text-danger">*</span></label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="pending"     {{ old('status','pending') == 'pending'     ? 'selected' : '' }}>⏳ قيد الانتظار</option>
                            <option value="in_progress" {{ old('status') == 'in_progress'            ? 'selected' : '' }}>▶️ قيد التنفيذ</option>
                            <option value="completed"   {{ old('status') == 'completed'              ? 'selected' : '' }}>✅ مكتملة</option>
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6">
                        <label for="priority" class="form-label">الأولوية <span class="text-danger">*</span></label>
                        <select id="priority" name="priority" class="form-select @error('priority') is-invalid @enderror">
                            <option value="low"    {{ old('priority') == 'low'             ? 'selected' : '' }}>🟢 منخفضة</option>
                            <option value="medium" {{ old('priority','medium') == 'medium' ? 'selected' : '' }}>🟡 متوسطة</option>
                            <option value="high"   {{ old('priority') == 'high'            ? 'selected' : '' }}>🔴 عالية</option>
                        </select>
                        @error('priority')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="due_date" class="form-label">تاريخ الاستحقاق</label>
                    <input type="date" id="due_date" name="due_date"
                           class="form-control @error('due_date') is-invalid @enderror"
                           value="{{ old('due_date') }}" min="{{ date('Y-m-d') }}">
                    @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-custom flex-fill text-center">
                        <i class="bi bi-plus-lg me-2"></i>إنشاء المهمة
                    </button>
                    <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary fw-bold" style="border-radius:10px;">
                        إلغاء
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection