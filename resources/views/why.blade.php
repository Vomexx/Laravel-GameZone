@extends('layouts.app')

@section('content')
<style>
    /* Hero секция с новым дизайном */
    .about-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 100px 0;
        position: relative;
        overflow: hidden;
    }
    .about-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 600px;
        height: 600px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }
    .about-hero::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -5%;
        width: 400px;
        height: 400px;
        background: rgba(255,255,255,0.08);
        border-radius: 50%;
    }
    .hero-content {
        position: relative;
        z-index: 1;
    }
    
    /* Секции */
    .about-section {
        padding: 80px 0;
    }
    
    /* Заголовки секций */
    .section-title-wrap {
        text-align: center;
        margin-bottom: 50px;
    }
    .section-title {
        display: inline-block;
        font-weight: 700;
        color: #333;
        position: relative;
        padding: 0 30px;
    }
    .section-title::before,
    .section-title::after {
        content: '';
        position: absolute;
        top: 50%;
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        border-radius: 2px;
    }
    .section-title::before { left: -70px; }
    .section-title::after { right: -70px; }
    
    /* Карточки преимуществ - новая сетка */
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }
    .feature-card {
        background: white;
        border-radius: 20px;
        padding: 40px 30px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.4s ease;
        border: 1px solid #e0e0e0;
        position: relative;
        overflow: hidden;
    }
    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        transform: scaleX(0);
        transition: transform 0.4s ease;
    }
    .feature-card:hover::before {
        transform: scaleX(1);
    }
    .feature-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 20px 50px rgba(102, 126, 234, 0.2);
    }
    .feature-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 25px;
        color: white;
        font-size: 2.5rem;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }
    .feature-card h5 {
        color: #333;
        font-weight: 600;
        margin-bottom: 15px;
        font-size: 1.2rem;
    }
    .feature-card p {
        color: #666;
        line-height: 1.6;
    }
    
    /* Статистика - новая компоновка */
    .stats-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 60px 0;
        margin: 60px 0;
        border-radius: 30px;
    }
    .stat-card {
        text-align: center;
        color: white;
        padding: 20px;
    }
    .stat-number {
        font-size: 3.5rem;
        font-weight: 700;
        display: block;
        margin-bottom: 10px;
    }
    .stat-label {
        color: rgba(255,255,255,0.9);
        font-size: 1.1rem;
    }
    
    /* Товары - карусель */
    .products-section {
        padding: 80px 0;
    }
    .product-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        transition: all 0.4s ease;
        height: 100%;
    }
    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }
    .product-img-wrap {
        position: relative;
        overflow: hidden;
        height: 250px;
    }
    .product-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .product-card:hover .product-img {
        transform: scale(1.1);
    }
    .product-card .card-body {
        padding: 25px;
    }
    .product-card .card-title {
        color: #333;
        font-weight: 600;
        margin-bottom: 15px;
    }
    .price-text {
        color: #667eea;
        font-weight: 700;
        font-size: 1.5rem;
        margin: 10px 0;
    }
    
    /* Отзывы - новая сетка */
    .reviews-section {
        background: linear-gradient(135deg, #f8f9ff 0%, #e8eaff 100%);
        padding: 80px 0;
    }
    .review-card {
        background: white;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        height: 100%;
        border: 1px solid #e0e0e0;
        position: relative;
    }
    .review-card::before {
        content: '"';
        position: absolute;
        top: 20px;
        right: 30px;
        font-size: 5rem;
        color: #667eea;
        opacity: 0.2;
        font-family: Georgia, serif;
        line-height: 1;
    }
    .review-header {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }
    .avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: white;
        font-size: 1.3rem;
        margin-right: 15px;
    }
    .review-info h6 {
        color: #333;
        font-weight: 600;
        margin-bottom: 3px;
    }
    .review-info small {
        color: #888;
    }
    .review-text {
        color: #555;
        font-style: italic;
        line-height: 1.7;
    }
    
    /* CTA секция */
    .cta-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 80px 0;
        text-align: center;
        color: white;
        margin-top: 60px;
    }
    .cta-section h2 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 20px;
    }
    .cta-section p {
        font-size: 1.2rem;
        margin-bottom: 30px;
        opacity: 0.9;
    }
</style>

<!-- Hero секция -->
<section class="about-hero">
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-4 mb-lg-0">
                <span class="badge bg-light text-primary mb-3 px-3 py-2 rounded-pill">
                    <i class="bi bi-star-fill me-2"></i>Лучший магазин игр 2025
                </span>
                <h1 class="display-3 fw-bold mb-4">GameZone — Твой мир цифровых развлечений</h1>
                <p class="lead mb-4" style="opacity: 0.95;">Открой для себя тысячи игр для всех платформ по лучшим ценам. Моментальная доставка, лицензионные ключи и поддержка 24/7.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('catalog') }}" class="btn btn-light btn-lg px-4">
                        <i class="bi bi-grid me-2"></i>Каталог игр
                    </a>
                    <a href="{{ route('map') }}" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-geo-alt me-2"></i>Контакты
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <img src="https://images.unsplash.com/photo-1511512578047-dfb367046420?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="img-fluid rounded-4 shadow-lg" alt="GameZone">
            </div>
        </div>
    </div>
