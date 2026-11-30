@extends('layouts.admin')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4>Employee Management</h4>
                <p class="text-muted">Manage all employees</p>
            </div>

            <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Add Employee
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="d-flex justify-content-end mb-3">

                    <form action="{{ route('admin.employees.index') }}" method="GET">
                        <div class="input-group">

                            <input type="text" name="search" class="form-control" style="width: 250px;"
                                placeholder="Search employee..." value="{{ request('search') }}">

                            <button class="btn btn-primary">
                                <i class="bi bi-search"></i> Search
                            </button>

                            <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">
                                Reset
                            </a>

                        </div>
                    </form>

                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Employee Code</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Department</th>
                                <th>Designation</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($employees as $employee)
                                <tr>
                                    <td>{{ $employees->firstItem() + $loop->index }}</td>
                                    <td>{{ $employee->employee_code }}</td>
                                    <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
                                    <td>{{ $employee->email }}</td>
                                    <td>{{ $employee->department ?? '-' }}</td>
                                    <td>{{ $employee->designation ?? '-' }}</td>

                                    <td>
                                        @if ($employee->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.employees.edit', $employee->id) }}"
                                            class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.employees.destroy', $employee->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this employee?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">
                                        No employees found.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $employees->links() }}
                </div>

            </div>
        </div>

    </div>
@endsection
