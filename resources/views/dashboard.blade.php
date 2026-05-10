@extends('layouts.app')

@section('content')
<div class="row mt-4">
    <div class="col-12">
        <h2 class="mb-4">Welcome, {{ Auth::user()->fname }}!</h2>
    </div>
    
    <div class="col-md-4">
        <div class="card text-center mb-4">
            <div class="card-body">
                <h5 class="card-title text-muted">Total Tasks</h5>
                <h1 class="display-4">{{ Auth::user()->tasks->count() }}</h1>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center mb-4">
            <div class="card-body">
                <h5 class="card-title text-muted">Pending Tasks</h5>
                <h1 class="display-4">{{ Auth::user()->tasks->where('status', 'pending')->count() }}</h1>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center mb-4">
            <div class="card-body">
                <h5 class="card-title text-muted">Completed Tasks</h5>
                <h1 class="display-4 text-success">{{ Auth::user()->tasks->where('status', 'completed')->count() }}</h1>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12 text-center mt-4">
        <a href="{{ route('tasks.index') }}" class="btn btn-primary btn-lg">View All Tasks</a>
        <a href="{{ route('tasks.create') }}" class="btn btn-outline-primary btn-lg ms-2">Add New Task</a>
    </div>
</div>
@endsection
