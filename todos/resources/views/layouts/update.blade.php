<!-- @extends('layouts.main')

@push('head')
<title>Update Todo App</title>
@endpush

@section('main-section')
<div class="container">

<div class="d-flex justify-content-between align-items-center my-5">
<div class="h2">Update Todo</div>
<a href="{{route('todo.home')}}" class="btn btn-primary btn-lg">Back</a>
</div>

<div class="card">
<div class="card-body">

<form action="{{route('todo.update',$todo->id)}}" method="post">
@csrf

<label class="form-label mt-4">Name</label>
<input type="text" name="name" class="form-control" value="{{$todo->name}}">

<label class="form-label mt-4">Work</label>
<input type="text" name="work" class="form-control" value="{{$todo->work}}">

<label class="form-label mt-4">Due Date</label>
<input type="text" name="dueDate" class="form-control" value="{{$todo->dueDate}}">

<button class="btn btn-success btn-lg mt-4">Update Todo</button>

</form>

</div>
</div>

</div>
@endsection -->






@extends('layouts.main')

@push('head')
<title>Update Todo App</title>
@endpush

@section('main-section')
<div class="container">

<div class="d-flex justify-content-between align-items-center my-5">
    <div class="h2">Update Todo</div>
    <a href="{{route('todo.home')}}" class="btn btn-primary btn-lg">Back</a>
</div>

<div class="card">
<div class="card-body">

<!-- ✅ Added @method('PUT') -->
<form action="{{ route('todo.update', $todo->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label class="form-label mt-4">Name</label>
    <input type="text" name="name" class="form-control" value="{{ $todo->name }}">

    <label class="form-label mt-4">Work</label>
    <input type="text" name="work" class="form-control" value="{{ $todo->work }}">

    <label class="form-label mt-4">Due Date</label>
    <input type="date" name="dueDate" class="form-control" value="{{ $todo->dueDate }}">

    <button class="btn btn-success btn-lg mt-4">Update Todo</button>

</form>

</div>
</div>

</div>
@endsection