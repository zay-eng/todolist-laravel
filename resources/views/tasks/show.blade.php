@extends('layouts.app')
@section('title', $task->title)
@section('content')

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-7">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('tasks.index') }}" class="btn-icon">
                <i class="bi bi-arrow-right"></i>
            </a>
            <h1 class="fw-bold mb-0" style="font-size:1.5rem;">
                <i class="bi bi-eye text-primary me-2"></i>تفاصيل المهمة
            </h1>
        </div>

        <div class="card p-4">
            {{-- Title --}}
            <div class="d-flex gap-3 mb-3">
                <div class="priority-bar {{ $task->priority }}"></div>
                <div class="flex-grow-1">
                    <h2 class="fw-bold mb-2" style="font-size:1.3rem; {{ $task->status === 'completed' ? 'text-decoration:line-through;color:var(--text-muted)' : '' }}">
                        {{ $task->title }}
                    </h2>
                    <div class="d-flex gap-2 flex-wrap">
                        <span class="badge-status badge-{{ $task->status }}">{{ $task->status_label }}</span>
                        <span class="badge-priority badge-{{ $task->priority }}">{{ $task->priority_label }}</span>
                    </div>
                </div>
            </div>

            {{-- Description --}}
            @if($task->description)
            <div class="mb-3 p-3" style="background:var(--bg);border-radius:10px;">
                <div class="small fw-bold text-muted mb-1"><i class="bi bi-card-text me-1"></i>الوصف</div>
                <p class="mb-0" style="line-height:1.8;white-space:pre-wrap;">{{ $task->description }}</p>
            </div>
            @endif

            {{-- Dates --}}
            <div class="row g-2 mb-4">
                <div class="col-6">
                    <div class="p-3 text-center" style="background:var(--bg);border-radius:10px;">
                        <div class="text-muted small"><i class="bi bi-calendar-plus me-1"></i>تاريخ الإنشاء</div>
                        <div class="fw-bold mt-1">{{ $task->created_at->format('Y/m/d') }}</div>
                        <div class="text-muted" style="font-size:.78rem;">{{ $task->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 text-center" style="background:var(--bg);border-radius:10px;">
                        <div class="text-muted small"><i class="bi bi-calendar-event me-1"></i>تاريخ الاستحقاق</div>
                        @if($task->due_date)
                            <div class="fw-bold mt-1 {{ $task->due_date->isPast() && $task->status !== 'completed' ? 'text-danger' : '' }}">
                                {{ $task->due_date->format('Y/m/d') }}
                            </div>
                            @if($task->due_date->isPast() && $task->status !== 'completed')
                                <span class="badge bg-danger" style="font-size:.72rem;">متأخرة!</span>
                            @endif
                        @else
                            <div class="text-muted mt-1">غير محدد</div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Toggle Status --}}
            <div class="mb-4 p-3" style="background:var(--bg);border-radius:10px;">
                <div class="small fw-bold text-muted mb-2"><i class="bi bi-arrow-repeat me-1"></i>تغيير الحالة</div>
                <form action="{{ route('tasks.toggleStatus', $task) }}" method="POST" class="d-flex gap-2 flex-wrap">
                    @csrf @method('PATCH')
                    @foreach(['pending' => '⏳ قيد الانتظار', 'in_progress' => '▶️ قيد التنفيذ', 'completed' => '✅ مكتملة'] as $val => $label)
                        <button type="submit" name="status" value="{{ $val }}" class="btn btn-sm fw-bold"
                            style="border-radius:8px;font-size:.82rem;font-family:'Cairo',sans-serif;
                                   {{ $task->status === $val
                                        ? 'background:var(--primary);color:#fff;border:none;'
                                        : 'background:transparent;border:1.5px solid var(--border);color:var(--text-muted);' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </form>
            </div>

            {{-- Actions --}}
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('tasks.edit', $task) }}" class="btn-primary-custom">
                    <i class="bi bi-pencil me-2"></i>تعديل
                </a>
                <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                      onsubmit="return confirm('هل أنت متأكد من حذف هذه المهمة؟')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger fw-bold" style="border-radius:10px;font-family:'Cairo',sans-serif;">
                        <i class="bi bi-trash me-2"></i>حذف
                    </button>
                </form>
                <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary fw-bold" style="border-radius:10px;">
                    <i class="bi bi-arrow-right me-2"></i>العودة
                </a>
            </div>
        </div>
    </div>
</div>

@endsection