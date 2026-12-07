
@extends('layouts.app')

@section('title', $pageTitle)

@section('content')

    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-header bg-white">
            <h4 class="mb-0">Edit Employee</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('employees.update', $employee->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text"
                           name="firstname"
                           class="form-control"
                           value="{{ old('firstname', $employee->firstname) }}"
                           required>
                    @error('firstname')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text"
                           name="lastname"
                           class="form-control"
                           value="{{ old('lastname', $employee->lastname) }}">
                    @error('lastname')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $employee->email) }}"
                           required>
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Age</label>
                    <input type="number"
                           name="age"
                           class="form-control"
                           value="{{ old('age', $employee->age) }}"
                           min="1"
                           required>
                    @error('age')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Position</label>
                    <select name="position_id" class="form-select" required>
                        <option value="">-- Select Position --</option>

                        @foreach ($positions as $position)
                            <option value="{{ $position->id }}"
                                {{ old('position_id', $employee->position_id) == $position->id ? 'selected' : '' }}>
                                {{ $position->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('position_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update Employee
                    </button>

                    <a href="{{ route('employees.index') }}"
                       class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

@endsection
