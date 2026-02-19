@extends('layouts.app')

@section('content')
<style>
    .register-page {
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }
    .register-card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        max-width: 500px;
        width: 100%;
    }
    .register-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 40px 30px;
        text-align: center;
    }
    .register-header i {
        font-size: 3rem;
        margin-bottom: 15px;
    }
    .register-header h2 {
        margin: 0;
        font-weight: 600;
    }
    .register-body {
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
    .btn-register {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 12px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
    }
    .login-link {
        text-align: center;
        margin-top: 20px;
        font-size: 0.9rem;
        color: #666;
    }
    .login-link a {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
    }
    .login-link a:hover {
        text-decoration: underline;
    }
    .password-requirements {
        font-size: 0.8rem;
        color: #888;
        margin-top: 5px;
        padding-left: 45px;
    }
</style>

<div class="register-page">
    <div class="register-card">
        <div class="register-header">
            <i class="bi bi-controller"></i>
            <h2>{{ __('GameZone') }}</h2>
            <p style="margin: 10px 0 0; opacity: 0.9;">{{ __('Создать аккаунт') }}</p>
        </div>
        <div class="register-body">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-floating">
                    <i class="bi bi-person"></i>
                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                           name="name" value="{{ old('name') }}" required autocomplete="name" autofocus 
                           placeholder="{{ __('Ваше имя') }}">
                    <label for="name">{{ __('Ваше имя') }}</label>
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-floating">
                    <i class="bi bi-envelope"></i>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                           name="email" value="{{ old('email') }}" required autocomplete="email" 
                           placeholder="{{ __('Email адрес') }}">
                    <label for="email">{{ __('Email адрес') }}</label>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-floating">
                    <i class="bi bi-phone"></i>
                    <input id="phone" type="tel" class="form-control @error('phone') is-invalid @enderror" 
                           name="phone" value="{{ old('phone') }}" required autocomplete="phone" 
                           placeholder="{{ __('Телефон') }}">
                    <label for="phone">{{ __('Телефон') }}</label>
                    @error('phone')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-floating">
                    <i class="bi bi-lock"></i>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                           name="password" required autocomplete="new-password" 
                           placeholder="{{ __('Пароль') }}">
                    <label for="password">{{ __('Пароль') }}</label>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                    <div class="password-requirements">
                        <i class="bi bi-shield-check me-1"></i>Минимум 8 символов
                    </div>
                </div>

                <div class="form-floating">
                    <i class="bi bi-lock-fill"></i>
                    <input id="password-confirm" type="password" class="form-control" 
                           name="password_confirmation" required autocomplete="new-password" 
                           placeholder="{{ __('Повторите пароль') }}">
                    <label for="password-confirm">{{ __('Повторите пароль') }}</label>
                </div>

                <button type="submit" class="btn btn-primary btn-register w-100">
                    <i class="bi bi-person-plus me-2"></i>{{ __('Зарегистрироваться') }}
                </button>
            </form>

            <div class="login-link">
                {{ __('Уже есть аккаунт?') }} <a href="{{ route('login') }}">{{ __('Войти') }}</a>
            </div>
        </div>
    </div>
</div>
@endsection
