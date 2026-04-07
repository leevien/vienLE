@extends('layouts.app')

@section('title', 'AT10 - Sản phẩm')

@section('extra-css')
<style>
    /* ===== CATEGORY TABS ===== */
    .category-tabs {
        display: flex;
        justify-content: center;
        gap: 40px;
        padding: 30px 0 20px;
        border-bottom: 1px solid #eee;
        margin-bottom: 30px;
    }
    .category-tabs a {
        font-size: 14px;
        font-weight: 500;
        text-transform: uppercase;
        color: #888;
        padding-bottom: 8px;
        border-bottom: 2px solid transparent;
        transition: all .3s;
        letter-spacing: .5px;
        cursor: pointer;
    }
    .category-tabs a:hover,
    .category-tabs a.active {
        color: #333;
        border-bottom-color: #333;
    }

    /* ===== PRODUCT GRID ===== */
    .category-section {
        margin-bottom: 50px;
        display: none;
    }
    .category-section.active {
        display: block;
    }
    .product-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
    }

    /* ===== PRODUCT CARD ===== */
    .product-card {
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,.06);
        transition: transform .3s, box-shadow .3s;
        position: relative;
    }
    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 28px rgba(0,0,0,.12);
    }
    .product-card .card-img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        background: #f5f5f5;
    }
    .product-card .card-body {
        padding: 16px;
    }
    .product-card .card-name {
        font-size: 15px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 8px;
        color: #222;
    }
    .product-card .card-price {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .card-price .current {
        font-size: 16px;
        font-weight: 700;
        color: #d9534f;
    }
    .card-price .old {
        font-size: 13px;
        color: #aaa;
        text-decoration: line-through;
    }
    .card-price .currency {
        font-size: 11px;
        text-decoration: underline;
    }
    .product-card .btn-detail {
        display: inline-block;
        margin-top: 12px;
        padding: 6px 20px;
        border: 2px solid #6abf4b;
        border-radius: 20px;
        color: #6abf4b;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        transition: all .25s;
    }
    .product-card .btn-detail:hover {
        background: #6abf4b;
        color: #fff;
    }

    /* ===== FEATURED (first card bigger) ===== */
    .product-grid .product-card:first-child {
        grid-row: span 1;
    }
    .product-grid .product-card:first-child .card-body {
        background: linear-gradient(135deg, #6abf4b, #4a9e32);
        color: #fff;
    }
    .product-grid .product-card:first-child .card-name { color: #fff; }
    .product-grid .product-card:first-child .current { color: #fff; }
    .product-grid .product-card:first-child .old { color: rgba(255,255,255,.6); }
    .product-grid .product-card:first-child .btn-detail {
        border-color: #fff;
        color: #fff;
    }
    .product-grid .product-card:first-child .btn-detail:hover {
        background: #fff;
        color: #6abf4b;
    }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #aaa;
        font-size: 15px;
    }

    @media (max-width: 900px) {
        .product-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 500px) {
        .product-grid { grid-template-columns: 1fr; }
        .category-tabs { gap: 16px; flex-wrap: wrap; }
    }
</style>
@endsection

@section('content')
<div class="container">

    {{-- Category Tabs --}}
    <div class="category-tabs" id="categoryTabs">
        @php
            $categories = ['Hoa quả', 'Thực phẩm khô', 'Rau hữu cơ', 'Sản phẩm nổi bật'];
        @endphp
        @foreach($categories as $i => $cat)
            <a href="#" data-category="{{ $cat }}" class="{{ $i === 0 ? 'active' : '' }}">{{ $cat }}</a>
        @endforeach
    </div>

    {{-- Category Sections --}}
    @foreach($categories as $i => $cat)
        <section class="category-section {{ $i === 0 ? 'active' : '' }}" data-category="{{ $cat }}">
            @if(isset($foodsByCategory[$cat]) && $foodsByCategory[$cat]->count())
                <div class="product-grid">
                    @foreach($foodsByCategory[$cat] as $food)
                        <div class="product-card">
                            <img src="{{ $food->image }}" alt="{{ $food->name }}" class="card-img">
                            <div class="card-body">
                                <div class="card-name">{{ $food->name }}</div>
                                <div class="card-price">
                                    <span class="current">{{ number_format($food->price) }}<span class="currency">đ</span></span>
                                    @if($food->old_price)
                                        <span class="old">{{ number_format($food->old_price) }}<span class="currency">đ</span></span>
                                    @endif
                                </div>
                                <a href="{{ route('foods.show', $food->id) }}" class="btn-detail">Chi tiết</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fa-solid fa-box-open" style="font-size:40px;margin-bottom:12px;display:block;"></i>
                    Chưa có sản phẩm nào trong danh mục này.
                </div>
            @endif
        </section>
    @endforeach

</div>
@endsection

@section('scripts')
<script>
    // Category tab switching
    document.querySelectorAll('#categoryTabs a').forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            const cat = this.dataset.category;

            // Active tab
            document.querySelectorAll('#categoryTabs a').forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            // Show corresponding section
            document.querySelectorAll('.category-section').forEach(s => s.classList.remove('active'));
            document.querySelector('.category-section[data-category="' + cat + '"]').classList.add('active');
        });
    });
</script>
@endsection
