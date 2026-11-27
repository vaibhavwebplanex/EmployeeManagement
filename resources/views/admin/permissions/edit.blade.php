
@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h4>Edit Permission</h4>
        <p class="text-muted">Update permission details</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.permissions.update', $permission->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Permission Name <span class="text-danger">*</span></label>

                    <input type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $permission->name) }}">

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update Permission</button>

                <a href="{{ route('admin.permissions.index') }}"
                   class="btn btn-secondary">Cancel</a>
            </form>

        </div>
    </div>

</div>

@endsection
