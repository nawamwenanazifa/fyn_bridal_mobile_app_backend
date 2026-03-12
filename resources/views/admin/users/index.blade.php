@extends('admin.layouts.app')

@section('title', 'Manage Users')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2" style="color: #800020;">
        <i class="fas fa-users me-2" style="color: #800020;"></i>Users
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.users.create') }}" class="btn" style="background-color: #800020; color: white;">
            <i class="fas fa-user-plus"></i> Add New User
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="background-color: #d4edda; color: #155724; border-left: 4px solid #800020;">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="background-color: #f8d7da; color: #721c24; border-left: 4px solid #800020;">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 col-6 mb-3">
        <div class="card text-center p-3">
            <h5>Total Users</h5>
            <h3 style="color: #800020;">{{ $stats['total'] }}</h3>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card text-center p-3" style="border-left: 3px solid #800020;">
            <h5>Admins</h5>
            <h3 style="color: #800020;">{{ $stats['admins'] }}</h3>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card text-center p-3" style="border-left: 3px solid #28a745;">
            <h5>Customers</h5>
            <h3 style="color: #28a745;">{{ $stats['customers'] }}</h3>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card text-center p-3" style="border-left: 3px solid #17a2b8;">
            <h5>Verified</h5>
            <h3 style="color: #17a2b8;">{{ $stats['verified'] }}</h3>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.users.index') }}" class="row g-3">
            <div class="col-md-4">
                <select class="form-select" name="role">
                    <option value="">All Roles</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admins</option>
                    <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>Customers</option>
                </select>
            </div>
            <div class="col-md-6">
                <input type="text" class="form-control" name="search" placeholder="Search by name or email..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn w-100" style="background-color: #800020; color: white;">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>
                            <strong>{{ $user->name }}</strong>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? 'N/A' }}</td>
                        <td>
                            @if($user->is_admin)
                                <span class="badge" style="background-color: #800020;">Admin</span>
                            @else
                                <span class="badge" style="background-color: #6c757d;">Customer</span>
                            @endif
                        </td>
                        <td>
                            @if($user->email_verified_at)
                                <span class="badge" style="background-color: #28a745;">Verified</span>
                            @else
                                <span class="badge" style="background-color: #ffc107; color: #333;">Unverified</span>
                            @endif
                        </td>
                        <td>{{ $user->created_at->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('admin.users.show', $user) }}" 
                               class="btn btn-sm" style="background-color: #17a2b8; color: white;" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.users.edit', $user) }}" 
                               class="btn btn-sm" style="background-color: #800020; color: white;" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if(auth()->id() != $user->id)
                                <form action="{{ route('admin.users.destroy', $user) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this user?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm" style="background-color: #dc3545; color: white;" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No users found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center mt-4">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection