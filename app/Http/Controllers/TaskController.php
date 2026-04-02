<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // ─── Index ────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Task::forUser(Auth::id())
            ->byStatus($request->status)
            ->byPriority($request->priority)
            ->search($request->search)
            ->latest();

        $tasks = $query->paginate(10)->withQueryString();

        $stats = [
            'total'       => Task::forUser(Auth::id())->count(),
            'pending'     => Task::forUser(Auth::id())->where('status', 'pending')->count(),
            'in_progress' => Task::forUser(Auth::id())->where('status', 'in_progress')->count(),
            'completed'   => Task::forUser(Auth::id())->where('status', 'completed')->count(),
        ];

        return view('tasks.index', compact('tasks', 'stats'));
    }

    // ─── Create ───────────────────────────────────────────────────
    public function create()
    {
        return view('tasks.create');
    }

    // ─── Store ────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status'      => ['required', 'in:pending,in_progress,completed'],
            'priority'    => ['required', 'in:low,medium,high'],
            'due_date'    => ['nullable', 'date', 'after_or_equal:today'],
        ], [
            'title.required'          => 'عنوان المهمة مطلوب.',
            'title.max'               => 'العنوان يجب أن يكون 255 حرفًا كحد أقصى.',
            'status.required'         => 'الحالة مطلوبة.',
            'status.in'               => 'قيمة الحالة غير صالحة.',
            'priority.required'       => 'الأولوية مطلوبة.',
            'priority.in'             => 'قيمة الأولوية غير صالحة.',
            'due_date.date'           => 'تاريخ الاستحقاق غير صالح.',
            'due_date.after_or_equal' => 'تاريخ الاستحقاق يجب أن يكون اليوم أو بعده.',
        ]);

        $validated['user_id'] = Auth::id();
        Task::create($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'تم إنشاء المهمة بنجاح! 🎉');
    }

    // ─── Show ─────────────────────────────────────────────────────
    public function show(Task $task)
    {
        $this->authorizeTask($task);
        return view('tasks.show', compact('task'));
    }

    // ─── Edit ─────────────────────────────────────────────────────
    public function edit(Task $task)
    {
        $this->authorizeTask($task);
        return view('tasks.edit', compact('task'));
    }

    // ─── Update ───────────────────────────────────────────────────
    public function update(Request $request, Task $task)
    {
        $this->authorizeTask($task);

        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status'      => ['required', 'in:pending,in_progress,completed'],
            'priority'    => ['required', 'in:low,medium,high'],
            'due_date'    => ['nullable', 'date'],
        ], [
            'title.required'    => 'عنوان المهمة مطلوب.',
            'title.max'         => 'العنوان يجب أن يكون 255 حرفًا كحد أقصى.',
            'status.required'   => 'الحالة مطلوبة.',
            'status.in'         => 'قيمة الحالة غير صالحة.',
            'priority.required' => 'الأولوية مطلوبة.',
            'priority.in'       => 'قيمة الأولوية غير صالحة.',
            'due_date.date'     => 'تاريخ الاستحقاق غير صالح.',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'تم تحديث المهمة بنجاح! ✅');
    }

    // ─── Destroy ──────────────────────────────────────────────────
    public function destroy(Task $task)
    {
        $this->authorizeTask($task);
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'تم حذف المهمة بنجاح.');
    }

    // ─── Toggle Status ────────────────────────────────────────────
    public function toggleStatus(Request $request, Task $task)
    {
        $this->authorizeTask($task);

        $request->validate([
            'status' => ['required', 'in:pending,in_progress,completed'],
        ]);

        $task->update(['status' => $request->status]);

        return back()->with('success', 'تم تحديث حالة المهمة.');
    }

    // ─── Private Helper ───────────────────────────────────────────
    private function authorizeTask(Task $task): void
    {
        if (!$task->isOwnedBy(Auth::id())) {
            abort(403, 'غير مصرح لك بالوصول إلى هذه المهمة.');
        }
    }
}