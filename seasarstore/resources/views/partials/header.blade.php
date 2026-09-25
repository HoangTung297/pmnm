<div class="topbar">
    <div class="shell topbar-inner">
        <span>Miễn phí vận chuyển cho đơn từ 799.000đ</span>
        <a href="#newsletter">Đăng ký nhận ưu đãi <span aria-hidden="true">↗</span></a>
    </div>
</div>

<header class="site-header">
    <div class="shell nav-wrap">
        <button class="menu-toggle" type="button" aria-label="Mở menu" aria-expanded="false" data-menu-toggle>
            <span></span><span></span><span></span>
        </button>
        <a class="brand" href="{{ url('/') }}" aria-label="SEASAR trang chủ">
            <span class="brand-mark">S</span>
            <span>SEASAR<span class="brand-dot">.</span></span>
        </a>
        <nav class="main-nav" data-mobile-menu>
            <a class="active" href="{{ url('/') }}">Trang chủ</a>
            <a href="#shop">Sản phẩm</a>
            <a href="#categories">Danh mục</a>
            <a href="#story">Về SEASAR</a>
        </nav>
        <div class="nav-actions">
            @auth
                @if (auth()->user()->isAdmin())
                    <a class="login-link" href="{{ route('admin.dashboard') }}">Quay lại Admin</a>
                @endif
            @endauth

            @guest
                <a class="login-link" href="{{ route('login') }}">Đăng nhập</a>
            @else
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="login-link" type="submit">Đăng xuất</button>
                </form>
            @endguest
            <button class="icon-button" type="button" aria-label="Tìm kiếm" title="Tìm kiếm">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"></circle><path d="m16 16 5 5"></path></svg>
            </button>
            <button class="icon-button cart-button" type="button" aria-label="Giỏ hàng" title="Giỏ hàng">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h2l1.6 10.2a2 2 0 0 0 2 1.8h7.8a2 2 0 0 0 1.9-1.4L21 9H7"></path><circle cx="10" cy="20" r="1"></circle><circle cx="18" cy="20" r="1"></circle></svg>
                <span class="cart-count">0</span>
            </button>
        </div>
    </div>
</header>
