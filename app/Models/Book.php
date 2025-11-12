<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Book extends Model
{
    use HasFactory;

    /**
     * فیلدهایی که قابل پر شدن هستند
     */
    protected $fillable = [
        'title',
        'author_id',
        'year',
        'isbn',       // شابک کتاب
        'description' // توضیحات کتاب
    ];

    /**
     * فیلدهایی که به صورت پیش‌فرض مخفی می‌شوند
     */
    protected $hidden = [
        // می‌توانید فیلدهایی که نمی‌خواهید در json نمایش داده شوند را اینجا مشخص کنید
    ];

    /**
     * تبدیل فیلدها به نوع داده مورد نظر
     */
    protected $casts = [
        'year' => 'integer',
        'created_at' => 'datetime',
    ];

    /**
     * رابطه‌ی کتاب با نویسنده‌اش (هر کتاب متعلق به یک نویسنده است)
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    /**
     * اسکوپ برای فیلتر کتاب‌های یک سال خاص
     */
    public function scopePublishedInYear($query, $year)
    {
        return $query->where('year', $year);
    }

    /**
     * متد accessor برای نمایش عنوان کتاب به صورت سرمایه
     */
    public function getTitleAttribute($value)
    {
        return ucwords($value);
    }

    /**
     * متد مچ کردن کتاب با شابک
     */
    public static function findByIsbn($isbn)
    {
        return static::where('isbn', $isbn)->first();
    }
}