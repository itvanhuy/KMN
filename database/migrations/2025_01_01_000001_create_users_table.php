<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bảng users – thông tin xác thực & phân quyền.
 * Thông tin cá nhân chi tiết nằm ở bảng user_profiles.
 *
 * Quan hệ: users N──1 roles
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->foreignId('role_id')
                  ->default(1)
                  ->constrained('roles')
                  ->comment('Vai trò của người dùng (FK → roles)');
            $table->unsignedBigInteger('club_id')->nullable()
                  ->comment('CLB mà tài khoản này quản lý (chủ nhiệm/phó chủ nhiệm)');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
