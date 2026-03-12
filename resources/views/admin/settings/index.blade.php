@extends('admin.layouts.app')

@section('title', 'Settings')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2" style="color: #800020;">
        <i class="fas fa-cog me-2" style="color: #800020;"></i>Settings
    </h1>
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

<div class="row">
    <!-- General Settings -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header" style="background-color: #800020; color: white;">
                <h5 class="mb-0"><i class="fas fa-sliders-h me-2"></i>General Settings</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.settings.update-general') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="app_name" class="form-label">Application Name</label>
                        <input type="text" 
                               class="form-control" 
                               id="app_name" 
                               name="app_name" 
                               value="{{ $env['APP_NAME'] }}" 
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="app_url" class="form-label">Application URL</label>
                        <input type="url" 
                               class="form-control" 
                               id="app_url" 
                               name="app_url" 
                               value="{{ $env['APP_URL'] }}" 
                               required>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   id="app_debug" 
                                   name="app_debug" 
                                   value="1" 
                                   {{ $env['APP_DEBUG'] == 'true' ? 'checked' : '' }}>
                            <label class="form-check-label" for="app_debug">
                                Debug Mode
                            </label>
                        </div>
                        <small class="text-muted">Enable detailed error messages (disable in production)</small>
                    </div>

                    <button type="submit" class="btn" style="background-color: #800020; color: white;">
                        <i class="fas fa-save"></i> Save Settings
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Cache Management -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header" style="background-color: #800020; color: white;">
                <h5 class="mb-0"><i class="fas fa-database me-2"></i>Cache Management</h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h6>Current Cache Status</h6>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Config Cache
                            @if($cache['config'])
                                <span class="badge" style="background-color: #28a745;">Cached</span>
                            @else
                                <span class="badge" style="background-color: #ffc107; color: #333;">Not Cached</span>
                            @endif
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Route Cache
                            @if($cache['route'])
                                <span class="badge" style="background-color: #28a745;">Cached</span>
                            @else
                                <span class="badge" style="
                                