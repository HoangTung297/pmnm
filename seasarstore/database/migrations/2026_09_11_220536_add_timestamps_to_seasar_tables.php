<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Thêm cả 2 cột created_at và updated_at cho các bảng chưa có
        Schema::table('products', function (Blueprint $table) {
            $table->timestamps(); 
        });
        Schema::table('categories', function (Blueprint $table) {
            $table->timestamps();
        });
        Schema::table('order_details', function (Blueprint $table) {
            $table->timestamps();
        });

        // Bảng users và orders hồi nãy ở file SQL đã có sẵn cột created_at rồi, 
        // nên ta chỉ cần thêm cột updated_at
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('updated_at')->nullable();
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        // Hàm này dùng để rollback (hoàn tác) nếu bạn lỡ chạy sai
        Schema::table('products', function (Blueprint $table) { $table->dropTimestamps(); });
        Schema::table('categories', function (Blueprint $table) { $table->dropTimestamps(); });
        Schema::table('order_details', function (Blueprint $table) { $table->dropTimestamps(); });
        
        Schema::table('users', function (Blueprint $table) { $table->dropColumn('updated_at'); });
        Schema::table('orders', function (Blueprint $table) { $table->dropColumn('updated_at'); });
    }
};