@extends('layouts.app')

@section('content')

<h2>Add New Task</h2>

<form method="POST" action="{{ route('tasks.store') }}" enctype="multipart/form-data">

    @csrf

    <div>
        <label for="">Title</label>
        <input class="form-control" type="text" id="" required name="title">
    </div>

    <div>
        <label  for="">Description</label>

        <textarea class="form-control" name="desc" id=""></textarea>
    </div>
    <div>
        <label  for="">Image</label>

        <input type="file" class="form-control" name="image" id="">
    </div>

    <button class="btn btn-primary mt-4">Submit</button>

</form>

@endsection
