@extends('layout')
@section('content')
    <h2>Edit Teacher</h2>
    <form action="{{ route('teachers.update', $teacher->id) }}" method="POST" class="mt-3">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" value="{{ $teacher->full_name }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-control" required>
                <option value="">Select Gender</option>
                <option value="Male" {{ $teacher->gender == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ $teacher->gender == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Degree</label>
            <input type="text" name="degree" class="form-control" value="{{ $teacher->degree }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Telephone</label>
            <input type="text" name="tel" class="form-control" value="{{ $teacher->tel }}" required>
        </div>
        <button class="btn btn-success">Update</button>
        <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Back</a>
    </form>
@endsection
