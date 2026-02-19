@extends('layouts.app')

@section('content')
<style>
    .dashboard-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 60px 0;
        border-radius: 0 0 30px 30px;
    }
    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    .stat-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.8rem;
        margin: 0 auto 15px;
    }
    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: #333;
    }
    .quick-action {
        background: white;
        border-radius: 15px;
        padding: 25px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        text-decoration: none;
        color: #333;
        display: block;
    }
    .quick-action:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        color: #667eea;
    }
    .quick-action i {
        font-size: 2.5rem;
        margin-bottom: 10px;
        color: #667eea;
    }
    .quick-action h5 {
        color: #333;
        font-weight: 600;
    }
    .card-title {
        color: #333;
        font-weight: 700;
    }
    .icon-primary {
        color: #667eea !important;
    }
</style>

<section class="dashboard-hero mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="fw-bold mb-2">
                    <i class="bi bi-speedometer2 me-2"></i>Панель управления
                </h1>
                <p class="mb-0 lead">Добро пожаловать, {{ Auth::user()->name }}!</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('catalog') }}" class="btn btn-light btn-lg">
                    <i class="bi bi-grid me-2"></i>В каталог
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        @if (session('status'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>{{ session('status') }}
            </div>
        @endif

        <div class="row g-4 mb-5">
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-bag"></i>
                    </div>
                    <div class="stat-number">0</div>
                    <div class="text-muted">Заказов</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-cart"></i>
                    </div>
                    <div class="stat-number">0</div>
                    <div class="text-muted">В корзине</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-heart"></i>
                    </div>
                    <div class="stat-number">0</div>
                    <div class="text-muted">Избранное</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-gift"></i>
                    </div>
                    <div class="stat-number">0</div>
                    <div class="text-muted">Бонусов</div>
                </div>
            </div>
        </div>

        <h3 class="mb-4" style="color: #333;">Быстрые действия</h3>
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <a href="{{ route('catalog') }}" class="quick-action">
                    <i class="bi bi-grid"></i>
                    <h5>Каталог игр</h5>
                    <small class="text-muted">Смотреть все игры</small>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="{{ route('orders') }}" class="quick-action">
                    <i class="bi bi-receipt"></i>
                    <h5>Мои заказы</h5>
                    <small class="text-muted">История покупок</small>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="{{ route('cart') }}" class="quick-action">
                    <i class="bi bi-cart3"></i>
                    <h5>Корзина</h5>
                    <small class="text-muted">Текущие товары</small>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="{{ route('map') }}" class="quick-action">
                    <i class="bi bi-geo-alt"></i>
                    <h5>Контакты</h5>
                    <small class="text-muted">Связаться с нами</small>
                </a>
            </div>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-md-6">
                <div class="card border-0 shadow">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">
                            <i class="bi bi-person-circle me-2 icon-primary"></i>Профиль
                        </h5>
                        <p class="text-muted mb-3">Управляйте своей учетной записью</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Имя: {{ Auth::user()->name }}</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Email: {{ Auth::user()->email }}</li>
                        </ul>
                        <a href="#" class="btn btn-outline-primary">
                            <i class="bi bi-pencil me-2"></i>Редактировать
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">
                            <i class="bi bi-shield-check me-2 icon-primary"></i>Безопасность
                        </h5>
                        <p class="text-muted mb-3">Настройки безопасности аккаунта</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Пароль установлен</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Email подтверждён</li>
                        </ul>
                        <a href="#" class="btn btn-outline-primary">
                            <i class="bi bi-key me-2"></i>Изменить пароль
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
