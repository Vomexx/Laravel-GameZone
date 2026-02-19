@extends('layouts.app')

@section('content')
<style>
    .form-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 50px 0;
    }
    .form-card {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    }
    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }
    .form-control, .form-select {
        border-radius: 10px;
        border: 2px solid #e0e0e0;
        padding: 12px 15px;
    }
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    .btn-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        padding: 12px 30px;
        font-weight: 600;
    }
    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(40, 167, 69, 0.3);
    }
    .input-icon {
        position: relative;
    }
    .input-icon i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #667eea;
    }
    .input-icon .form-control {
        padding-left: 45px;
    }
</style>

<section class="form-hero">
    <div class="container">
        <h1 class="fw-bold mb-2">
            <i class="bi bi-plus-circle me-2"></i>Добавить игру
        </h1>
        <p class="mb-0">Заполните форму для добавления нового товара</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-card">
                    @if(session('msg'))
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>{{ session('msg') }}
                        </div>
                    @endif

                    <form action="{{route('img')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        
                        <h5 class="mb-3" style="color: #555;"><i class="bi bi-image me-2"></i>Основная информация</h5>
                        
                        <div class="mb-4">
                            <label for="name_product" class="form-label">Название игры *</label>
                            <div class="input-icon">
                                <i class="bi bi-controller"></i>
                                <input type="text" class="form-control" id="name_product" name="name_product" required placeholder="Введите название игры">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label">Описание игры *</label>
                            <textarea class="form-control" id="description" name="description" rows="4" required placeholder="Опишите игру..."></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="image" class="form-label">Обложка игры *</label>
                            <input class="form-control" type="file" id="image" accept="image/*" name="image" required>
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3" style="color: #555;"><i class="bi bi-tag me-2"></i>Цена и категория</h5>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="price" class="form-label">Цена (₽) *</label>
                                <div class="input-icon">
                                    <i class="bi bi-currency-rub"></i>
                                    <input type="text" class="form-control" id="price" name="price" required placeholder="0">
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="platform" class="form-label">Платформа</label>
                                <select class="form-select" id="platform" name="platform">
                                    <option value="PC">PC</option>
                                    <option value="PlayStation">PlayStation</option>
                                    <option value="Xbox">Xbox</option>
                                    <option value="Nintendo">Nintendo</option>
                                    <option value="Multiplatform">Multiplatform</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="genre" class="form-label">Жанр</label>
                                <select class="form-select" id="genre" name="genre">
                                    <option value="Экшен">Экшен</option>
                                    <option value="RPG">RPG</option>
                                    <option value="Шутер">Шутер</option>
                                    <option value="Стратегия">Стратегия</option>
                                    <option value="Симулятор">Симулятор</option>
                                    <option value="Приключение">Приключение</option>
                                    <option value="Спорт">Спорт</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="developer" class="form-label">Разработчик</label>
                                <input type="text" class="form-control" id="developer" name="developer" placeholder="Название студии">
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3" style="color: #555;"><i class="bi bi-box me-2"></i>Детали</h5>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="release_year" class="form-label">Год выхода</label>
                                <input type="text" class="form-control" id="release_year" name="release_year" placeholder="2025">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="country" class="form-label">Страна</label>
                                <input type="text" class="form-control" id="country" name="country" placeholder="Страна разработки">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="model" class="form-label">Модель/Издание</label>
                                <input type="text" class="form-control" id="model" name="model" placeholder="Standard, Deluxe, и т.д.">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="in_stock" class="form-label">Количество ключей *</label>
                                <input type="number" class="form-control" id="in_stock" name="in_stock" value="1" min="0" required>
                            </div>
                        </div>

                        <input type="hidden" id="created_at" name="created_at" value="{{ date('Y-m-d') }}">

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-check-lg me-2"></i>Добавить игру
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
