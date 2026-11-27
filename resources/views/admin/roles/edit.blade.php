
@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Edit Role</h4>
            <p class="text-muted mb-0">Manage role details and permissions</p>
        </div>

        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Role Information</h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Role Name <span class="text-danger">*</span></label>

                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $role->name) }}"
                           placeholder="Enter role name">

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Assign Permissions</h5>

                <div>
                    <input type="checkbox" id="selectAll" class="form-check-input">
                    <label for="selectAll" class="form-check-label fw-semibold">
                        Select All
                    </label>
                </div>
            </div>

            <div class="card-body">

                @error('permissions')
                    <div class="text-danger mb-3">{{ $message }}</div>
                @enderror

                @if($permissions->count() > 0)

                    <div class="row">

                        @foreach($permissions as $permission)
                            <div class="col-md-4 col-sm-6 mb-3">

                                <div class="form-check border rounded p-3 ps-5">

                                    <input type="checkbox"
                                           name="permissions[]"
                                           value="{{ $permission->id }}"
                                           class="form-check-input permission-checkbox"
                                           id="permission_{{ $permission->id }}"
                                           {{ in_array($permission->id, old('permissions', $selectedPermissions)) ? 'checked' : '' }}>

                                    <label class="form-check-label"
                                           for="permission_{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>

                                </div>

                            </div>
                        @endforeach

                    </div>

                @else

                    <div class="alert alert-warning mb-0">
                        No permissions available. Please create permissions first.
                    </div>

                @endif

            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> Save Changes
        </button>

        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

<script>
    const selectAll = document.getElementById('selectAll');
    const permissionCheckboxes = document.querySelectorAll('.permission-checkbox');

    function updateSelectAll() {
        selectAll.checked =
            permissionCheckboxes.length > 0 &&
            [...permissionCheckboxes].every(checkbox => checkbox.checked);

        selectAll.indeterminate =
            [...permissionCheckboxes].some(checkbox => checkbox.checked) &&
            !selectAll.checked;
    }

    selectAll.addEventListener('change', function () {
        permissionCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });

    permissionCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectAll);
    });

    updateSelectAll();
</script>

@endsection
