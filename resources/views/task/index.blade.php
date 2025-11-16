@extends('layouts.app')

@section('content')

<h2>Task List</h2>

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>

@endif

<a class="btn btn-success" href="{{ route('tasks.create') }}">Add Task</a>

<table class="table mt-5 table-bordered text-center align-middle">
    <thead class="">
        <tr>

            <th>#</th>
            <th>Title</th>
            <th>Description</th>
            <th>Image</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($tasks as $task )


        <tr>
            <td>{{ $task->id }}</td>
            <td>{{ $task->title }}</td>
            <td>{{ $task->desc }}</td>
             <td>
                @if($task->image)
                    <img style="width: 60px" src="{{ asset('storage/'.$task->image) }}">
                @else
                    N/A
                @endif
            </td>
            <td>
               <a class="btn btn-primary" href="{{ route('tasks.edit',$task->id)}}">Edit</a>

               <form action="{{ route('tasks.delete', $task->id) }}" method="POST" style="display: inline-block">
                @csrf

                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
            </form>

            </td>
        </tr>
        @endforeach
    </tbody>


</table>

{{ $tasks->links('pagination::bootstrap-5') }}



@endsection
