@extends('layouts.app')

@section('content')
<style>
    /* Hero */
    .product-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 40px 0;
    }
    .breadcrumb-custom {
        background: rgba(255,255,255,0.1);
        border-radius: 50px;
        padding: 10px 25px;
        display: inline-block;
    }
    .breadcrumb-custom a {
        color: white;
        text-decoration: none;
    }
    
    /* Продукт */
    .product-section {
        padding: 60px 0;
    }
    .product-main {
        background: white;
        border-radius: 25px;
        overflow: hidden;
        box-shadow: 0 15px 50px rgba(0,0,0,0.1);
        margin-bottom: 40px;
    }
    .product-gallery-wrap {
        padding: 40px;
        background: #f8f9ff;
    }
    .product-gallery-wrap img {
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        width: 100%;
    }
    .product-info-wrap {
        padding: 50px 40px;
    }
    .product-badge {
        display: inline-block;
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 20px;
    }
    .product-title {
        color: #333;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 15px;
    }
    .product-desc {
        color: #666;
        font-size: 1.1rem;
        line-height: 1.7;
        margin-bottom: 25px;
    }
    .product-price-block {
        background: linear-gradient(135deg, #f8f9ff, #e8eaff);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
    }
    .price-big {
        font-size: 3rem;
        font-weight: 700;
        color: #667eea;
        line-height: 1;
    }
    .price-label {
        color: #888;
        font-size: 0.9rem;
    }
    
    /* Количество */
    .quantity-wrapper {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
    }
    .quantity-control {
        display: flex;
        align-items: center;
        background: white;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        overflow: hidden;
    }
    .quantity-btn {
        width: 45px;
        height: 45px;
        border: none;
        background: #f8f9ff;
        color: #667eea;
        font-size: 1.3rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .quantity-btn:hover {
        background: #667eea;
        color: white;
    }
    .quantity-value {
        width: 60px;
        text-align: center;
        font-weight: 700;
        font-size: 1.2rem;
        color: #333;
    }
    
    /* Характеристики */
    .specs-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .specs-list li {
        display: flex;
        justify-content: space-between;
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }
    .specs-list li:last-child {
        border-bottom: none;
    }
    .specs-list .label {
        color: #888;
    }
    .specs-list .value {
        color: #333;
        font-weight: 600;
    }
    
    /* Инфо блоки */
    .info-blocks {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 40px;
    }
    .info-block {
        text-align: center;
        padding: 25px;
        background: #f8f9ff;
        border-radius: 15px;
    }
    .info-block i {
        font-size: 2.5rem;
        color: #667eea;
        margin-bottom: 15px;
    }
    .info-block span {
        color: #555;
        font-weight: 600;
    }
    
    /* Вкладки */
    .tabs-wrapper {
        background: white;
        border-radius: 25px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    }
    .tabs-header {
        display: flex;
        background: #f8f9ff;
        border-bottom: 2px solid #e0e0e0;
    }
    .tab-btn {
        flex: 1;
        padding: 20px;
        border: none;
        background: none;
        font-weight: 600;
        color: #888;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 1rem;
    }
    .tab-btn:hover {
        color: #667eea;
        background: rgba(102, 126, 234, 0.05);
    }
    .tab-btn.active {
        color: #667eea;
        border-bottom: 3px solid #667eea;
        background: white;
    }
    .tab-content {
        padding: 40px;
    }
    .tab-pane {
        display: none;
    }
    .tab-pane.active {
        display: block;
    }
    
    /* Отзывы */
    .review-item {
        background: #f8f9ff;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 20px;
    }
    .review-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
    }
    .review-author {
        font-weight: 600;
        color: #333;
    }
    .review-text {
        color: #555;
        line-height: 1.6;
    }
</style>

<section class="product-hero">
    <div class="container">
        <nav class="breadcrumb-custom">
            <a href="{{ route('why') }}">Главная</a> / 
            <a href="{{ route('catalog') }}">Каталог</a> / 
            <span>Товар</span>
        </nav>
    </div>
</section>

<section class="product-section">
    <div class="container">
        @foreach($card as $cards)
        <!-- Основной блок -->
        <div class="product-main">
            <div class="row g-0">
                <div class="col-lg-6">
                    <div class="product-gallery-wrap">
                        <img src="{{$cards->image}}" alt="{{$cards->name}}">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="product-info-wrap">
                        <span class="product-badge">
                            <i class="bi bi-check-circle me-2"></i>В наличии
                        </span>
                        <h1 class="product-title">{{$cards->name}}</h1>
                        <p class="product-desc">{{$cards->description}}</p>
                        
                        <div class="product-price-block">
                            <div class="price-big">{{$cards->price}} ₽</div>
                            <div class="price-label">Лицензионный ключ</div>
                        </div>
                        
                        <div class="quantity-wrapper">
                            <span class="fw-bold">Количество:</span>
                            <div class="quantity-control">
                                <button class="quantity-btn" onclick="decreaseQuantity()">−</button>
                                <span class="quantity-value" id="quantity">1</span>
                                <button class="quantity-btn" onclick="increaseQuantity()">+</button>
                            </div>
                            <span class="text-muted">Доступно: {{$cards->in_stock}}</span>
                        </div>
                        
                        <form method="POST" action="{{route('add_buscket')}}">
                            @csrf
                            <input type="hidden" value="{{$cards->id}}" name="id">
                            <button class="btn btn-primary btn-lg w-100 mb-4">
                                <i class="bi bi-cart-plus me-2"></i>В корзину
                            </button>
                        </form>
                        
                        <ul class="specs-list">
                            <li>
                                <span class="label"><i class="bi bi-geo-alt me-2"></i>Страна</span>
                                <span class="value">{{$cards->country}}</span>
                            </li>
                            <li>
                                <span class="label"><i class="bi bi-calendar me-2"></i>Год выпуска</span>
                                <span class="value">{{$cards->year}}</span>
                            </li>
                            <li>
                                <span class="label"><i class="bi bi-tag me-2"></i>Модель</span>
                                <span class="value">{{$cards->model}}</span>
                            </li>
                            <li>
                                <span class="label"><i class="bi bi-pc-display me-2"></i>Платформа</span>
                                <span class="value">{{$cards->platform ?? 'PC'}}</span>
                            </li>
                        </ul>
                        
                        <div class="info-blocks">
                            <div class="info-block">
                                <i class="bi bi-truck"></i>
                                <span>Доставка<br>бесплатно</span>
                            </div>
                            <div class="info-block">
                                <i class="bi bi-shield-check"></i>
                                <span>Гарантия<br>2 года</span>
                            </div>
                            <div class="info-block">
                                <i class="bi bi-arrow-left-right"></i>
                                <span>Возврат<br>14 дней</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Вкладки -->
        <div class="tabs-wrapper">
            <div class="tabs-header">
                <button class="tab-btn active" onclick="switchTab('description')">Описание</button>
                <button class="tab-btn" onclick="switchTab('specs')">Характеристики</button>
                <button class="tab-btn" onclick="switchTab('reviews')">Отзывы</button>
            </div>
            <div class="tab-content">
                <div id="description" class="tab-pane active">
                    <h4 class="mb-4">О продукте</h4>
                    <p style="color: #555; line-height: 1.8;">{{$cards->description_info}}</p>
                </div>
                <div id="specs" class="tab-pane">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table">
                                <tr><td>Тип</td><td>Лицензионный ключ</td></tr>
                                <tr><td>Платформа</td><td>{{$cards->platform ?? 'PC'}}</td></tr>
                                <tr><td>Жанр</td><td>{{$cards->genre ?? 'Не указан'}}</td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table">
                                <tr><td>Язык</td><td>Русский, Английский</td></tr>
                                <tr><td>Активация</td><td>Моментальная</td></tr>
                                <tr><td>Регион</td><td>Глобальный</td></tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div id="reviews" class="tab-pane">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="mb-0">Отзывы покупателей</h5>
                        <button class="btn btn-primary btn-sm">Написать отзыв</button>
                    </div>
                    <div class="review-item">
                        <div class="review-header">
                            <span class="review-author">Иван Петров</span>
                            <div class="text-warning">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                        <p class="review-text">Отличная игра! Ключ активировался без проблем. Доставка моментальная.</p>
                    </div>
                    <div class="review-item">
                        <div class="review-header">
                            <span class="review-author">Мария Сидорова</span>
                            <div class="text-warning">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                            </div>
                        </div>
                        <p class="review-text">Быстрая доставка, рекомендую магазин!</p>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<script>
function increaseQuantity() {
    const el = document.getElementById('quantity');
    let q = parseInt(el.textContent);
    if (q < 10) el.textContent = q + 1;
}
function decreaseQuantity() {
    const el = document.getElementById('quantity');
    let q = parseInt(el.textContent);
    if (q > 1) el.textContent = q - 1;
}
function switchTab(tabName) {
    document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById(tabName).classList.add('active');
    event.target.classList.add('active');
}
</script>
@endsection
