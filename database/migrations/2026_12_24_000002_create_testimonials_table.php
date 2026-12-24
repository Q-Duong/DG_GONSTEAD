<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Database đang chạy đã có sẵn bảng này (tạo tay trước đây)
        if (Schema::hasTable('testimonials')) {
            return;
        }

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            $table->enum('image_type', ['photo', 'screenshot'])->default('photo');
            $table->string('name_vi')->nullable();
            $table->string('condition_vi')->nullable();
            $table->text('content_vi')->nullable();
            $table->string('name_en')->nullable();
            $table->string('condition_en')->nullable();
            $table->text('content_en')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    // Không xóa bảng khi rollback vì bảng có thể đã tồn tại từ trước migration này
    public function down(): void
    {
    }
};
