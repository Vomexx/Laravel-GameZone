@extends('layouts.app')

@section('content')
<style>
    /* Hero с поиском */
    .catalog-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 80px 0 100px;
        position: relative;
    }
    .catalog-hero::after {
        content: '';
        position: absolute;
        bottom: -50px;
        left: 0;
        right: 0;
        height: 100px;
        background: white;
        border-radius: 50% 50% 0 0 / 100% 100% 0 0;
    }
    .search-box {
        background: white;
        border-radius: 50px;
        padding: 8px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        max-width: 700px;
        margin: 40px auto 0;
    }
    .search-box input {
        border: none;
        padding: 15px 25px;
        font-size: 1.1rem;
        width: 100%;
        outline: none;
    }
    .search-box button {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 15px 35px;
        border-radius: 50px;
        font-weight: 600;
    }
    
    /* Фильтры sidebar */
    .catalog-wrapper {
        padding: 60px 0;
    }
    .filters-sidebar {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        position: sticky;
        top: 100px;
        max-height: calc(100vh - 120px);
        display: flex;
        flex-direction: column;
    }
    .genres-container {
        max-height: 400px;
        overflow-y: auto;
        padding-right: 10px;
    }
    .genres-container::-webkit-scrollbar {
        width: 6px;
    }
    .genres-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    .genres-container::-webkit-scrollbar-thumb {
        background: #667eea;
        border-radius: 10px;
    }
    .genres-container::-webkit-scrollbar-thumb:hover {
        background: #764ba2;
    }
    .filter-group {
        margin-bottom: 30px;
        padding-bottom: 30px;
        border-bottom: 1px solid #eee;
    }
    .filter-group:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }
    .filter-title {
        font-weight: 700;
        color: #333;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .filter-checkbox {
        display: flex;
        align-items: center;
        padding: 8px 0;
        color: #555;
        cursor: pointer;
    }
    .filter-checkbox input {
        margin-right: 10px;
        width: 18px;
        height: 18px;
        accent-color: #667eea;
    }
    
    /* Сетка товаров */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
    }
    .product-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.4s ease;
        border: 1px solid #e0e0e0;
    }
    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.2);
        border-color: #667eea;
    }
    .product-img-wrap {
        position: relative;
        height: 220px;
        overflow: hidden;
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
    .product-body {
        padding: 25px;
    }
    .product-tags {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }
    .product-title {
        color: #333;
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 10px;
        line-height: 1.4;
    }
    .product-desc {
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 15px;
        line-height: 1.5;
    }
    .product-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 15px;
        border-top: 1px solid #eee;
    }
    .product-price {
        color: #667eea;
        font-weight: 700;
        font-size: 1.4rem;
    }
    
    /* Sort dropdown */
    .sort-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 15px;
    }
    .sort-select {
        border-radius: 10px;
        border: 2px solid #e0e0e0;
        padding: 10px 20px;
        color: #333;
        min-width: 200px;
    }
    .sort-select:focus {
        border-color: #667eea;
        outline: none;
    }
    
    /* Pagination */
    .pagination-wrap {
        margin-top: 50px;
        text-align: center;
    }
</style>

<!-- Hero -->
<section class="catalog-hero">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">
            <i class="bi bi-grid-3x3-gap me-2"></i>Каталог игр
        </h1>
        <p class="lead" style="opacity: 0.9;">{{ $products->count() }} игр доступно прямо сейчас</p>
        
        <form class="search-box" method="GET" action="{{ route('catalog') }}">
            <div class="d-flex align-items-center">
                <input type="text" name="search" placeholder="Найти игру..." value="{{ request('search') }}">
                <button type="submit">
                    <i class="bi bi-search me-2"></i>Найти
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Каталог -->
<div class="catalog-wrapper">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="filters-sidebar">
                    <form method="GET" action="{{ route('catalog') }}">
                        <div class="filter-group">
                            <div class="filter-title">
                                <i class="bi bi-funnel text-primary"></i>
                                Жанры
                            </div>
                            <div class="genres-container">
                            <label class="filter-checkbox">
                                <input type="radio" name="genre" value="" {{ !request('genre') ? 'checked' : '' }}>
                                Все жанры
                            </label>
                            @foreach($genres as $g)
                                <label class="filter-checkbox">
                                    <input type="radio" name="genre" value="{{ $g }}" {{ request('genre') == $g ? 'checked' : '' }}>
                                    {{ $g }}
                                </label>
                            @endforeach
                            </div>
                        </div>
                        
                        <div class="filter-group">
                            <div class="filter-title">
                                <i class="bi bi-sliders text-primary"></i>
                                Сортировка
                            </div>
                            <select class="form-select sort-select" name="sort" onchange="this.form.submit()">
                                <option value="" {{ !request('sort') ? 'selected' : '' }}>По умолчанию</option>
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Сначала новые</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>По возрастанию цены</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>По убыванию цены</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-lg me-2"></i>Применить
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Товары -->
            <div class="col-lg-9">
                <div class="sort-bar">
                    <div>
                        <span class="text-muted">Показано: <strong>{{ $products->count() }}</strong> игр</span>
                    </div>
                </div>
                
                <div class="products-grid">
                    @forelse($products as $product)
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <span class="badge bg-success position-absolute top-0 end-0 m-3 z-3">В наличии</span>
                            <img src="{{ $product->image }}" class="product-img" alt="{{ $product->name }}">
                        </div>
                        <div class="product-body">
                            <div class="product-tags">
                                <span class="badge bg-secondary">{{ $product->category }}</span>
                                <span class="badge bg-info text-dark">{{ $product->year }}</span>
                            </div>
                            <h5 class="product-title">{{ $product->name }}</h5>
                            <p class="product-desc">{{ Str::limit($product->description, 100) }}</p>
                            <div class="product-footer">
                                <span class="product-price">{{ number_format($product->price, 0, '.', ' ') }} ₽</span>
                                <a href="{{ route('product', ['id' => $product->id]) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>
                                </a>
                            </div>
                            <form method="POST" action="{{ route('add_buscket') }}" class="mt-3">
                                @csrf
                                <input type="hidden" value="{{ $product->id }}" name="id">
                                <button class="btn btn-success w-100">
                                    <i class="bi bi-cart-plus me-2"></i>В корзину
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-search" style="font-size: 5rem; color: #ddd;"></i>
                        <h4 class="mt-4" style="color: #666;">Ничего не найдено</h4>
                        <p class="text-muted">Попробуйте изменить параметры поиска</p>
                        <a href="{{ route('catalog') }}" class="btn btn-primary">Сбросить фильтры</a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
