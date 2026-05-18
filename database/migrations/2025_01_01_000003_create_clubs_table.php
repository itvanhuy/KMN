<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bảng clubs – thông tin các câu lạc bộ.
 *
 * Quan hệ:
 *   clubs 1──N registrations
 *   clubs 1──N club_members
 *   clubs 1──N news
 *   clubs N──1 users (president_user_id, vice_president_user_id)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clubs', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Tên câu lạc bộ');
            $table->string('slug')->unique()->comment('Slug URL thân thiện');
            $table->enum('category', ['the_thao', 'hoc_thuat', 'nghe_thuat', 'khac'])
                  ->default('khac')
                  ->comment('Thể thao | Học thuật | Nghệ thuật | Khác');
            $table->text('description')->nullable()->comment('Mô tả CLB');
            $table->string('image')->nullable()->comment('Ảnh đại diện CLB');

            // Thông tin liên hệ & quản lý (dạng text – không bắt buộc liên kết user)
            $table->string('president')->nullable()->comment('Tên chủ nhiệm (hiển thị)');
            $table->string('advisor')->nullable()->comment('Giáo viên cố vấn');
            $table->string('email', 100)->nullable()->comment('Email liên hệ CLB');
            $table->string('phone', 20)->nullable()->comment('Số điện thoại CLB');

            // Tài khoản hệ thống được cấp cho CLB
            $table->foreignId('president_user_id')->nullable()
                  ->constrained('users')->nullOnDelete()
                  ->comment('Tài khoản chủ nhiệm');
            $table->foreignId('vice_president_user_id')->nullable()
                  ->constrained('users')->nullOnDelete()
                  ->comment('Tài khoản phó chủ nhiệm');

            $table->boolean('is_active')->default(true)->comment('CLB đang hoạt động?');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clubs');
    }
};
