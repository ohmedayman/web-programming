@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <form method="GET" action="{{ route('tasks.index') }}" class="d-flex flex-wrap gap-2">
        <select name="category" class="form-select w-auto">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>

        <select name="status" class="form-select w-auto">
            <option value="">All Status</option>
            <option value="open" @selected(request('status') == 'open')>Open</option>
            <option value="done" @selected(request('status') == 'done')>Done</option>
        </select>

        <button type="submit" class="btn btn-secondary">Filter</button>
        @if(request()->hasAny(['category', 'status']))
            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
    </form>

    <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Add New Task</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 bg-white">
            <thead class="table-dark">
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Priority</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                    <tr class="{{ $task->completed ? 'table-success' : '' }}">
                        <td>
                            <a href="{{ route('tasks.show', $task) }}" class="text-decoration-none fw-semibold">
                                {{ $task->title }}
                            </a>
                        </td>
                        <td><span class="badge bg-secondary">{{ $task->category->name }}</span></td>
                        <td>
                            @php
                                $badge = match($task->priority) {
                                    'high' => 'danger',
                                    'medium' => 'warning text-dark',
                                    'low' => 'info text-dark',
                                };
                            @endphp
                            <span class="badge bg-{{ $badge }}">{{ ucfirst($task->priority) }}</span>
                        </td>
                        <td>{{ $task->due_date ? $task->due_date->format('Y-m-d') : '—' }}</td>
                        <td>
                            <span class="badge bg-{{ $task->completed ? 'success' : 'secondary' }}">
                                {{ $task->completed ? 'Done' : 'Open' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                        Toggle done
                                    </button>
                                </form>
                                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Delete this task?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No tasks found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $tasks->links() }}
</div>
@endsection
