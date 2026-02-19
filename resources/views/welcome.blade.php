@extends('layouts.app')

@section('content')
    <main>
        <!-- Страница "О нас" -->
        <section class="about-section py-5">
            <div class="container">
                <div class="row align-items-center  ">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <img src="image/icons8-printer-64.png" alt="Copy Star" class="company-logo mb-4">
                        <h1 class="display-5 fw-bold mb-4">Качественное оборудование для вашего бизнеса</h1>
                        <p class="lead mb-4">Мы предоставляем лучшие решения в области копировальной техники с 2022 года.</p>
                        <p class="mb-4">Наша миссия - сделать передовые технологии доступными для каждого бизнеса, обеспечивая надежность, качество и превосходный сервис.</p>
                        <a href="{{ route('catalog') }}" class="btn btn-primary btn-lg">Перейти в каталог</a>
                    </div>
                    <div class="col-lg-6">
                        <img src="https://kopernik62.ru/pictures/1690.jpg" class="img-fluid rounded shadow" alt="О компании Copy Star">
                    </div>
                </div>
            </div>
        </section>

        <!-- Слайдер "Новинки компании" -->
        <!-- Слайдер "Новинки компании" -->
        <section class="new-products-section py-5 bg-light">
            <div class="container">
                <h2 class="text-center section-title mb-5">Новинки компании</h2>

                <div id="newProductsCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#newProductsCarousel" data-bs-slide-to="0" class="active"></button>
                        <button type="button" data-bs-target="#newProductsCarousel" data-bs-slide-to="1"></button>
                        <button type="button" data-bs-target="#newProductsCarousel" data-bs-slide-to="2"></button>
                    </div>
                    <div class="carousel-inner">

                        <!-- Слайд 1 -->
                        <div class="carousel-item active">
                            <div class="row">
                                <!-- Карточка 1 -->
                                @foreach($products as $product)

                                    <div class="col-md-4 mb-4">
                                        <div class="card product-card h-100">
                                            <span class="badge bg-accent position-absolute top-0 end-0 m-2">Новинка</span>
                                            <img src="{{$product->image}}" class="card-img-top product-img" alt="{{$product->name}}">
                                            <div class="card-body d-flex flex-column">
                                                <h5 class="card-title">{{$product->name}}</h5>
                                                <p class="card-text text-muted">{{$product->description}}</p>
                                                <div class="mt-auto">
                                                    <p class="fw-bold text-primary h4">{{$product->price}}</p>
                                                    <div class="d-grid gap-2">
                                                        <a href="{{ route('product', ['id' => $product->id]) }}" class="btn btn-outline-primary">Подробнее</a>
                                                        <button class="btn btn-primary">
                                                            <i class="bi bi-cart-plus me-2"></i>В корзину
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                <!-- Карточка 2 -->


                                <!-- Карточка 3 -->

                            </div>
                        </div>




                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#newProductsCarousel" data-bs-slide="prev">
    <span class="carousel-control-icon bg-primary rounded-circle">
        <i class="bi bi-chevron-left"></i>
    </span>
                        <span class="visually-hidden">Предыдущий</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#newProductsCarousel" data-bs-slide="next">
    <span class="carousel-control-icon bg-primary rounded-circle">
        <i class="bi bi-chevron-right"></i>
    </span>
                        <span class="visually-hidden">Следующий</span>
                    </button>
                </div>
            </div>
        </section>
        <!-- Популярные товары -->
        <section class="py-5">
            <div class="container">
                <h2 class="text-center section-title mb-5">Популярные товары</h2>
                <div class="row">
                    <!-- Карточка товара 1 -->
                    @foreach($products as $product)
                        <div class="col-md-4 mb-4">
                            <div class="card product-card fade-in">
                                <img src="{{$product->image}}" class="card-img-top product-img" alt="{{$product->name}}">
                                <div class="card-body">
                                    <h5 class="card-title">{{$product->name}}</h5>
                                    <p class="card-text">{{$product->description}}</p>
                                    <div class="mt-auto">
                                        <p class="fw-bold text-primary h4">{{$product->price}}</p>
                                        <div class="d-grid">
                                            <a href="{{ route('product', ['id' => $product->id]) }}" class="btn btn-outline-primary">Подробнее</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Карточка товара 2 -->


                    <div class="text-center mt-4">
                        <a href="{{ route('catalog') }}" class="btn btn-outline-secondary btn-lg">Смотреть все товары</a>
                    </div>
                </div>
        </section>
        <!-- Преимущества -->
        <section class="py-5 bg-white">
            <div class="container">
                <h2 class="text-center section-title mb-5">Почему выбирают Copy Star?</h2>
                <div class="row">
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="text-center">
                            <div class="feature-icon mb-3">
                                <i class="bi bi-truck display-4 text-primary"></i>
                            </div>
                            <h5>Бесплатная доставка</h5>
                            <p class="text-muted">По всей России при заказе от 20 000 ₽</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="text-center">
                            <div class="feature-icon mb-3">
                                <i class="bi bi-shield-check display-4 text-primary"></i>
                            </div>
                            <h5>Гарантия 2 года</h5>
                            <p class="text-muted">Официальная гарантия на все товары</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="text-center">
                            <div class="feature-icon mb-3">
                                <i class="bi bi-headset display-4 text-primary"></i>
                            </div>
                            <h5>Поддержка 24/7</h5>
                            <p class="text-muted">Круглосуточная техническая поддержка</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="text-center">
                            <div class="feature-icon mb-3">
                                <i class="bi bi-arrow-left-right display-4 text-primary"></i>
                            </div>
                            <h5>Легкий возврат</h5>
                            <p class="text-muted">Возврат товара в течение 14 дней</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Отзывы клиентов -->
        <section class="py-5 bg-light">
            <div class="container">
                <h2 class="text-center section-title mb-5">Отзывы наших клиентов</h2>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                        <span class="fw-bold">ИП</span>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Иван Петров</h6>
                                        <small class="text-muted">Малый бизнес</small>
                                    </div>
                                </div>
                                <div class="text-warning mb-2">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                                <p class="card-text">"Закупили принтеры для всего офиса. Работают без нареканий уже полгода. Отличное качество печати и надежность."</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                        <span class="fw-bold">МС</span>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Мария Сидорова</h6>
                                        <small class="text-muted">Фрилансер</small>
                                    </div>
                                </div>
                                <div class="text-warning mb-2">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-half"></i>
                                </div>
                                <p class="card-text">"Пользуюсь струйным принтером для домашней печати. Отличное качество цветной печати, экономичный расход чернил."</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                        <span class="fw-bold">ОК</span>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Олег Козлов</h6>
                                        <small class="text-muted">Копицентр</small>
                                    </div>
                                </div>
                                <div class="text-warning mb-2">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                                <p class="card-text">"Профессиональное оборудование для нашего копицентра. Высокая производительность и надежность в работе."</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Блог/Полезные статьи -->
        <section class="py-5">
            <div class="container">
                <h2 class="text-center section-title mb-5">Полезные статьи</h2>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <img src="https://via.placeholder.com/300x200/6c757d/ffffff?text=Выбор+принтера" class="card-img-top" alt="Как выбрать принтер">
                            <div class="card-body">
                                <span class="badge bg-primary mb-2">Советы</span>
                                <h5 class="card-title">Как выбрать принтер для офиса</h5>
                                <p class="card-text text-muted">Руководство по выбору оптимального принтера для вашего бизнеса с учетом объема печати и требований.</p>
                                <a href="#" class="btn btn-link p-0 text-primary">Читать далее →</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <img src="https://via.placeholder.com/300x200/0d6efd/ffffff?text=Обслуживание" class="card-img-top" alt="Обслуживание техники">
                            <div class="card-body">
                                <span class="badge bg-success mb-2">Обслуживание</span>
                                <h5 class="card-title">Уход за оргтехникой</h5>
                                <p class="card-text text-muted">Простые советы по продлению срока службы вашей оргтехники и предотвращению поломок.</p>
                                <a href="#" class="btn btn-link p-0 text-primary">Читать далее →</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <img src="https://via.placeholder.com/300x200/dc3545/ffffff?text=Экономия" class="card-img-top" alt="Экономия на расходниках">
                            <div class="card-body">
                                <span class="badge bg-warning mb-2">Экономия</span>
                                <h5 class="card-title">Как экономить на расходных материалах</h5>
                                <p class="card-text text-muted">Эффективные способы снижения затрат на картриджи и тонер без потери качества печати.</p>
                                <a href="#" class="btn btn-link p-0 text-primary">Читать далее →</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA секция -->

    </main>

@endsection
