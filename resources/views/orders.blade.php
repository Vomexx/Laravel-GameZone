@extends('layouts.app')

@section('content')
<style>
    .orders-page {
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 40px 20px;
    }
    .orders-card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        max-width: 1200px;
        margin: 0 auto;
    }
    .orders-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px;
        text-align: center;
    }
    .orders-header i {
        font-size: 2.5rem;
        margin-bottom: 10px;
    }
    .orders-header h2 {
        margin: 0;
        font-weight: 600;
    }
    .orders-body {
        padding: 30px;
    }
    .table {
        margin-bottom: 0;
    }
    .table thead th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 15px;
        font-weight: 600;
    }
    .table tbody tr {
        transition: background 0.3s ease;
    }
    .table tbody tr:hover {
        background: #f8f9ff;
    }
    .table tbody td {
        padding: 15px;
        vertical-align: middle;
    }
    .status-badge {
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .status-new {
        background: #d4edda;
        color: #155724;
    }
    .status-processing {
        background: #fff3cd;
        color: #856404;
    }
    .status-completed {
        background: #d1ecf1;
        color: #0c5460;
    }
    .status-cancelled {
        background: #f8d7da;
        color: #721c24;
    }
    .empty-orders {
        text-align: center;
        padding: 40px;
        color: #888;
    }
    .empty-orders i {
        font-size: 4rem;
        color: #667eea;
        margin-bottom: 20px;
    }
</style>

<div class="orders-page">
    <div class="orders-card">
        <div class="orders-header">
            <i class="bi bi-bag-check"></i>
            <h2>{{ __('Мои заказы') }}</h2>
        </div>
        <div class="orders-body">
            @if($orders && $orders->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">{{ __('Покупатель') }}</th>
                            <th scope="col">{{ __('Статус') }}</th>
                            <th scope="col">{{ __('Товары') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <th scope="row">{{ $order->id }}</th>
                                <td>{{ $order->product && $order->product->count() > 0 ? $order->product->first()->u_name : 'N/A' }}</td>
                                <td>
                                    @php
                                        $statusClass = 'status-new';
                                        $statusLabel = $order->status;
                                        if(strtolower($order->status) == 'processing') {
                                            $statusClass = 'status-processing';
                                            $statusLabel = 'В обработке';
                                        } elseif(strtolower($order->status) == 'completed') {
                                            $statusClass = 'status-completed';
                                            $statusLabel = 'Выполнен';
                                        } elseif(strtolower($order->status) == 'cancelled') {
                                            $statusClass = 'status-cancelled';
                                            $statusLabel = 'Отменён';
                                        } elseif(strtolower($order->status) == 'new') {
                                            $statusClass = 'status-new';
                                            $statusLabel = 'Новый';
                                        }
                                    @endphp
                                    <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                                </td>
                                <td>
                                    @if($order->product && $order->product->count() > 0)
                                        @foreach($order->product as $product)
                                            {{ $product->p_name }} — {{ $product->quantity }} шт.<br>
                                        @endforeach
                                    @else
                                        <span class="text-muted">Нет товаров</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-orders">
                    <i class="bi bi-cart-x"></i>
                    <h4>{{ __('У вас пока нет заказов') }}</h4>
                    <p>{{ __('Перейдите в каталог, чтобы сделать первый заказ') }}</p>
                    <a href="{{ route('catalog') }}" class="btn btn-primary">
                        <i class="bi bi-grid me-2"></i>{{ __('В каталог') }}
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
