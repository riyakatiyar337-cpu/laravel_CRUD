
@extends('layouts.app')

@section('content')

<h4>Edit Student</h4>

<form action="{{ route('students.update', $student->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Student Name</label>

        <input type="text"
               name="name"
               class="form-control"
               value="{{ old('name', $student->name) }}">

        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>

        <input type="email"
               name="email"
               class="form-control"
               value="{{ old('email', $student->email) }}">

        @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Phone</label>

        <input type="text"
               name="phone"
               class="form-control"
               value="{{ old('phone', $student->phone) }}">

        @error('phone')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Course</label>

        <input type="text"
               name="course"
               class="form-control"
               value="{{ old('course', $student->course) }}">

        @error('course')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">
        Update Student
    </button>

    <a href="{{ route('students.index') }}"
       class="btn btn-secondary">
        Back
    </a>

</form>

@endsection
