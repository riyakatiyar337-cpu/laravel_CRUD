
@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">

    <h4>All Students</h4>

    <a href="{{ route('students.create') }}"
       class="btn btn-primary">
        Add Student
    </a>

</div>

<table class="table table-bordered table-striped bg-white">

    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Course</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>

        @forelse($students as $student)

        <tr>
            <td>{{ $student->id }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->phone ?? 'N/A' }}</td>
            <td>{{ $student->course }}</td>

            <td>

                <a href="{{ route('students.edit', $student->id) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('students.destroy', $student->id) }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure?')">
                        Delete
                    </button>

                </form>

            </td>
        </tr>

        @empty

        <tr>
            <td colspan="6" class="text-center">
                No students found.
            </td>
        </tr>

        @endforelse

    </tbody>

</table>

@endsection
