@extends('layouts.app')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 650px;">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ $task->title }}</h5>
        <span class="badge bg-{{ $task->completed ? 'success' : 'secondary' }}">
            {{ $task->completed ? 'Done' : 'Open' }}
        </span>
    </div>
    <div class="card-body">
        <p><strong>Category:</strong> {{ $task->category->name }}</p>
        <p><strong>Priority:</strong> {{ ucfirst($task->priority) }}</p>
        <p><strong>Due Date:</strong> {{ $task->due_date ? $task->due_date->format('Y-m-d') : 'None' }}</p>
        <p><strong>Notes:</strong><br>{{ $task->notes ?: 'No notes provided.' }}</p>
    </div>
    <div class="card-footer d-flex justify-content-between">
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Back</a>
        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-primary">Edit Task</a>
    </div>
</div>
@endsection
