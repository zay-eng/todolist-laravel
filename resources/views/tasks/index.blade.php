@extends('layouts.app')
@section('title', 'مهامي')
@section('content')

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="fw-bold mb-0" style="font-size:1.6rem;">
            <i class="bi bi-list-task text-primary me-2"></i>مهامي
        </h1>
        <p class="text-muted small mb-0 mt-1">مرحباً، {{ Auth::user()->name }}</p>
    </div>
    <a href="{{ route('tasks.create') }}" class="btn-primary-custom">
        <i class="bi bi-plus-lg me-1"></i>مهمة جديدة
    </a>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card stat-all">
            <i class="bi bi-grid stat-icon"></i>
            <div class="stat-num">{{ $stats['total'] }}</div>
            <div class="stat-label">إجمالي المهام</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-pending">
            <i class="bi bi-hourglass-split stat-icon"></i>
            <div class="stat-num">{{ $stats['pending'] }}</div>
            <div class="stat-label">قيد الانتظار</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-progress">
            <i class="bi bi-play-circle stat-icon"></i>
            <div class="stat-num">{{ $stats['in_progress'] }}</div>
            <div class="stat-label">قيد التنفيذ</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-completed">
            <i class="bi bi-check-circle stat-icon"></i>
            <div class="stat-num">{{ $stats['completed'] }}</div>
            <div class="stat-label">مكتملة</div>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="filter-bar mb-4">
    <form action="{{ route('tasks.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-12 col-md-5">
            <label class="form-label small mb-1">بحث</label>
            <div class="input-group">
                <span class="input-group-text bg-white" style="border:1.5px solid var(--border); border-left:none; border-radius:10px 0 0 10px;">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" name="search" class="form-control" style="border-right:none; border-radius:0 10px 10px 0;"
                       placeholder="ابحث عن مهمة..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small mb-1">الحالة</label>
            <select name="status" class="form-select">
                <option value="">جميع الحالات</option>
                <option value="pending"     {{ request('status') == 'pending'     ? 'selected' : '' }}>قيد الانتظار</option>
                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>قيد التنفيذ</option>
                <option value="completed"   {{ request('status') == 'completed'   ? 'selected' : '' }}>مكتملة</option>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-1">الأولوية</label>
            <select name="priority" class="form-select">
                <option value="">الكل</option>
                <option value="high"   {{ request('priority') == 'high'   ? 'selected' : '' }}>عالية</option>
                <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>متوسطة</option>
                <option value="low"    {{ request('priority') == 'low'    ? 'selected' : '' }}>منخفضة</option>
            </select>
        </div>
        <div class="col-12 col-md-2 d-flex gap-2">
            <button type="submit" class="btn-primary-custom flex-fill text-center">
                <i class="bi bi-funnel me-1"></i>فلتر
            </button>
            @if(request()->hasAny(['search','status','priority']))
                <a href="{{ route('tasks.index') }}" class="btn-icon" title="مسح">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Tasks List --}}
@if($tasks->isEmpty())
    <div class="empty-state">
        <i class="bi bi-inbox"></i>
        @if(request()->hasAny(['search','status','priority']))
            <p>لا توجد مهام تطابق بحثك.</p>
            <a href="{{ route('tasks.index') }}" class="btn-primary-custom mt-2">عرض جميع المهام</a>
        @else
            <p>لا توجد مهام بعد. أنشئ مهمتك الأولى!</p>
            <a href="{{ route('tasks.create') }}" class="btn-primary-custom mt-2">
                <i class="bi bi-plus-lg me-1"></i>مهمة جديدة
            </a>
        @endif
    </div>
@else
    <div class="d-flex flex-column gap-3">
        @foreach($tasks as $task)
        <div class="task-card {{ $task->status === 'completed' ? 'completed-task' : '' }}">
            <div class="priority-bar {{ $task->priority }}"></div>
            <div class="flex-grow-1">
                <div class="d-flex flex-wrap align-items-start justify-content-between gap-2">
                    <div>
                        <div class="task-title">{{ $task->title }}</div>
                        @if($task->description)
                            <div class="task-desc">{{ Str::limit($task->description, 100) }}</div>
                        @endif
                    </div>
                    <div class="task-actions">
                        <a href="{{ route('tasks.show', $task) }}" class="btn-icon" title="عرض">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('tasks.edit', $task) }}" class="btn-icon" title="تعديل">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                              onsubmit="return confirm('هل أنت متأكد من حذف هذه المهمة؟')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-icon danger" title="حذف">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <div class="task-meta">
                    <span class="badge-status badge-{{ $task->status }}">{{ $task->status_label }}</span>
                    <span class="badge-priority badge-{{ $task->priority }}">{{ $task->priority_label }}</span>
                    @if($task->due_date)
                        <span class="{{ $task->due_date->isPast() && $task->status !== 'completed' ? 'text-danger fw-bold' : '' }}">
                            <i class="bi bi-calendar3 me-1"></i>{{ $task->due_date->format('Y/m/d') }}
                            @if($task->due_date->isPast() && $task->status !== 'completed')
                                <span class="badge bg-danger ms-1" style="font-size:.7rem;">متأخرة</span>
                            @endif
                        </span>
                    @endif
                    <span class="ms-auto"><i class="bi bi-clock me-1"></i>{{ $task->created_at->diffForHumans() }}</span>
                </div>
                <div class="mt-2">
                    <form action="{{ route('tasks.toggleStatus', $task) }}" method="POST" class="d-inline">
                        @csrf @method('PATCH')
                        @if($task->status !== 'completed')
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="btn btn-sm fw-bold"
                                style="border-radius:8px;font-size:.78rem;border:1.5px solid #43D9A2;color:#065F46;padding:3px 12px;background:transparent;font-family:'Cairo',sans-serif;">
                                <i class="bi bi-check2 me-1"></i>إتمام
                            </button>
                        @else
                            <input type="hidden" name="status" value="pending">
                            <button type="submit" class="btn btn-sm fw-bold"
                                style="border-radius:8px;font-size:.78rem;border:1.5px solid var(--border);color:var(--text-muted);padding:3px 12px;background:transparent;font-family:'Cairo',sans-serif;">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>إعادة فتح
                            </button>
                        @endif
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($tasks->hasPages())
        <div class="d-flex justify-content-center mt-4">{{ $tasks->links() }}</div>
    @endif
    <p class="text-muted text-center small mt-2">
        عرض {{ $tasks->firstItem() }}–{{ $tasks->lastItem() }} من {{ $tasks->total() }} مهمة
    </p>
@endif

@endsection