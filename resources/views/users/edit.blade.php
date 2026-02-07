@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Users</h5>
                <a href="{{ route('users.index') }}" class="btn btn-light btn-sm">Users List</a>
            </div>

                <div class="card-body">
                    <form action="{{ route('users.update',$user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label>Name</label>
                                    <input type="text" name="name" class="form-control" value="{{$user->name}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" value="{{$user->email}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label>Phone</label>
                                    <input type="number" name="phone" class="form-control" value="{{$user->phone}}">
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label class="fw-bold">Assign Roles</label>
                            <div class="row mt-2">
                                @foreach($roles as $role)
                                    <div class="col-md-4">
                                        <div class="form-check mb-2">
                                            <input type="checkbox" name="role_ids[]" value="{{ $role->id }}" class="form-check-input" @if($user->roles->contains($role)) checked @endif>
                                            <label class="form-check-label">{{ $role->name }}</label>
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
                                <a href="{{ route('users.index') }}" class="btn btn-secondary">Back</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
