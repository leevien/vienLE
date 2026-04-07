<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AT10 - Cửa hàng thực phẩm sạch, hoa quả tươi, thực phẩm hữu cơ">
    <title>@yield('title', 'AT10 - Thực phẩm sạch')</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* ===== RESET & BASE ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Roboto', sans-serif;
            color: #333;
            background: #f8f8f8;
            line-height: 1.6;
        }
        a { text-decoration: none; color: inherit; }
        img { max-width: 100%; height: auto; display: block; }

        /* ===== HEADER / NAV ===== */
        .site-header {
            background: #2d2d2d;
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 60px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #fff;
            font-size: 28px;
            font-weight: 900;
            letter-spacing: 2px;
        }
        .logo i { color: #6abf4b; }
        .main-nav { display: flex; gap: 30px; align-items: center; }
        .main-nav a {
            color: #ccc;
            font-size: 13px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: color .25s;
        }
        .main-nav a:hover, .main-nav a.active { color: #fff; }
        .nav-search { color: #ccc; cursor: pointer; transition: color .25s; }
        .nav-search:hover { color: #fff; }

        /* ===== MAIN CONTAINER ===== */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

        /* ===== FOOTER ===== */
        .site-footer {
            background: #2d2d2d;
            color: #999;
            text-align: center;
            padding: 20px;
            font-size: 13px;
            margin-top: 60px;
        }

        /* ===== SCROLL TOP BTN ===== */
        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #6abf4b;
            color: #fff;
            border: none;
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(106,191,75,.4);
            transition: transform .25s, opacity .25s;
            opacity: .9;
        }
        .scroll-top:hover { transform: translateY(-3px); opacity: 1; }

        /* ===== SUCCESS FLASH ===== */
        .flash-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 12px 20px;
            border-radius: 6px;
            margin: 20px auto;
            max-width: 1200px;
            font-size: 14px;
        }

        @yield('extra-css')
    </style>
</head>
<body>

    <!-- HEADER -->
    <header class="site-header">
        <div class="logo">
            <i class="fa-solid fa-leaf"></i>
            <span>AT10</span>
        </div>
        <nav class="main-nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Trang chủ</a>
            <a href="#">Giới thiệu</a>
            <a href="{{ route('foods.index') }}" class="{{ request()->routeIs('foods.*') ? 'active' : '' }}">Sản phẩm</a>
            <a href="{{ route('foods.create') }}">Thêm SP</a>
            <a href="#">Liên hệ</a>
            <a href="#">Hướng dẫn</a>
            <span class="nav-search"><i class="fa-solid fa-magnifying-glass"></i></span>
        </nav>
    </header>

    <!-- FLASH MESSAGE -->
    @if(session('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif

    <!-- PAGE CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="site-footer">
        &copy; {{ date('Y') }} AT10. All rights reserved.
    </footer>

    <!-- SCROLL TOP -->
    <button class="scroll-top" onclick="window.scrollTo({top:0,behavior:'smooth'})">
        <i class="fa-solid fa-chevron-up"></i>
    </button>

    @yield('scripts')
</body>
</html>
