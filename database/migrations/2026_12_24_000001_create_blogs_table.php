<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Database đang chạy đã có sẵn bảng này (tạo tay trước đây)
        if (Schema::hasTable('blogs')) {
            return;
        }

        Schema::create('blogs', function (Blueprint $table) {
            $table->increments('id');
            $table->string('blog_title');
            $table->string('blog_slug');
            $table->longText('blog_content')->nullable();
            $table->string('blog_image')->nullable();
            $table->timestamps();
        });
    }

    // Không xóa bảng khi rollback vì bảng có thể đã tồn tại từ trước migration này
    public function down(): void
    {
    }
};
