@extends('layouts.app')

@section('title', $food->name . ' - AT10')

@section('extra-css')
<style>
    /* ===== DETAIL PAGE ===== */
    .detail-wrapper {
        display: flex;
        gap: 50px;
        padding: 50px 0;
        align-items: flex-start;
    }

    /* Left: Image with nutrition labels */
    .detail-image-section {
        flex: 1;
        position: relative;
        min-width: 0;
    }
    .detail-image-section img {
        width: 100%;
        max-width: 480px;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(0,0,0,.1);
    }

    /* Nutrition floating labels */
    .nutrition-labels {
        position: absolute;
        top: 0;
        right: -20px;
        display: flex;
        flex-direction: column;
        gap: 30px;
        padding-top: 30px;
    }
    .nutrition-item {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .nutrition-item .line {
        width: 60px;
        height: 2px;
        background: #ccc;
    }
    .nutrition-item .label {
        white-space: nowrap;
        font-size: 14px;
        color: #555;
    }
    .nutrition-item .label strong {
        color: #333;
        font-weight: 700;
    }

    /* Right: Product info */
    .detail-info {
        flex: 1;
        min-width: 0;
    }
    .detail-info .product-name {
        font-size: 32px;
        font-weight: 900;
        text-transform: uppercase;
        color: #333;
        margin-bottom: 16px;
        letter-spacing: 1px;
    }
    .detail-info .price-row {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 24px;
    }
    .price-row .current-price {
        font-size: 24px;
        font-weight: 700;
        color: #d9534f;
    }
    .price-row .old-price {
        font-size: 16px;
        color: #aaa;
        text-decoration: line-through;
    }
    .price-row .currency {
        font-size: 13px;
        text-decoration: underline;
    }

    .detail-info .description {
        font-size: 14px;
        line-height: 1.8;
        color: #666;
        margin-bottom: 30px;
        max-width: 500px;
    }

    .btn-detail-page {
        display: inline-block;
        padding: 12px 36px;
        border: 2px solid #333;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #333;
        transition: all .3s;
    }
    .btn-detail-page:hover {
        background: #333;
        color: #fff;
    }
    .btn-edit {
        display: inline-block;
        padding: 12px 36px;
        border: 2px solid #f0ad4e;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #f0ad4e;
        transition: all .3s;
        margin-left: 10px;
    }
    .btn-edit:hover {
        background: #f0ad4e;
        color: #fff;
    }

    /* ===== BREADCRUMB ===== */
    .breadcrumb {
        padding: 16px 0;
        font-size: 13px;
        color: #888;
    }
    .breadcrumb a {
        color: #6abf4b;
        transition: color .2s;
    }
    .breadcrumb a:hover { color: #4a9e32; }

    @media (max-width: 768px) {
        .detail-wrapper {
            flex-direction: column;
            gap: 30px;
            padding: 30px 0;
        }
        .nutrition-labels { position: static; flex-direction: row; flex-wrap: wrap; padding-top: 16px; }
        .nutrition-item .line { width: 30px; }
    }
</style>
@endsection

@section('content')
<div class="container">

    {{-- Breadcrumb --}}
    <div class="breadcrumb">
        <a href="{{ route('foods.index') }}">Sản phẩm</a>
        <span> / </span>
        <span>{{ $food->name }}</span>
    </div>

    <div class="detail-wrapper">

        {{-- Left: Image + Nutrition --}}
        <div class="detail-image-section">
            <img src="{{ $food->image }}" alt="{{ $food->name }}">
            <div class="nutrition-labels">
                @if($food->sodium)
                <div class="nutrition-item">
                    <span class="line"></span>
                    <span class="label"><strong>{{ $food->sodium }}</strong> Sodium</span>
                </div>
                @endif
                @if($food->fiber)
                <div class="nutrition-item">
                    <span class="line"></span>
                    <span class="label"><strong>{{ $food->fiber }}</strong> Fiber</span>
                </div>
                @endif
                @if($food->vitamin_c)
                <div class="nutrition-item">
                    <span class="line"></span>
                    <span class="label"><strong>{{ $food->vitamin_c }}</strong> Vitamin C</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Right: Info --}}
        <div class="detail-info">
            <h1 class="product-name">{{ $food->name }}</h1>
            <div class="price-row">
                <span class="current-price">{{ number_format($food->price) }}<span class="currency">đ</span></span>
                @if($food->old_price)
                    <span class="old-price">{{ number_format($food->old_price) }}<span class="currency">đ</span></span>
                @endif
            </div>
            <p class="description">{{ $food->description }}</p>
            <a href="{{ route('foods.index') }}" class="btn-detail-page">
                <i class="fa-solid fa-arrow-left"></i> Quay lại
            </a>
            <a href="{{ route('foods.edit', $food->id) }}" class="btn-edit">
                <i class="fa-solid fa-pen-to-square"></i> Sửa
            </a>
        </div>

    </div>
</div>
@endsection
