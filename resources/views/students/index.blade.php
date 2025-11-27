@extends('layout')

@section('content')
<h2 class="mb-3">Student List</h2>

<a href="{{ route('students.create') }}" class="btn btn-primary mb-3">Add Student</a>

<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th width="150">Actions</th>
    </tr>

    @foreach ($students as $s)
    <tr>
        <td>{{ $s->id }}</td>
        <td>{{ $s->name }}</td>
        <td>{{ $s->email }}</td>
        <td>{{ $s->course }}</td>

        <td>
            <a href="{{ route('students.edit', $s->id) }}" class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('students.destroy', $s->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
