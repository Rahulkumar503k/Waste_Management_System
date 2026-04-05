@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-0 pt-4 pb-0 text-center">
                <h4 class="fw-bold mb-0 text-dark"><i class="bi bi-person-plus-fill me-2" style="color: var(--c-dark);"></i>Add New Worker</h4>
                <p class="text-muted small mt-1">Create a new worker account for the system.</p>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="alert alert-danger bg-danger bg-opacity-10 text-danger border-0 shadow-sm" style="border-left: 4px solid #dc3545 !important;">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.worker.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small text-uppercase">Worker Name</label>
                        <div class="input-group text-dark shadow-sm">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-person text-muted"></i></span>
                            <input type="text" name="name" class="form-control border-start-0 ps-0" placeholder="e.g. John Doe" value="{{ old('name') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small text-uppercase">Email Address</label>
                        <div class="input-group text-dark shadow-sm">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                            <input type="email" name="email" class="form-control border-start-0 ps-0" placeholder="worker@example.com" value="{{ old('email') }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small text-uppercase">Password</label>
                        <div class="input-group text-dark shadow-sm">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-key text-muted"></i></span>
                            <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="Enter secure password" required minlength="6">
                        </div>
                        <div class="form-text mt-2"><i class="bi bi-shield-lock text-success me-1"></i>Password must be at least 6 characters.</div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-between align-items-center mt-4">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-light border shadow-sm fw-bold px-4"><i class="bi bi-arrow-left me-1"></i> Cancel</a>
                        <button type="submit" class="btn text-white fw-bold shadow-sm px-4" style="background-color: var(--c-dark);">
                            Create Worker <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
