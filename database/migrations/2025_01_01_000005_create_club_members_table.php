<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bảng club_members – danh sách thành viên chính thức của từng CLB.
 * Bản ghi được tạo khi đơn đăng ký được duyệt.
 *
 * Quan hệ:
 *   club_members N──1 users
 *   club_members N──1 clubs
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('club_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained('users')->onDelete('cascade')
                  ->comment('Thành viên');
            $table->foreignId('club_id')
                  ->constrained('clubs')->onDelete('cascade')
                  ->comment('CLB');
            $table->enum('role', ['member', 'vice_president', 'president'])
                  ->default('member')
                  ->comment('Vai trò trong CLB');
            $table->date('joined_at')->nullable()
                  ->comment('Ngày gia nhập CLB');
            $table->timestamps();

            // Mỗi sinh viên chỉ là thành viên 1 lần trong mỗi CLB
            $table->unique(['user_id', 'club_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('club_members');
    }
};
