@extends('layouts.master')

@section('content')
<style>
    .stat-card {
        border: none;
        border-radius: 16px;
        transition: all .3s ease;
        position: relative;
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 30px rgba(0,0,0,.15);
    }
    .stat-icon {
        position: absolute;
        right: 20px;
        bottom: 15px;
        font-size: 80px;
        opacity: 0.15;
    }
    .stat-title {
        font-size: 14px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    .stat-number {
        font-size: 36px;
        font-weight: 700;
    }
</style>

<div class="container-fluid mt-4">
    <div class="row g-4">

        <div class="col-md-6 col-xl-3">
            <a href="{{ route('users.index') }}" class="card-link">
                <div class="card stat-card text-white"
                    style="background: linear-gradient(135deg, #667eea, #764ba2);">
                    <div class="card-body">
                        <p class="stat-title mb-1">Total Users</p>
                        <h2 class="stat-number">{{ $totalUsers }}</h2>
                        <small>Registered users</small>
                        <i class="fas fa-users stat-icon"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-3">
            <a href="{{ route('posts.index') }}" class="card-link">
                <div class="card stat-card text-white"
                    style="background: linear-gradient(135deg, #43cea2, #185a9d);">
                    <div class="card-body">
                        <p class="stat-title mb-1">Total Posts</p>
                        <h2 class="stat-number">{{ $totalPosts }}</h2>
                        <small>Published posts</small>
                        <i class="fas fa-file-alt stat-icon"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-3">
            <a href="{{ route('users.index') }}" class="card-link">
                <div class="card stat-card text-white"
                    style="background: linear-gradient(135deg, #f7971e, #ffd200);">
                    <div class="card-body">
                        <p class="stat-title mb-1">Active Users</p>
                        <h2 class="stat-number">{{ $totalUsers }}</h2>
                        <small>Currently online</small>
                        <i class="fas fa-user-check stat-icon"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-3">
           <a href="{{ route('posts.index') }}" class="card-link">
                <div class="card stat-card text-white"
                    style="background: linear-gradient(135deg, #ff416c, #ff4b2b);">
                    <div class="card-body">
                        <p class="stat-title mb-1">Today Posts</p>
                        <h2 class="stat-number">{{ $totalPosts }}</h2>
                        <small>Added today</small>
                        <i class="fas fa-calendar-day stat-icon"></i>
                    </div>
                </div>
           </a>
        </div>
    </div>
</div>
@endsection
