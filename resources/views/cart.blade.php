@extends('layouts.app')

@section('content')
<style>
    .cart-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 50px 0;
    }
    .cart-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        padding: 30px;
    }
    .cart-item {
        background: #f8f9ff;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
        transition: box-shadow 0.3s ease;
        border: 1px solid #e0e0e0;
    }
    .cart-item:hover {
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    .cart-item img {
        border-radius: 10px;
        width: 100%;
        height: 150px;
        object-fit: cover;
    }
    .quantity-controls {
        display: flex;
        align-items: center;
    }
    .quantity-btn {
        width: 35px;
        height: 35px;
        border: 2px solid #e0e0e0;
        background: white;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        color: #667eea;
    }
    .quantity-btn:hover {
        border-color: #667eea;
        background: #667eea;
        color: white;
    }
    .summary-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        border: 1px solid #e0e0e0;
    }
    .summary-card h5 {
        color: #333;
        font-weight: 700;
    }
    .summary-item {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }
    .summary-item:last-child {
        border-bottom: none;
    }
    .summary-item span:first-child {
        color: #555;
        font-weight: 500;
    }
    .summary-item span:last-child {
        color: #333;
        font-weight: 600;
    }
    .summary-total {
        display: flex;
        justify-content: space-between;
        padding: 15px 0;
        margin-top: 10px;
        border-top: 2px solid #667eea;
    }
    .summary-total span:first-child {
        color: #333;
        font-weight: 700;
        font-size: 1.1rem;
    }
    .summary-total span:last-child {
        color: #667eea;
        font-weight: 700;
        font-size: 1.3rem;
    }
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        color: white;
    }
    .text-primary {
        color: #667eea !important;
    }
    .text-success {
        color: #28a745 !important;
    }
    .text-muted {
        color: #6c757d !important;
    }
</style>

<section class="cart-hero">
    <div class="container">
        <h1 class="fw-bold mb-2">
            <i class="bi bi-cart3 me-2"></i>Корзина покупок
        </h1>
        <p class="mb-0">Проверьте ваш заказ перед оформлением</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        @if($cart && $cart->count() > 0)
        <div class="row">
            <div class="col-lg-8">
                <div class="cart-card">
                    @foreach($cart as $item)
                    <div class="cart-item" data-price="{{ $item->price }}" data-id="{{ $item->id }}">
                        <div class="row align-items-center">
                            <div class="col-md-2 mb-3 mb-md-0">
                                <img src="{{ $item->image }}" alt="{{ $item->name }}">
                            </div>
                            <div class="col-md-4 mb-3 mb-md-0">
                                <h5 class="mb-1 text-dark">{{ $item->name }}</h5>
                                <p class="text-muted mb-0 small">{{ $item->model }}</p>
                                <span class="badge bg-success">В наличии</span>
                            </div>
                            <div class="col-md-3 mb-3 mb-md-0">
                                <div class="quantity-controls">
                                    <button class="quantity-btn" onclick="updateQuantity(this, -1)">
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <span class="mx-3 fw-bold text-dark quantity-value">1</span>
                                    <button class="quantity-btn" onclick="updateQuantity(this, 1)">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                                <small class="text-muted d-block mt-1">Доступно: {{ $item->in_stock }}</small>
                            </div>
                            <div class="col-md-2 mb-3 mb-md-0">
                                <div class="text-end">
                                    <span class="h5 text-primary fw-bold item-total">{{ number_format($item->price, 0, '.', ' ') }} ₽</span>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <form method="POST" action="{{ route('remove') }}">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $item->id }}">
                                    <button class="btn btn-link text-danger p-0 fs-4">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="d-flex gap-3 mt-4">
                    <a href="{{ route('catalog') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Продолжить покупки
                    </a>
                    <form method="POST" action="{{ route('remove_add') }}">
                        @csrf
                        <button class="btn btn-outline-danger">
                            <i class="bi bi-trash me-2"></i>Очистить корзину
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="summary-card sticky-top" style="top: 100px;">
                    <h5 class="mb-4"><i class="bi bi-receipt me-2"></i>Итоги заказа</h5>
                    
                    <div class="summary-item">
                        <span>Товары (<span id="items-count">0</span> шт.):</span>
                        <span id="subtotal">0 ₽</span>
                    </div>
                    <div class="summary-item">
                        <span>Скидка:</span>
                        <span class="text-success" id="discount">-0 ₽</span>
                    </div>
                    <div class="summary-item">
                        <span>Доставка:</span>
                        <span class="text-success">Бесплатно</span>
                    </div>
                    
                    <div class="summary-total">
                        <span>Итого:</span>
                        <span id="total">0 ₽</span>
                    </div>
                    
                    <a href="{{ route('add_order') }}" class="btn btn-primary w-100 btn-lg mt-3">
                        <i class="bi bi-check-circle me-2"></i>Оформить заказ
                    </a>
                    
                    <div class="text-center mt-4">
                        <div class="row">
                            <div class="col-4">
                                <i class="bi bi-truck text-primary d-block mb-1 fs-4"></i>
                                <small class="text-muted">Доставка 1-3 дня</small>
                            </div>
                            <div class="col-4">
                                <i class="bi bi-shield-check text-primary d-block mb-1 fs-4"></i>
                                <small class="text-muted">Гарантия</small>
                            </div>
                            <div class="col-4">
                                <i class="bi bi-arrow-left-right text-primary d-block mb-1 fs-4"></i>
                                <small class="text-muted">Возврат</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-cart-x" style="font-size: 5rem; color: #667eea;"></i>
            <h3 class="mt-4 text-dark">Ваша корзина пуста</h3>
            <p class="text-muted">Перейдите в каталог, чтобы добавить товары</p>
            <a href="{{ route('catalog') }}" class="btn btn-primary btn-lg mt-3">
                <i class="bi bi-grid me-2"></i>В каталог
            </a>
        </div>
        @endif
    </div>
</section>

<script>
function updateQuantity(button, change) {
    const row = button.closest('.cart-item');
    const quantityEl = row.querySelector('.quantity-value');
    let quantity = parseInt(quantityEl.textContent);
    quantity += change;
    
    if (quantity < 1) quantity = 1;
    
    quantityEl.textContent = quantity;
    
    // Обновляем сумму для этого товара
    const price = parseFloat(row.dataset.price);
    const itemTotalEl = row.querySelector('.item-total');
    itemTotalEl.textContent = (price * quantity).toLocaleString('ru-RU') + ' ₽';
    
    // Пересчитываем итоги
    updateTotals();
}

function updateTotals() {
    let total = 0;
    let itemsCount = 0;
    
    document.querySelectorAll('.cart-item').forEach(item => {
        const price = parseFloat(item.dataset.price);
        const quantity = parseInt(item.querySelector('.quantity-value').textContent);
        total += price * quantity;
        itemsCount += quantity;
    });
    
    document.getElementById('items-count').textContent = itemsCount;
    document.getElementById('subtotal').textContent = total.toLocaleString('ru-RU') + ' ₽';
    document.getElementById('total').textContent = total.toLocaleString('ru-RU') + ' ₽';
}

// Инициализация при загрузке
document.addEventListener('DOMContentLoaded', function() {
    updateTotals();
});
</script>
@endsection
