@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-5 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Add Task via Fetch API</h5>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <label class="form-label">Title</label>
                    <input type="text" id="title" class="form-control" placeholder="Enter task title">
                </div>
                <div class="mb-2">
                    <label class="form-label">Priority</label>
                    <select id="priority" class="form-select">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Category ID (1, 2, or 3)</label>
                    <input type="number" id="category_id" value="1" min="1" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Notes</label>
                    <textarea id="notes" class="form-control" rows="2"></textarea>
                </div>
                <button type="button" onclick="addTask()" class="btn btn-primary w-100">Add Task (POST /api/tasks)</button>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Tasks List (GET /api/tasks)</h5>
                <button onclick="loadTasks()" class="btn btn-sm btn-outline-light">Refresh</button>
            </div>
            <ul id="task-list" class="list-group list-group-flush">
                <li class="list-group-item text-muted">Loading tasks...</li>
            </ul>
        </div>
    </div>
</div>

<script>
async function loadTasks() {
    const res = await fetch('/api/tasks', {
        headers: { 'Accept': 'application/json' }
    });
    const tasks = await res.json();
    const list = document.getElementById('task-list');

    if (!tasks.length) {
        list.innerHTML = '<li class="list-group-item text-muted">No tasks found.</li>';
        return;
    }

    list.innerHTML = tasks.map(task => `
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <div>
                <strong>${task.title}</strong>
                <span class="badge bg-secondary ms-1">${task.category ? task.category.name : 'N/A'}</span>
                <span class="badge bg-info text-dark ms-1">${task.priority}</span>
            </div>
            <button onclick="deleteTask(${task.id})" class="btn btn-sm btn-outline-danger">Delete</button>
        </li>
    `).join('');
}

async function addTask() {
    const payload = {
        title: document.getElementById('title').value,
        priority: document.getElementById('priority').value,
        category_id: document.getElementById('category_id').value,
        notes: document.getElementById('notes').value
    };

    const res = await fetch('/api/tasks', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(payload)
    });

    if (res.status === 201) {
        document.getElementById('title').value = '';
        document.getElementById('notes').value = '';
        loadTasks();
    } else if (res.status === 422) {
        const err = await res.json();
        alert('Validation Error (422):\n' + JSON.stringify(err.errors, null, 2));
    }
}

async function deleteTask(id) {
    const res = await fetch(`/api/tasks/${id}`, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json' }
    });

    if (res.status === 204) {
        loadTasks();
    }
}

loadTasks();
</script>
@endsection
