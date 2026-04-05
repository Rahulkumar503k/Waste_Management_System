@extends('layouts.app')

@section('content')
<style>
    /* New Green Palette */
    :root {
        --c-darkest: #051F20;
        --c-darker: #0B2B26;
        --c-dark: #163832;
        --c-medium: #235347;
        --c-light: #8EB69B;
        --c-lightest: #DAF1DE;
    }

    body {
        background-color: var(--c-lightest) !important; 
        font-family: 'Inter', sans-serif;
    }
    
    .container.pb-5 {
        padding-bottom: 0 !important;
        max-width: 1200px;
    }

    .auth-wrapper {
        min-height: 85vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px 0;
    }

    .auth-card {
        background-color: white; 
        border-radius: 20px;
        box-shadow: 0 30px 60px rgba(5, 31, 32, 0.1);
        display: flex;
        width: 100%;
        max-width: 1050px;
        min-height: 650px;
        overflow: hidden;
    }

    /* Left Image Panel */
    .auth-image-panel {
        flex: 1;
        position: relative;
        background: url('https://i.pinimg.com/1200x/f2/25/3c/f2253caf2b330bdd3388a9515e5140ad.jpg') center center/cover no-repeat;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        color: white;
    }
    
    .auth-image-panel::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(180deg, rgba(35, 83, 71, 0.4) 0%, rgba(5, 31, 32, 0.85) 100%);
        z-index: 1;
    }

    .image-content {
        position: relative;
        z-index: 2;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .image-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .brand-logo {
        font-size: 1.5rem;
        font-weight: 800;
        letter-spacing: 2px;
        color: var(--c-lightest);
    }
    
    .back-btn {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50px;
        padding: 6px 16px;
        font-size: 0.85rem;
        color: white;
        text-decoration: none;
        backdrop-filter: blur(5px);
        transition: 0.3s;
    }
    .back-btn:hover {
        background: rgba(255, 255, 255, 0.4);
        color: white;
    }

    .image-footer h2 {
        font-size: 2rem;
        font-weight: 600;
        margin-bottom: 20px;
        line-height: 1.3;
        color: var(--c-lightest);
    }
    .carousel-indicators-custom {
        display: flex;
        gap: 8px;
    }
    .indicator {
        height: 3px;
        width: 20px;
        background: rgba(218, 241, 222, 0.4);
        border-radius: 2px;
    }
    .indicator.active {
        background: var(--c-lightest);
    }

    /* Right Form Panel */
    .auth-form-panel {
        flex: 1.1;
        padding: 60px 80px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background-color: white;
    }

    .auth-title {
        color: var(--c-darkest);
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .auth-subtitle {
        color: #7b8f84;
        font-size: 0.95rem;
        margin-bottom: 35px;
    }
    .auth-link {
        color: var(--c-medium);
        text-decoration: none;
        font-weight: 600;
        cursor: pointer;
    }
    .auth-link:hover {
        text-decoration: underline;
        color: var(--c-darker);
    }

    .custom-input-group {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
    }

    .custom-input {
        background-color: #f7fbf9;
        border: 1px solid var(--c-light);
        border-radius: 8px;
        padding: 14px 18px;
        color: var(--c-darkest);
        font-size: 0.95rem;
        width: 100%;
        transition: all 0.3s;
    }
    .custom-input::placeholder {
        color: #9ab4a3;
    }
    .custom-input:focus {
        outline: none;
        border-color: var(--c-medium);
        background-color: white;
        box-shadow: 0 0 0 3px rgba(142, 182, 155, 0.2);
    }

    .input-with-icon {
        position: relative;
    }
    .eye-icon {
        position: absolute;
        right: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--c-medium);
        cursor: pointer;
    }

    .checkbox-container {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 20px;
        margin-bottom: 30px;
    }
    .custom-checkbox {
        appearance: none;
        width: 18px;
        height: 18px;
        background-color: #f7fbf9;
        border: 1px solid var(--c-light);
        border-radius: 4px;
        cursor: pointer;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .custom-checkbox:checked {
        background-color: var(--c-medium);
        border-color: var(--c-medium);
    }
    .custom-checkbox:checked::after {
        content: '✓';
        color: white;
        font-size: 12px;
        font-weight: bold;
    }
    .checkbox-label {
        color: var(--c-dark);
        font-size: 0.85rem;
    }

    .btn-submit {
        background-color: var(--c-medium);
        color: var(--c-lightest);
        border: none;
        border-radius: 8px;
        padding: 14px;
        font-weight: 600;
        font-size: 1rem;
        width: 100%;
        cursor: pointer;
        transition: background 0.3s;
        margin-bottom: 30px;
    }
    .btn-submit:hover {
        background-color: var(--c-dark);
    }

    /* Responsive */
    @media (max-width: 991px) {
        .auth-card {
            flex-direction: column;
            min-height: auto;
        }
        .auth-image-panel {
            min-height: 250px;
            padding: 20px;
        }
        .auth-form-panel {
            padding: 40px 30px;
        }
        .image-footer h2 {
            font-size: 1.5rem;
        }
    }
</style>

<div class="auth-wrapper">
    <div class="auth-card">
        
        <!-- Left Image Panel -->
        <div class="auth-image-panel d-none d-md-flex">
            <div class="image-content">
                <div class="image-header">
                    <div class="brand-logo">SMARTWASTE</div>
                    <a href="{{ url('/') }}" class="back-btn">Back to website →</a>
                </div>
                
                <div class="image-footer">
                    <h2>Save Planet,<br>Go Green</h2>
                    <div class="carousel-indicators-custom">
                        <div class="indicator"></div>
                        <div class="indicator"></div>
                        <div class="indicator active"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="auth-form-panel">
            
            @if(session('error_login'))
                <div class="alert alert-danger p-2 mb-4" style="background:#ff4d4d20; color:#ff4d4d; border:none; font-size:0.9rem;">
                    {{ session('error_login') }}
                </div>
            @endif
            @if(session('error_signup'))
                <div class="alert alert-danger p-2 mb-4" style="background:#ff4d4d20; color:#ff4d4d; border:none; font-size:0.9rem;">
                    {{ session('error_signup') }}
                </div>
            @endif

            <!-- Sign Up Form View -->
            <div id="signup-view">
                <h1 class="auth-title">Create an account</h1>
                <p class="auth-subtitle">Already have an account? <span class="auth-link" onclick="toggleView('login')">Log in</span></p>

                <form action="{{ route('signup.post') }}" method="POST">
                    @csrf
                    <div class="custom-input-group">
                        <input type="text" name="name" class="custom-input" placeholder="Full name" required>
                    </div>
                    
                    <div class="mb-3">
                        <input type="email" name="email" class="custom-input" placeholder="Email" required>
                    </div>
                    
                    <div class="mb-3 input-with-icon">
                        <input type="password" name="password" id="signup-password" class="custom-input" placeholder="Enter your password" required minlength="6">
                        <i class="bi bi-eye eye-icon" onclick="togglePassword('signup-password')"></i>
                    </div>

                    <div class="checkbox-container">
                        <input type="checkbox" class="custom-checkbox" id="terms" required>
                        <label for="terms" class="checkbox-label">I agree to the <span class="auth-link">Terms & Conditions</span></label>
                    </div>

                    <button type="submit" class="btn-submit">Create account</button>
                </form>
            </div>

            <!-- Log In Form View (Hidden by default) -->
            <div id="login-view" style="display: none;">
                <h1 class="auth-title">Welcome back</h1>
                <p class="auth-subtitle">Don't have an account? <span class="auth-link" onclick="toggleView('signup')">Sign up</span></p>

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <input type="email" name="email" class="custom-input" placeholder="Email" required>
                    </div>
                    
                    <div class="mb-3 input-with-icon">
                        <input type="password" name="password" id="login-password" class="custom-input" placeholder="Enter your password" required>
                        <i class="bi bi-eye eye-icon" onclick="togglePassword('login-password')"></i>
                    </div>

                    <div class="checkbox-container">
                        <input type="checkbox" class="custom-checkbox" id="remember">
                        <label for="remember" class="checkbox-label">Remember me for 30 days</label>
                    </div>

                    <button type="submit" class="btn-submit">Log in</button>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
    function toggleView(view) {
        let signupView = document.getElementById('signup-view');
        let loginView = document.getElementById('login-view');
        
        if (view === 'login') {
            signupView.style.display = 'none';
            loginView.style.display = 'block';
        } else {
            loginView.style.display = 'none';
            signupView.style.display = 'block';
        }
    }

    function togglePassword(inputId) {
        let input = document.getElementById(inputId);
        if (input.type === "password") {
            input.type = "text";
        } else {
            input.type = "password";
        }
    }

    // Auto-switch to login view if there's a login error
    @if(session('error_login'))
        window.onload = function() {
            toggleView('login');
        }
    @endif
</script>
@endsection
