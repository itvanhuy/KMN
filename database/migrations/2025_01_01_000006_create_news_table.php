<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bảng news – tin tức / thông báo của CLB hoặc nhà trường.
 *
 * Quan hệ:
 *   news N──1 clubs (nullable – tin chung không thuộc CLB nào)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->foreignId('club_id')->nullable()
                  ->constrained('clubs')->nullOnDelete()
                  ->comment('CLB đăng tin (null = tin chung của trường)');
            $table->string('title')->comment('Tiêu đề bài viết');
            $table->longText('content')->comment('Nội dung bài viết');
            $table->string('image')->nullable()->comment('Ảnh bìa bài viết');
            $table->boolean('is_published')->default(false)
                  ->comment('Đã xuất bản?');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
