@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 mt-4">
    <h2>My Tasks</h2>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Add New Task</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Title</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Deadline</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $task)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $task->title }}</td>
                            <td class="text-muted">{{ Str::limit($task->description, 50) }}</td>
                            <td>
                                @if($task->status === 'completed')
                                    <span class="badge bg-success rounded-pill px-3 py-2">Completed</span>
                                @else
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Pending</span>
                                @endif
                            </td>
                            <td>{{ $task->deadline ? \Carbon\Carbon::parse($task->deadline)->format('M d, Y') : 'No deadline' }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-secondary me-2">Edit</a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this task?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                No tasks found. Create one to get started!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
