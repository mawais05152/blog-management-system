@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Role</h5>
                <a href="{{ route('roles.index') }}" class="btn btn-light btn-sm">Role List</a>
            </div>

                <div class="card-body">
                    <form action="{{ route('roles.update', $role->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label>Name</label>
                                    <input type="text" name="name" class="form-control" value="{{ $role->name }}">
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label class="fw-bold">Assign Permissions</label>
                            <div class="row mt-2">
                                @foreach($permissions as $permission)
                                    <div class="col-md-4">
                                        <div class="form-check mb-2">
                                            <input type="checkbox" name="permission_ids[]" value="{{ $permission->id }}" class="form-check-input" {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                                            <label class="form-check-label">{{ $permission->name }}</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6 text-start">
                                <button class="btn btn-success">Save</button>
                            </div>
                            <div class="col-md-6 text-end">
                                <a href="{{ route('roles.index') }}" class="btn btn-secondary">Back</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
