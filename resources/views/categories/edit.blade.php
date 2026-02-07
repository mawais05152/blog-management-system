@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Category</h5>
                <a href="{{ route('categories.index') }}" class="btn btn-light btn-sm">Category List</a>
            </div>

                <div class="card-body">
                    <form action="{{ route('categories.update',$categories->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label>Name</label>
                                    <input type="text" name="title" class="form-control" value="{{$categories->title}}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label>Description</label>
                                    <input type="description" name="description" class="form-control" value="{{$categories->description}}">
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6 text-start">
                                <button class="btn btn-success">Save</button>
                            </div>
                            <div class="col-md-6 text-end">
                                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Back</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
