@extends('layouts.admin')

@section('title', 'Sản phẩm | SEASAR Admin')

@section('content')
    <div class="page-heading">
        <div><p class="admin-kicker">CATALOG / PRODUCTS</p><h1>Sản phẩm</h1><p class="page-description">Thêm, sửa và kiểm soát tồn kho sản phẩm.</p></div>
        <a class="primary-button" href="{{ route('admin.products.create') }}">Thêm sản phẩm <span>+</span></a>
    </div>

    <section class="panel">
        <form class="toolbar" method="GET" action="{{ route('admin.products.index') }}">
            <input name="search" value="{{ request('search') }}" placeholder="Tìm theo tên, thương hiệu..." aria-label="Tìm sản phẩm">
            <button class="secondary-button" type="submit">Tìm kiếm</button>
        </form>
        <div class="table-wrap">
            <table class="admin-table">
                <thead><tr><th>Sản phẩm</th><th>Danh mục</th><th>Giá</th><th>Tồn kho</th><th></th></tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td><div class="product-cell"><img src="{{ $product->image_url }}" alt=""><div><strong>{{ $product->product_name }}</strong><small>{{ $product->brand ?: 'Chưa có thương hiệu' }}</small></div></div></td>
                            <td>{{ $product->category ?: '—' }}</td>
                            <td>{{ number_format($product->price, 0, ',', '.') }}đ</td>
                            <td><span class="stock {{ $product->stock <= 5 ? 'stock-low' : '' }}">{{ $product->stock }}</span></td>
                            <td class="actions"><a href="{{ route('admin.products.edit', $product) }}">Sửa</a><form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Xóa sản phẩm này?')">@csrf @method('DELETE')<button type="submit">Xóa</button></form></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-state">Không tìm thấy sản phẩm.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $products->links() }}</div>
    </section>
@endsection