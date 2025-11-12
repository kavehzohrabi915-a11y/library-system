<?php
// app/Models/Author.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model 
{
    protected $fillable = ['name', 'bio'];

    // رابطه یک به چند با کتاب‌ها
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}

// app/Models/Book.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model 
{
    protected $fillable = [
        'title', 
        'author_id', 
        'publication_date', 
        'isbn'
    ];

    // رابطه معکوس با نویسنده
    public function author()
    {
        return $this->belongsTo(Author::class);
    }
}