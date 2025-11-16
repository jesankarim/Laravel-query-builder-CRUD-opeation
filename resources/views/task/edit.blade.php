@extends('layouts.app')

@section('content')



<h2>Update Task</h2>

<form method="POST" action="{{ route('tasks.update',$task->id) }}" enctype="multipart/form-data">

    @csrf

    <div>
        <label for="">Title</label>
        <input class="form-control" value="{{ $task->title }}" type="text" id="" required name="title">
    </div>

    <div>
        <label  for="">Description</label>

        <textarea class="form-control" name="desc" id="">{{ $task->desc }}</textarea>
    </div>
    <div>
        <label  for="">Image</label>

        <input type="file" class="form-control" name="image" id="">

        @if ($task->image)
        <img style="width: 100px" src="{{ asset('storage/'.$task->image) }}" alt="">
        @endif
    </div>

    <button class="btn btn-primary mt-4">Update</button>

</form>

@endsection



