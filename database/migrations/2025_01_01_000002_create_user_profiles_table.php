<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bảng user_profiles – thông tin cá nhân sinh viên.
 * Tách khỏi users để dễ mở rộng mà không ảnh hưởng xác thực.
 *
 * Quan hệ: users 1──1 user_profiles
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->unique()
                  ->constrained('users')
                  ->onDelete('cascade')
                  ->comment('Liên kết 1-1 với users');

            $table->string('student_id', 20)->nullable()->unique()
                  ->comment('Mã sinh viên, VD: SV001');
            $table->string('phone', 15)->nullable()
                  ->comment('Số điện thoại');
            $table->string('avatar')->nullable()
                  ->comment('Đường dẫn ảnh đại diện');
            $table->date('date_of_birth')->nullable()
                  ->comment('Ngày sinh');
            $table->string('class_name', 50)->nullable()
                  ->comment('Lớp học, VD: CNTT24A');
            $table->string('department', 100)->nullable()
                  ->comment('Khoa/Ngành học');
            $table->text('address')->nullable()
                  ->comment('Địa chỉ thường trú');
            $table->text('bio')->nullable()
                  ->comment('Giới thiệu bản thân');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
