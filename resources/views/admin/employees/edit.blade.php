@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- Page Heading --}}
    <div class="mb-4">
        <h4>Edit Employee</h4>
        <p class="text-muted">Update employee record</p>
    </div>

    {{-- Employee Form Card --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.employees.update', $employee->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    {{-- Employee Code --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Employee Code <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="employee_code"
                            class="form-control @error('employee_code') is-invalid @enderror"
                            value="{{ old('employee_code', $employee->employee_code) }}"
                            placeholder="EMP001">

                        @error('employee_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- First Name --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            First Name <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="first_name"
                            class="form-control @error('first_name') is-invalid @enderror"
                            value="{{ old('first_name', $employee->first_name) }}"
                            placeholder="Enter first name">

                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Last Name --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Last Name <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="last_name"
                            class="form-control @error('last_name') is-invalid @enderror"
                            value="{{ old('last_name', $employee->last_name) }}"
                            placeholder="Enter last name">

                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Email <span class="text-danger">*</span>
                        </label>

                        <input type="email" name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $employee->email) }}"
                            placeholder="Enter email">

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>

                        <input type="text" name="phone"
                            class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $employee->phone) }}"
                            placeholder="Enter phone number">

                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Date of Birth --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date of Birth</label>

                        <input type="date" name="date_of_birth"
                            class="form-control @error('date_of_birth') is-invalid @enderror"
                            value="{{ old('date_of_birth', $employee->date_of_birth ? $employee->date_of_birth->format('Y-m-d') : '') }}">

                        @error('date_of_birth')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Gender --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gender</label>

                        <select name="gender"
                            class="form-select @error('gender') is-invalid @enderror">

                            <option value="">Select Gender</option>

                            <option value="Male" {{ old('gender', $employee->gender) == 'Male' ? 'selected' : '' }}>
                                Male
                            </option>

                            <option value="Female" {{ old('gender', $employee->gender) == 'Female' ? 'selected' : '' }}>
                                Female
                            </option>

                            <option value="Other" {{ old('gender', $employee->gender) == 'Other' ? 'selected' : '' }}>
                                Other
                            </option>

                        </select>

                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Joining Date --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Joining Date <span class="text-danger">*</span>
                        </label>

                        <input type="date" name="joining_date"
                            class="form-control @error('joining_date') is-invalid @enderror"
                            value="{{ old('joining_date', $employee->joining_date ? $employee->joining_date->format('Y-m-d') : '') }}">

                        @error('joining_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Employment Type --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Employment Type</label>

                        <select name="employment_type"
                            class="form-select @error('employment_type') is-invalid @enderror">

                            <option value="">Select Employment Type</option>

                            <option value="Full-time" {{ old('employment_type', $employee->employment_type) == 'Full-time' ? 'selected' : '' }}>
                                Full-time
                            </option>

                            <option value="Part-time" {{ old('employment_type', $employee->employment_type) == 'Part-time' ? 'selected' : '' }}>
                                Part-time
                            </option>

                            <option value="Contract" {{ old('employment_type', $employee->employment_type) == 'Contract' ? 'selected' : '' }}>
                                Contract
                            </option>

                            <option value="Intern" {{ old('employment_type', $employee->employment_type) == 'Intern' ? 'selected' : '' }}>
                                Intern
                            </option>

                        </select>

                        @error('employment_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Designation --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Designation</label>

                        <input type="text" name="designation"
                            class="form-control @error('designation') is-invalid @enderror"
                            value="{{ old('designation', $employee->designation) }}"
                            placeholder="e.g. Software Developer">

                        @error('designation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Department --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Department</label>

                        <input type="text" name="department"
                            class="form-control @error('department') is-invalid @enderror"
                            value="{{ old('department', $employee->department) }}"
                            placeholder="e.g. IT">

                        @error('department')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Salary --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Salary</label>

                        <input type="number" step="0.01" name="salary"
                            class="form-control @error('salary') is-invalid @enderror"
                            value="{{ old('salary', $employee->salary) }}"
                            placeholder="Enter salary">

                        @error('salary')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Address --}}
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Address</label>

                        <textarea name="address" rows="3"
                            class="form-control @error('address') is-invalid @enderror"
                            placeholder="Enter address">{{ old('address', $employee->address) }}</textarea>

                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>

                        <div class="form-check form-switch mt-2">
                            <input type="checkbox" name="is_active" value="1"
                                class="form-check-input"
                                id="is_active"
                                {{ old('is_active', $employee->is_active) ? 'checked' : '' }}>

                            <label class="form-check-label" for="is_active">
                                Active
                            </label>
                        </div>
                    </div>

                </div>

                {{-- Buttons --}}
                <div class="mt-3">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>
                        Update Employee
                    </button>

                    <a href="{{ route('admin.employees.index') }}"
                        class="btn btn-secondary">
                        Cancel
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection