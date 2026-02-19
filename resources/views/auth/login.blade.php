@extends('layouts.app')

@section('content')
<style>
    .login-page {
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }
    .login-card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        max-width: 450px;
        width: 100%;
    }
    .login-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 40px 30px;
        text-align: center;
    }
    .login-header i {
        font-size: 3rem;
        margin-bottom: 15px;
    }
    .login-header h2 {
        margin: 0;
        font-weight: 600;
    }
    .login-body {
        padding: 40px 30px;
    }
    .form-floating {
        position: relative;
        margin-bottom: 20px;
    }
    .form-floating input {
        border-radius: 10px;
        border: 2px solid #e0e0e0;
        padding-left: 45px;
        transition: all 0.3s ease;
    }
    .form-floating input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    .form-floating i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #667eea;
        z-index: 10;
    }
    .btn-login {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 12px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
    }
    .remember-me {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
    }
    .remember-me input {
        width: 18px;
        height: 18px;
        accent-color: #667eea;
    }
    .forgot-password {
        text-align: center;
        margin-top: 15px;
    }
    .forgot-password a {
        color: #667eea;
        text-decoration: none;
        font-size: 0.9rem;
    }
    .forgot-password a:hover {
        text-decoration: underline;
    }
    .divider {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 25px 0;
        color: #888;
    }
    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #e0e0e0;
    }
    .divider span {
        padding: 0 15px;
        font-size: 0.85rem;
    }
    .social-login {
        display: flex;
        gap: 10px;
        justify-content: center;
    }
    .social-btn {
        flex: 1;
        padding: 10px;
        border-radius: 10px;
        border: 2px solid #e0e0e0;
        background: white;
        transition: all 0.3s ease;
        text-decoration: none;
        color: #333;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 0.9rem;
    }
    .social-btn:hover {
        border-color: #667eea;
        background: #f8f9ff;
    }
</style>

<div class="login-page">
    <div class="login-card">
        <div class="login-header">
            <i class="bi bi-controller"></i>
            <h2>{{ __('GameZone') }}</h2>
            <p style="margin: 10px 0 0; opacity: 0.9;">{{ __('Вход в аккаунт') }}</p>
        </div>
        <div class="login-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-floating">
                    <i class="bi bi-envelope"></i>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                           name="email" value="{{ old('email') }}" required autocomplete="email" autofocus 
                           placeholder="{{ __('Email адрес') }}">
                    <label for="email">{{ __('Email адрес') }}</label>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-floating">
                    <i class="bi bi-lock"></i>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                           name="password" required autocomplete="current-password" 
                           placeholder="{{ __('Пароль') }}">
                    <label for="password">{{ __('Пароль') }}</label>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="remember-me">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">
                        {{ __('Запомнить меня') }}
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-login w-100">
                    <i class="bi bi-box-arrow-in-right me-2"></i>{{ __('Войти') }}
                </button>

                <div class="forgot-password">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">
                            <i class="bi bi-key me-1"></i>{{ __('Забыли пароль?') }}
                        </a>
                    @endif
                </div>
            </form>

            <div class="divider">
                <span>{{ __('или войдите через') }}</span>
            </div>

            <div class="social-login">
                <a href="#" class="social-btn">
                    <i class="bi bi-google" style="color: #DB4437;"></i> Google
                </a>
                <a href="#" class="social-btn">
                    <i class="bi bi-facebook" style="color: #4267B2;"></i> Facebook
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
