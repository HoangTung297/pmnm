@extends('layouts.admin')

@section('title', 'Khách hàng | SEASAR Admin')

@section('content')
    <div class="page-heading"><div><p class="admin-kicker">PEOPLE / CUSTOMERS</p><h1>Khách hàng</h1><p class="page-description">Danh sách tài khoản khách hàng trên hệ thống.</p></div></div>
    <section class="panel">
        <form class="toolbar" method="GET" action="{{ route('admin.customers.index') }}"><input name="search" value="{{ request('search') }}" placeholder="Tìm theo tên hoặc email..." aria-label="Tìm khách hàng"><button class="secondary-button" type="submit">Tìm kiếm</button></form>
        <div class="table-wrap"><table class="admin-table"><thead><tr><th>Khách hàng</th><th>Email</th><th>Ngày tham gia</th><th>Loại tài khoản</th></tr></thead><tbody>
            @forelse ($customers as $customer)<tr><td><strong>{{ $customer->full_name }}</strong></td><td>{{ $customer->email }}</td><td>{{ optional($customer->register_date)->format('d/m/Y') ?: '—' }}</td><td><span class="role-badge">{{ $customer->status ? 'Đang hoạt động' : 'Đã khóa' }}</span></td></tr>@empty<tr><td colspan="4" class="empty-state">Chưa có khách hàng.</td></tr>@endforelse
        </tbody></table></div><div class="pagination-wrap">{{ $customers->links() }}</div>
    </section>
@endsection