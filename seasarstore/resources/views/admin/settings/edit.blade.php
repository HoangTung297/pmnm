@extends('layouts.admin')

@section('title', 'Cài đặt cửa hàng | SEASAR Admin')

@section('content')
    <div class="page-heading">
        <div>
            <p class="admin-kicker">STORE / SETTINGS</p>
            <h1>Cài đặt cửa hàng</h1>
            <p class="page-description">Thông tin liên hệ và phí vận chuyển áp dụng cho đơn hàng mới.</p>
        </div>
    </div>

    <section class="panel form-panel">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-field form-field-wide">
                    <label for="store_name">Tên cửa hàng</label>
                    <input id="store_name" name="store_name" value="{{ old('store_name', $settings->store_name) }}" maxlength="255" required>
                    @error('store_name')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="form-field">
                    <label for="store_email">Email cửa hàng</label>
                    <input id="store_email" name="store_email" type="email" value="{{ old('store_email', $settings->store_email) }}" maxlength="255">
                    @error('store_email')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="form-field">
                    <label for="currency">Mã tiền tệ</label>
                    <input id="currency" name="currency" value="{{ old('currency', $settings->currency ?: 'VND') }}" maxlength="3" pattern="[A-Z]{3}" required>
                    @error('currency')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="form-field">
                    <label for="shipping_fee">Phí vận chuyển (VNĐ)</label>
                    <input id="shipping_fee" name="shipping_fee" type="number" min="0" step="1000" value="{{ old('shipping_fee', $settings->shipping_fee) }}" required>
                    @error('shipping_fee')<small class="field-error">{{ $message }}</small>@enderror
                </div>
            </div>
            <div class="form-actions"><button class="primary-button" type="submit">Lưu cài đặt</button></div>
        </form>
    </section>
@endsection
