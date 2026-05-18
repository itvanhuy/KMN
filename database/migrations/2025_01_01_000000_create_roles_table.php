<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bảng roles – danh sách vai trò trong hệ thống.
 * Phải chạy TRƯỚC bảng users (số thứ tự 000000).
 *
 * Quan hệ: roles 1──N users
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique()
                  ->comment('Tên vai trò: student, admin, president, vice_president');
            $table->string('label', 100)
                  ->comment('Nhãn hiển thị: Sinh viên, Quản trị viên, ...');
            $table->text('description')->nullable()
                  ->comment('Mô tả quyền hạn của vai trò');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
