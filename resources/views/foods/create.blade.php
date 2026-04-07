@extends('layouts.app')

@section('title', 'Thêm sản phẩm - AT10')

@section('extra-css')
<style>
    /* ===== FORM PAGE ===== */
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

    /* Form group */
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

    /* Error state */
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

    /* Two-col row */
    .form-row {
        display: flex;
        gap: 20px;
    }
    .form-row .form-group { flex: 1; }

    /* Submit */
    .btn-submit {
        display: inline-block;
        padding: 12px 40px;
        background: linear-gradient(135deg, #6abf4b, #4a9e32);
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
        box-shadow: 0 6px 20px rgba(106,191,75,.4);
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

    /* File input styling */
    .file-input-wrapper {
        position: relative;
    }
    .file-input-wrapper input[type="file"] {
        padding: 8px;
    }

    @media (max-width: 500px) {
        .form-row { flex-direction: column; gap: 0; }
    }
</style>
@endsection

@section('content')
<div class="form-page">

    <h1><i class="fa-solid fa-plus" style="color:#6abf4b;margin-right:8px;"></i>Thêm sản phẩm mới</h1>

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

    <form action="{{ route('foods.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf

        {{-- Tên sản phẩm --}}
        <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }}">
            <label for="name">Tên sản phẩm <span class="required">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Nhập tên sản phẩm...">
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
                    <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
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
                <input type="number" id="price" name="price" value="{{ old('price') }}" placeholder="12000">
                @error('price')
                    <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                @enderror
            </div>
            <div class="form-group {{ $errors->has('old_price') ? 'has-error' : '' }}">
                <label for="old_price">Giá cũ (VNĐ)</label>
                <input type="number" id="old_price" name="old_price" value="{{ old('old_price') }}" placeholder="15000">
                @error('old_price')
                    <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Mô tả --}}
        <div class="form-group {{ $errors->has('description') ? 'has-error' : '' }}">
            <label for="description">Mô tả <span class="required">*</span></label>
            <textarea id="description" name="description" placeholder="Nhập mô tả sản phẩm...">{{ old('description') }}</textarea>
            @error('description')
                <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
            @enderror
        </div>

        {{-- Hình ảnh --}}
        <div class="form-group {{ $errors->has('image') ? 'has-error' : '' }}">
            <label for="image">Hình ảnh <span class="required">*</span></label>
            <div class="file-input-wrapper">
                <input type="file" id="image" name="image" accept="image/*">
            </div>
            @error('image')
                <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
            @enderror
        </div>

        {{-- Dinh dưỡng (optional) --}}
        <div class="form-row">
            <div class="form-group">
                <label for="sodium">Sodium</label>
                <input type="text" id="sodium" name="sodium" value="{{ old('sodium') }}" placeholder="10mg">
            </div>
            <div class="form-group">
                <label for="fiber">Fiber</label>
                <input type="text" id="fiber" name="fiber" value="{{ old('fiber') }}" placeholder="2g">
            </div>
            <div class="form-group">
                <label for="vitamin_c">Vitamin C</label>
                <input type="text" id="vitamin_c" name="vitamin_c" value="{{ old('vitamin_c') }}" placeholder="17mg">
            </div>
        </div>

        {{-- Submit --}}
        <div style="margin-top: 10px;">
            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-floppy-disk"></i> Lưu sản phẩm
            </button>
            <a href="{{ route('foods.index') }}" class="btn-back">Hủy</a>
        </div>

    </form>
</div>
@endsection
