@extends('layouts.app')

@section('content')
<style>
    :root {
        --c-darkest: #051F20;
        --c-darker: #0B2B26;
        --c-dark: #163832;
        --c-medium: #235347;
        --c-light: #8EB69B;
        --c-lightest: #DAF1DE;
    }

    body {
        background-color: var(--c-lightest);
        font-family: 'Inter', sans-serif;
    }
    .brand-title {
        font-weight: 900;
        font-size: 2rem;
        color: var(--c-darkest);
        margin-bottom: 0.5rem;
    }
    .badge-working {
        border: 1px solid var(--c-medium);
        color: var(--c-medium);
        border-radius: 20px;
        padding: 6px 20px;
        font-weight: 700;
        font-size: 0.85rem;
        letter-spacing: 1.5px;
        background: transparent;
        margin-bottom: 2rem;
        display: inline-block;
    }
    .login-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 75vh;
        flex-direction: column;
    }
    .login-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(5, 31, 32, 0.08);
        width: 100%;
        max-width: 480px;
        padding: 0;
        overflow: hidden;
        border-top: 4px solid var(--c-medium);
    }
    .card-padding {
        padding: 2rem 3rem 1.5rem 3rem;
    }
    /* Toggle Base */
    .role-toggles {
        display: flex;
        background: transparent;
        margin-top: 10px;
        padding: 0 1rem;
    }
    .role-btn {
        flex: 1;
        padding: 12px 10px;
        text-align: center;
        cursor: pointer;
        font-weight: 700;
        border-radius: 12px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid transparent;
        color: var(--c-light);
    }
    /* Active State */
    .role-btn.active {
        background: white;
        color: var(--c-medium);
        border: 1px solid rgba(142, 182, 155, 0.3);
        box-shadow: 0 4px 12px rgba(5, 31, 32, 0.04);
    }
    .role-btn:not(.active):hover {
        color: var(--c-dark);
        background: #f7fbf9;
    }

    .form-title {
        font-weight: 800;
        font-size: 1.75rem;
        color: var(--c-darker);
        margin-top: 1.5rem;
        margin-bottom: 0.2rem;
        text-align: center;
    }
    .form-subtitle {
        color: var(--c-medium);
        font-weight: 600;
        font-size: 0.95rem;
        text-align: center;
        margin-bottom: 2rem;
    }
    .custom-label {
        font-size: 0.75rem;
        font-weight: 800;
        color: var(--c-medium);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }
    .custom-input {
        background-color: #f7fbf9;
        border: 1px solid var(--c-light);
        border-radius: 12px;
        padding: 14px 15px;
        font-size: 1rem;
        color: var(--c-darkest);
        transition: all 0.2s;
    }
    .custom-input:focus {
        background-color: white;
        border-color: var(--c-medium);
        box-shadow: 0 0 0 3px rgba(35, 83, 71, 0.15);
        outline: none;
    }
    .custom-input::placeholder {
        color: #9ab4a3;
    }
    .btn-access {
        background: linear-gradient(135deg, var(--c-medium) 0%, var(--c-darker) 100%);
        color: var(--c-lightest);
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-weight: 700;
        font-size: 1.1rem;
        width: 100%;
        margin-top: 1rem;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn-access:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(11, 43, 38, 0.3);
        color: white;
    }
    .secure-footer {
        text-align: center;
        font-size: 0.8rem;
        color: var(--c-light);
        font-weight: 600;
        margin-top: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    /* Hide specific forms */
    .tab-content-custom {
        display: none;
    }
    .tab-content-custom.active {
        display: block;
    }
</style>

<div class="container login-wrapper">
    <div class="text-center mb-4">
        <h1 class="brand-title">Smart Waste Management</h1>
        <div class="badge-working">WORKING DASHBOARD</div>
    </div>

    <div class="login-card">
        
        <!-- Custom Toggles -->
        <div class="pt-3 pb-2 px-3">
            <div class="role-toggles row gx-2">
                <div class="col-6">
                    <div class="role-btn active" id="btn-admin" onclick="switchTab('admin')">
                        <span>🔐</span> Admin
                    </div>
                </div>
                <div class="col-6">
                    <div class="role-btn" id="btn-worker" onclick="switchTab('worker')">
                        <span>👤</span> Worker
                    </div>
                </div>
            </div>
        </div>

        <div class="card-padding">
            @if(session('error_admin'))
                <div class="alert alert-danger p-2 text-center small fw-bold">{{ session('error_admin') }}</div>
            @endif
            @if(session('error_worker'))
                <div class="alert alert-danger p-2 text-center small fw-bold">{{ session('error_worker') }}</div>
            @endif

            <!-- Admin Form -->
            <div id="form-admin" class="tab-content-custom active">
                <h2 class="form-title">Admin Portal</h2>
                <p class="form-subtitle">Welcome back, Administrator</p>

                <form action="{{ route('staff.login.post') }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="admin">
                    
                    <div class="mb-4">
                        <label class="custom-label">EMAIL ADDRESS</label>
                        <input type="email" name="email" class="form-control custom-input" placeholder="admin@admin.com" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="custom-label">PASSWORD</label>
                        <input type="password" name="password" class="form-control custom-input" placeholder="••••••••" required>
                    </div>
                    
                    <button type="submit" class="btn btn-access">Access Dashboard</button>
                </form>

                <div class="secure-footer">
                    <span>🔒</span> Secure Admin Environment
                </div>
            </div>

            <!-- Worker Form -->
            <div id="form-worker" class="tab-content-custom">
                <h2 class="form-title">Worker Portal</h2>
                <p class="form-subtitle">Welcome back, Worker</p>

                <form action="{{ route('staff.login.post') }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="worker">
                    
                    <div class="mb-4">
                        <label class="custom-label">EMAIL ADDRESS</label>
                        <input type="email" name="email" class="form-control custom-input" placeholder="worker@worker.com" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="custom-label">PASSWORD</label>
                        <input type="password" name="password" class="form-control custom-input" placeholder="••••••••" required>
                    </div>
                    
                    <button type="submit" class="btn btn-access">Access Dashboard</button>
                </form>

                <div class="secure-footer">
                    <span>🔒</span> Secure Worker Environment
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function switchTab(tab) {
        // Reset buttons
        document.getElementById('btn-admin').classList.remove('active');
        document.getElementById('btn-worker').classList.remove('active');
        
        // Reset forms
        document.getElementById('form-admin').classList.remove('active');
        document.getElementById('form-worker').classList.remove('active');

        // Activate selected
        if(tab === 'admin') {
            document.getElementById('btn-admin').classList.add('active');
            document.getElementById('form-admin').classList.add('active');
        } else {
            document.getElementById('btn-worker').classList.add('active');
            document.getElementById('form-worker').classList.add('active');
        }
    }

    // Auto switch if worker error
    @if(session('error_worker'))
        window.onload = function() {
            switchTab('worker');
        }
    @endif
</script>
@endsection
