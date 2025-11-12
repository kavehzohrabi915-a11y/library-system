<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * اجرای مایگریشن
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();                                   // شناسه یکتا
            $table->string('title');                        // عنوان کتاب
            $table->foreignId('author_id')                  // کلید خارجی به جدول نویسندگان
                  ->constrained('authors')
                  ->onDelete('cascade');
            $table->integer('year')->nullable();             // سال انتشار (اختیاری)
            $table->timestamps();
        });
    }

    /**
     * بازگرداندن تغییرات
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
