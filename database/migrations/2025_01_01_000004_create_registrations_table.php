<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bảng registrations – đơn đăng ký tham gia CLB của sinh viên.
 *
 * Quan hệ:
 *   registrations N──1 users
 *   registrations N──1 clubs
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained('users')->onDelete('cascade')
                  ->comment('Sinh viên gửi đơn');
            $table->foreignId('club_id')
                  ->constrained('clubs')->onDelete('cascade')
                  ->comment('CLB đăng ký');
            $table->text('motivation')->nullable()
                  ->comment('Lý do muốn tham gia');
            $table->enum('status', ['pending', 'approved', 'rejected'])
                  ->default('pending')
                  ->comment('Trạng thái: pending=chờ, approved=duyệt, rejected=từ chối');
            $table->text('admin_note')->nullable()
                  ->comment('Ghi chú của người duyệt');
            $table->timestamp('reviewed_at')->nullable()
                  ->comment('Thời điểm duyệt/từ chối');
            $table->timestamps();

            // Mỗi sinh viên chỉ gửi 1 đơn cho mỗi CLB
            $table->unique(['user_id', 'club_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
