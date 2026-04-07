@extends('layouts.app')

@section('title', 'Sửa sản phẩm - ' . $food->name)

@section('extra-css')
<style>
    .form-page {
        max-width: 700px;
        margin: 40px auto;
        padding: 0 20px;
    }
    .form-page h1 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 30px;
        color: #333;
    }

    /* Current image preview */
    .current-image {
        margin-bottom: 10px;
    }
    .current-image img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #eee;
    }
    .current-image p {
        font-size: 12px;
        color: #888;
        margin-top: 4px;
    }

    /* Global error summary at top */
    .error-summary {
        background: #fdf0f0;
        border: 1px solid #f5c6cb;
        border-radius: 8px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    .error-summary h3 {
        font-size: 15px;
        font-weight: 700;
        color: #d9534f;
        margin-bottom: 10px;
    }
    .error-summary ul {
        list-style: none;
        padding: 0;
    }
    .error-summary ul li {
        font-size: 13px;
        color: #d9534f;
        padding: 3px 0;
        padding-left: 18px;
        position: relative;
    }
    .error-summary ul li::before {
        content: '✕';
        position: absolute;
        left: 0;
        font-weight: 700;
    }

    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #444;
        margin-bottom: 6px;
    }
    .form-group label .required {
        color: #d9534f;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 10px 14px;
        border: 2px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        font-family: 'Roboto', sans-serif;
        transition: border-color .25s, box-shadow .25s;
        background: #fff;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #6abf4b;
        box-shadow: 0 0 0 3px rgba(106,191,75,.15);
    }
    .form-group textarea { resize: vertical; min-height: 120px; }

    .form-group.has-error input,
    .form-group.has-error select,
    .form-group.has-error textarea {
        border-color: #d9534f;
    }
    .form-group .field-error {
        font-size: 12px;
        color: #d9534f;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .form-row {
        display: flex;
        gap: 20px;
    }
    .form-row .form-group { flex: 1; }

    .btn-submit {
        display: inline-block;
        padding: 12px 40px;
        background: linear-gradient(135deg, #f0ad4e, #ec971f);
        color: #fff;
        border: none;
        border-radius: 30px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: transform .25s, box-shadow .25s;
        letter-spacing: .5px;
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(240,173,78,.4);
    }
    .btn-back {
        display: inline-block;
        margin-left: 14px;
        padding: 12px 30px;
        border: 2px solid #ccc;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 500;
        color: #666;
        transition: all .25s;
    }
    .btn-back:hover {
        border-color: #999;
        color: #333;
    }

    @media (max-width: 500px) {
        .form-row { flex-direction: column; gap: 0; }
    }
</style>
@endsection

@section('content')
<div class="form-page">

    <h1><i class="fa-solid fa-pen-to-square" style="color:#f0ad4e;margin-right:8px;"></i>Sửa sản phẩm: {{ $food->name }}</h1>

    {{-- Error summary at top --}}
    @if($errors->any())
        <div class="error-summary">
            <h3><i class="fa-solid fa-triangle-exclamation"></i> Có lỗi xảy ra, vui lòng kiểm tra lại:</h3>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('foods.update', $food->id) }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')

        {{-- Tên sản phẩm --}}
        <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }}">
            <label for="name">Tên sản phẩm <span class="required">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $food->name) }}">
            @error('name')
                <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
            @enderror
        </div>

        {{-- Danh mục --}}
        <div class="form-group {{ $errors->has('category') ? 'has-error' : '' }}">
            <label for="category">Danh mục <span class="required">*</span></label>
            <select id="category" name="category">
                <option value="">-- Chọn danh mục --</option>
                @foreach(['Hoa quả', 'Thực phẩm khô', 'Rau hữu cơ', 'Sản phẩm nổi bật'] as $cat)
                    <option value="{{ $cat }}" {{ old('category', $food->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            @error('category')
                <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
            @enderror
        </div>

        {{-- Giá --}}
        <div class="form-row">
            <div class="form-group {{ $errors->has('price') ? 'has-error' : '' }}">
                <label for="price">Giá (VNĐ) <span class="required">*</span></label>
                <input type="number" id="price" name="price" value="{{ old('price', $food->price) }}">
                @error('price')
                    <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                @enderror
            </div>
            <div class="form-group {{ $errors->has('old_price') ? 'has-error' : '' }}">
                <label for="old_price">Giá cũ (VNĐ)</label>
                <input type="number" id="old_price" name="old_price" value="{{ old('old_price', $food->old_price) }}">
                @error('old_price')
                    <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Mô tả --}}
        <div class="form-group {{ $errors->has('description') ? 'has-error' : '' }}">
            <label for="description">Mô tả <span class="required">*</span></label>
            <textarea id="description" name="description">{{ old('description', $food->description) }}</textarea>
            @error('description')
                <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
            @enderror
        </div>

        {{-- Hình ảnh --}}
        <div class="form-group {{ $errors->has('image') ? 'has-error' : '' }}">
            <label for="image">Hình ảnh (để trống nếu không thay đổi)</label>
            @if($food->image)
                <div class="current-image">
                    <img src="{{ $food->image }}" alt="{{ $food->name }}">
                    <p>Ảnh hiện tại</p>
                </div>
            @endif
            <input type="file" id="image" name="image" accept="image/*">
            @error('image')
                <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
            @enderror
        </div>

        {{-- Dinh dưỡng --}}
        <div class="form-row">
            <div class="form-group">
                <label for="sodium">Sodium</label>
                <input type="text" id="sodium" name="sodium" value="{{ old('sodium', $food->sodium) }}">
            </div>
            <div class="form-group">
                <label for="fiber">Fiber</label>
                <input type="text" id="fiber" name="fiber" value="{{ old('fiber', $food->fiber) }}">
            </div>
            <div class="form-group">
                <label for="vitamin_c">Vitamin C</label>
                <input type="text" id="vitamin_c" name="vitamin_c" value="{{ old('vitamin_c', $food->vitamin_c) }}">
            </div>
        </div>

        {{-- Submit --}}
        <div style="margin-top: 10px;">
            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-floppy-disk"></i> Cập nhật
            </button>
            <a href="{{ route('foods.show', $food->id) }}" class="btn-back">Hủy</a>
        </div>

    </form>
</div>
@endsection
