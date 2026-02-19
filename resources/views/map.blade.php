@extends('layouts.app')

@section('content')
<style>
    /* Hero */
    .map-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 80px 0 120px;
        position: relative;
    }
    .map-hero::after {
        content: '';
        position: absolute;
        bottom: -60px;
        left: 0;
        right: 0;
        height: 120px;
        background: white;
        clip-path: polygon(0 100%, 100% 100%, 100% 0, 50% 100%, 0 0);
    }
    
    /* Карточки контактов */
    .contacts-section {
        padding: 80px 0;
    }
    .contact-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 50px;
    }
    .contact-item {
        background: white;
        border-radius: 20px;
        padding: 35px 30px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 1px solid #e0e0e0;
    }
    .contact-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.15);
        border-color: #667eea;
    }
    .contact-icon-wrap {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2rem;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }
    .contact-item h5 {
        color: #333;
        font-weight: 600;
        margin-bottom: 10px;
    }
    .contact-item p {
        color: #666;
        margin-bottom: 5px;
    }
    .contact-item small {
        color: #999;
    }
    
    /* Карта */
    .map-section {
        padding: 0 0 80px;
    }
    .map-wrapper {
        border-radius: 25px;
        overflow: hidden;
        box-shadow: 0 15px 50px rgba(0,0,0,0.1);
        margin-bottom: 50px;
    }
    
    /* Форма */
    .feedback-section {
        background: linear-gradient(135deg, #f8f9ff 0%, #e8eaff 100%);
        padding: 80px 0;
        border-radius: 30px;
    }
    .feedback-card {
        background: white;
        border-radius: 25px;
        padding: 50px;
        box-shadow: 0 15px 50px rgba(0,0,0,0.1);
    }
    .feedback-card h3 {
        color: #333;
        font-weight: 700;
    }
    .form-label {
        color: #555;
        font-weight: 600;
        margin-bottom: 8px;
    }
    .form-control {
        border-radius: 12px;
        border: 2px solid #e0e0e0;
        padding: 14px 18px;
        font-size: 1rem;
    }
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.2);
    }
    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 16px 40px;
        font-weight: 600;
        font-size: 1.05rem;
        border-radius: 12px;
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
    }
    
    /* Инфо блок */
    .office-info {
        background: white;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }
    .office-info h5 {
        color: #333;
        font-weight: 600;
        margin-bottom: 20px;
    }
    .office-list li {
        color: #555;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
    }
    .office-list i {
        margin-right: 12px;
        color: #28a745;
    }
</style>

<!-- Hero -->
<section class="map-hero">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">
            <i class="bi bi-geo-alt me-2"></i>Контакты
        </h1>
        <p class="lead" style="opacity: 0.9;">Свяжитесь с нами любым удобным способом</p>
    </div>
</section>

<!-- Контакты -->
<section class="contacts-section">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-item">
                <div class="contact-icon-wrap">
                    <i class="bi bi-geo-alt"></i>
                </div>
                <h5>Адрес</h5>
                <p>г. Москва, ул. Геймерская, 42</p>
                <small>БЦ "Стар Сити", 5 этаж</small>
            </div>
            <div class="contact-item">
                <div class="contact-icon-wrap">
                    <i class="bi bi-telephone"></i>
                </div>
                <h5>Телефон</h5>
                <p>+7 (495) 765-43-21</p>
                <small>Многоканальный</small>
            </div>
            <div class="contact-item">
                <div class="contact-icon-wrap">
                    <i class="bi bi-envelope"></i>
                </div>
                <h5>Email</h5>
                <p>support@gamezone.ru</p>
                <small>Ответ в течение часа</small>
            </div>
            <div class="contact-item">
                <div class="contact-icon-wrap">
                    <i class="bi bi-clock"></i>
                </div>
                <h5>Режим работы</h5>
                <p>Пн-Пт: 9:00 - 20:00</p>
                <small>Сб-Вс: 10:00 - 18:00</small>
            </div>
        </div>
        
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="office-info">
                    <h5><i class="bi bi-building me-2 text-primary"></i>В нашем офисе</h5>
                    <ul class="office-list list-unstyled">
                        <li><i class="bi bi-check-circle-fill"></i>Протестировать игры перед покупкой</li>
                        <li><i class="bi bi-check-circle-fill"></i>Получить консультацию специалиста</li>
                        <li><i class="bi bi-check-circle-fill"></i>Оформить покупку наличными</li>
                        <li><i class="bi bi-check-circle-fill"></i>Получить техническую поддержку</li>
                        <li><i class="bi bi-check-circle-fill"></i>Обменять или вернуть товар</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="map-wrapper">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3A8d4e9e2c27e851b29da9e9e465b42c46392460949ba24db0e9beccd98a55b5eb&amp;source=constructor" frameborder="0"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Форма -->
<section class="feedback-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="feedback-card text-center">
                    <h3 class="mb-2">Остались вопросы?</h3>
                    <p class="text-muted mb-4">Напишите нам — ответим в течение 15 минут</p>

                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>{{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('sendFeedback') }}" class="text-start">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Имя</label>
                                <input type="text" class="form-control" id="name" name="name" required placeholder="Как к вам обращаться">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Телефон</label>
                                <input type="tel" class="form-control" id="phone" name="phone" required placeholder="+7 (___) ___-__-__">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required placeholder="example@mail.ru">
                        </div>
                        <div class="mb-4">
                            <label for="message" class="form-label">Сообщение</label>
                            <textarea class="form-control" id="message" name="message" rows="4" placeholder="Опишите ваш вопрос..."></textarea>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-submit">
                                <i class="bi bi-send me-2"></i>Отправить сообщение
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
