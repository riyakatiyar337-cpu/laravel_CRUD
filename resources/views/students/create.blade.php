
@extends('layouts.app')

@section('content')

<h4>Add New Student</h4>

<form action="{{ route('students.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label class="form-label">Student Name</label>

        <input type="text"
               name="name"
               class="form-control"
               value="{{ old('name') }}">

        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>

        <input type="email"
               name="email"
               class="form-control"
               value="{{ old('email') }}">

        @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Phone</label>

        <input type="text"
               name="phone"
               class="form-control"
               value="{{ old('phone') }}">

        @error('phone')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Course</label>

        <input type="text"
               name="course"
               class="form-control"
               value="{{ old('course') }}">

        @error('course')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <button type="submit" class="btn btn-success">
        Save Student
    </button>

    <a href="{{ route('students.index') }}"
       class="btn btn-secondary">
        Back
    </a>

</form>

@endsection
