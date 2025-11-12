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
        Schema::create('authors', function (Blueprint $table) {
            $table->id();                           // شناسه یکتا
            $table->string('name');                 // نام نویسنده
            $table->text('bio')->nullable();        // توضیح کوتاه / بیوگرافی
            $table->timestamps();                   // زمان ایجاد و بروزرسانی
        });
    }

    /**
     * بازگرداندن تغییرات (در صورت rollback)
     */
    public function down(): void
    {
        Schema::dropIfExists('authors');
    }
};
