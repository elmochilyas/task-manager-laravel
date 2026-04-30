@extends('layouts.app')

@push('styles')
<style>
    .stats-card {
        border-radius: 16px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
    }
    .stats-card.pending::before { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
    .stats-card.in-progress::before { background: linear-gradient(90deg, #3b82f6, #60a5fa); }
    .stats-card.completed::before { background: linear-gradient(90deg, #10b981, #34d399); }
    .stats-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    }
    .stats-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    .stats-icon.pending { background: rgba(245, 158, 11, 0.15); color: #f59e0b; }
    .stats-icon.in-progress { background: rgba(59, 130, 246, 0.15); color: #3b82f6; }
    .stats-icon.completed { background: rgba(16, 185, 129, 0.15); color: #10b981; }
    .task-row:hover {
        background: #f8fafc;
    }
    .status-select {
        min-width: 130px;
        border-radius: 8px;
        padding: 0.35rem 0.5rem;
        font-size: 0.8rem;
    }
    .action-btns {
        display: flex;
        gap: 0.375rem;
        justify-content: flex-end;
    }
    .action-btns .btn {
        padding: 0.3rem 0.6rem;
        font-size: 0.8rem;
        transition: all 0.15s ease;
    }
    .action-btns .btn:hover {
        transform: scale(1.1);
    }
    .action-btns .btn-delete:hover {
        background: #fee2e2;
        border-color: #fecaca;
        color: #dc2626;
    }
    .empty-state {
        padding: 4rem 2rem;
    }
    .table-card {
        border-radius: 16px;
        overflow: hidden;
    }
    .category-badge {
        font-size: 0.7rem;
        padding: 0.25rem 0.6rem;
    }
    .task-title {
        font-weight: 600;
        color: #1e293b;
    }
    .task-desc {
        font-size: 0.8rem;
        color: #94a3b8;
    }
    .empty-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .empty-icon i {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .btn-new-task {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        box-shadow: 0 2px 10px rgba(102, 126, 234, 0.3);
    }
    .btn-new-task:hover {
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title mb-0">My Tasks</h1>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>New Task
        </a>
    </div>

    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="card stats-card pending h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stats-icon pending me-3">
                        <i class="bi bi-clock"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small text-uppercase fw-semibold">Pending</h6>
                        <h2 class="mb-0 fw-bold fs-3">{{ auth()->user()->tasks()->where('status', 'pending')->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stats-card in-progress h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stats-icon in-progress me-3">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small text-uppercase fw-semibold">In Progress</h6>
                        <h2 class="mb-0 fw-bold fs-3">{{ auth()->user()->tasks()->where('status', 'in_progress')->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stats-card completed h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stats-icon completed me-3">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small text-uppercase fw-semibold">Completed</h6>
                        <h2 class="mb-0 fw-bold fs-3">{{ auth()->user()->tasks()->where('status', 'completed')->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(auth()->user()->tasks()->count() > 0)
    <div class="card table-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $task)
                        <tr class="task-row">
                            <td class="ps-4 py-3">
                                <div class="task-title">{{ $task->title }}</div>
                                @if ($task->description)
                                    <div class="task-desc">{{ Str::limit($task->description, 60) }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary category-badge">{{ $task->category->name }}</span>
                            </td>
                            <td>
                                <form action="{{ route('tasks.update', $task) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="form-select form-select-sm status-select" onchange="this.form.submit()">
                                        <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>To Do</option>
                                        <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>Done</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <small class="text-muted">{{ $task->created_at->format('M d, Y') }}</small>
                            </td>
                            <td class="text-end pe-4">
                                <div class="action-btns">
                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-secondary btn-sm btn-delete" onclick="return confirm('Delete this task?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <p class="text-muted mb-0">No tasks found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">
        {{ $tasks->links() }}
    </div>
    @else
    <div class="card">
        <div class="empty-state text-center">
            <div class="mb-4">
                <div class="empty-icon mx-auto">
                    <i class="bi bi-inbox" style="font-size: 3.5rem;"></i>
                </div>
            </div>
            <h4 class="fw-semibold text-dark mb-2">No tasks yet</h4>
            <p class="text-muted mb-4">Create your first task to get started!</p>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Create Task
            </a>
        </div>
    </div>
    @endif
</div>
@endsection