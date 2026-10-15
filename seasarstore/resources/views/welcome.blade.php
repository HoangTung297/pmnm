@extends('layouts.store')

@section('title', 'SEASAR | Basketball Supply')

@section('content')
    <section class="hero shell">
        <div class="hero-copy">
            <p class="eyebrow"><span></span> Bộ sưu tập thu / đông 2026</p>
            <h1>Chơi với<br><em>cảm hứng.</em></h1>
            <p class="hero-description">Thiết bị và trang phục được chọn cho những buổi tập dài, những trận đấu căng và mọi khoảnh khắc ở giữa.</p>
            <a class="button button-light" href="#shop">Khám phá sản phẩm <span>↗</span></a>
        </div>
        <div class="hero-art" aria-label="Cầu thủ bóng rổ đang thi đấu">
            <div class="hero-rings"></div>
            <div class="hero-stats"><strong>24</strong><span>HOURS<br>OF HOOPS</span></div>
            <img src="https://images.unsplash.com/photo-1518407613690-d9fc990e795f?auto=format&fit=crop&w=1100&q=85" alt="Cầu thủ bóng rổ cầm bóng trên sân">
            <span class="hero-label">EST. 2026 / HN - SG</span>
        </div>
    </section>

    <section class="category-strip" id="categories">
        <div class="shell section-heading">
            <div><p class="eyebrow eyebrow-blue"><span></span> Chọn vị trí của bạn</p><h2>Đồ cho mọi <em>nhịp chơi.</em></h2></div>
            <a class="text-link" href="#shop">Xem tất cả <span>↗</span></a>
        </div>
        <div class="shell category-grid">
            <a class="category-card category-dark" href="#shop"><span>01</span><h3>Áo đấu</h3><b>Khám phá <i>↗</i></b></a>
            <a class="category-card category-sand" href="#shop"><span>02</span><h3>Giày bóng rổ</h3><b>Khám phá <i>↗</i></b></a>
            <a class="category-card category-blue" href="#shop"><span>03</span><h3>Phụ kiện</h3><b>Khám phá <i>↗</i></b></a>
        </div>
    </section>

    <section class="products shell" id="shop">
        <div class="section-heading">
            <div><p class="eyebrow eyebrow-blue"><span></span> The starting five</p><h2>Được chọn cho <em>trận tới.</em></h2></div>
            <div class="product-filter"><span>{{ $products->total() }} sản phẩm</span></div>
        </div>
        <nav class="category-list" aria-label="Lọc sản phẩm theo danh mục">
            <a class="{{ $selectedCategory === null ? 'active' : '' }}" href="{{ route('seasarstore') }}#shop">Tất cả</a>
            @foreach ($categories as $category)
                <a class="{{ (string) $selectedCategory === (string) $category->category_id ? 'active' : '' }}" href="{{ route('seasarstore', ['category' => $category->category_id]) }}#shop">{{ $category->category_name }}</a>
            @endforeach
        </nav>
        <div class="product-grid">
            @forelse ($products as $product)
                @php
                    $totalStock = $product->sizeMappings->sum('stock_quantity');
                    $sizes = $product->sizeMappings->pluck('size.size_name')->filter()->unique()->implode(', ');
                @endphp
                <article class="product-card">
                    <a class="product-image" href="#product-{{ $product->product_id }}">
                        <span class="product-tag">{{ $totalStock > 0 ? 'Còn hàng' : 'Hết hàng' }}</span>
                        <button type="button" class="heart-button" aria-label="Thêm {{ $product->product_name }} vào yêu thích">♡</button>
                        <img src="{{ $product->image_url }}" alt="{{ $product->product_name }}">
                    </a>
                    <div class="product-info">
                        <div>
                            <h3>{{ $product->product_name }}</h3>
                            <p>{{ $product->brand?->brand_name ?? 'Thương hiệu' }} · {{ $product->category?->category_name ?? 'Sản phẩm' }}</p>
                            <small>{{ $product->team?->team_name ?? 'Đội bóng' }} · Size {{ $sizes ?: 'Free' }}</small>
                        </div>
                        <strong>{{ number_format((float) $product->selling_price, 0, ',', '.') }}đ</strong>
                    </div>
                </article>
            @empty
                <p class="empty-products">Chưa có sản phẩm nào trong cửa hàng.</p>
            @endforelse
        </div>
        @if ($products->hasPages())
            <nav class="pagination" aria-label="Phân trang sản phẩm">
                @if ($products->onFirstPage()) <span class="disabled">← Trước</span> @else <a href="{{ $products->previousPageUrl() }}">← Trước</a> @endif
                <div class="pagination-pages">
                    @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                        @if ($page === $products->currentPage())
                            <span class="current" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="Đến trang {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                </div>
                @if ($products->hasMorePages()) <a href="{{ $products->nextPageUrl() }}">Sau →</a> @else <span class="disabled">Sau →</span> @endif
            </nav>
        @endif
    </section>

    <section class="story shell" id="story">
        <div class="story-image"><img src="https://images.unsplash.com/photo-1519861531473-9200262188bf?auto=format&fit=crop&w=1200&q=85" alt="Quả bóng rổ trên sân bóng ngoài trời"></div>
        <div class="story-copy"><p class="eyebrow"><span></span> Không chỉ là một môn thể thao</p><h2>Trên sân.<br><em>Trong đời.</em></h2><p>SEASAR sinh ra từ những sân bóng quen thuộc và tinh thần luôn muốn tiến thêm một bước. Chúng tôi chọn những món đồ giúp bạn thoải mái chơi theo cách của mình.</p><a class="button button-dark" href="#about">Câu chuyện SEASAR <span>↗</span></a></div>
    </section>
@endsection