</section>

<!-- Статистика -->
<div class="container">
    <div class="stats-section">
        <div class="row">
            <div class="col-md-3 col-6 stat-card">
                <span class="stat-number">5K+</span>
                <span class="stat-label">Игр в каталоге</span>
            </div>
            <div class="col-md-3 col-6 stat-card">
                <span class="stat-number">50K+</span>
                <span class="stat-label">Довольных клиентов</span>
            </div>
            <div class="col-md-3 col-6 stat-card">
                <span class="stat-number">24/7</span>
                <span class="stat-label">Поддержка</span>
            </div>
            <div class="col-md-3 col-6 stat-card">
                <span class="stat-number">4.9★</span>
                <span class="stat-label">Рейтинг</span>
            </div>
        </div>
    </div>
</div>

<!-- Преимущества -->
<section class="about-section">
    <div class="container">
        <div class="section-title-wrap">
            <h2 class="section-title">Почему выбирают нас</h2>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-lightning"></i>
                </div>
                <h5>Моментальная доставка</h5>
                <p>Ключи приходят на email сразу после оплаты. Никакого ожидания, начинай играть немедленно.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h5>Лицензионные ключи</h5>
                <p>Только официальные ключи от прямых поставщиков. Steam, Epic Games, PlayStation, Xbox.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-tags"></i>
                </div>
                <h5>Лучшие цены</h5>
                <p>Цены до 50% ниже официальных магазинов. Регулярные скидки и акции для постоянных клиентов.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-headset"></i>
                </div>
                <h5>Поддержка 24/7</h5>
                <p>Помощь с активацией и любые вопросы. Отвечаем в течение 5 минут в любое время суток.</p>
            </div>
        </div>
    </div>
</section>

<!-- Новинки -->
<section class="products-section">
    <div class="container">
        <div class="section-title-wrap">
            <h2 class="section-title">Новые релизы</h2>
        </div>
        <div class="row g-4">
            @foreach($products as $product)
            <div class="col-md-4">
                <div class="product-card">
                    <div class="product-img-wrap">
                        <span class="badge bg-danger position-absolute top-0 start-0 m-3 z-3">Новинка</span>
                        <img src="{{$product->image}}" class="product-img" alt="{{$product->name}}">
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            @if(isset($product->platform))
                            <span class="badge bg-secondary me-1">{{$product->platform}}</span>
                            @endif
                            @if(isset($product->genre))
                            <span class="badge bg-info text-dark">{{$product->genre}}</span>
                            @endif
                        </div>
                        <h5 class="card-title">{{$product->name}}</h5>
                        <p class="price-text">{{number_format($product->price, 0, '.', ' ')}} ₽</p>
                        <a href="{{ route('product', ['id' => $product->id]) }}" class="btn btn-outline-primary w-100">Подробнее</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('catalog') }}" class="btn btn-primary btn-lg px-5">
                <i class="bi bi-grid me-2"></i>Смотреть все игры
            </a>
        </div>
    </div>
</section>

<!-- Отзывы -->
<section class="reviews-section">
    <div class="container">
        <div class="section-title-wrap">
            <h2 class="section-title">Отзывы геймеров</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="review-card">
                    <div class="review-header">
                        <div class="avatar bg-primary">АП</div>
                        <div class="review-info">
                            <h6>Алексей Петров</h6>
                            <small>PC Геймер</small>
                        </div>
                    </div>
                    <div class="text-warning mb-3">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="review-text">"Купил Cyberpunk 2077 за полцены от Steam! Ключ пришел моментально, активировался без проблем. Теперь только здесь покупаю."</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="review-card">
                    <div class="review-header">
                        <div class="avatar bg-success">МС</div>
                        <div class="review-info">
                            <h6>Мария Сидорова</h6>
                            <small>Консольный геймер</small>
                        </div>
                    </div>
                    <div class="text-warning mb-3">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-half"></i>
                    </div>
                    <p class="review-text">"Покупаю игры для PS5 уже больше года. Всегда самые низкие цены, а поддержка помогает с любыми вопросами."</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="review-card">
                    <div class="review-header">
                        <div class="avatar bg-warning text-dark">КИ</div>
                        <div class="review-info">
                            <h6>Кирилл Иванов</h6>
                            <small>Стример</small>
                        </div>
                    </div>
                    <div class="text-warning mb-3">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="review-text">"Закупаю здесь игры для стримов. Низкие цены позволяют экономить бюджет канала. Рекомендую!"</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <h2>Готов начать играть?</h2>
        <p>Присоединяйся к 50,000+ геймеров, которые уже выбирают GameZone</p>
        <a href="{{ route('catalog') }}" class="btn btn-light btn-lg px-5">
            <i class="bi bi-cart me-2"></i>Перейти в каталог
        </a>
    </div>
</section>
@endsection
