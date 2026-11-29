<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_ar',
        'title_en',
        'file_path',
        'allow_download',
        'is_published',
    ];

    protected $casts = [
        'allow_download' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function roles(): HasMany
    {
        return $this->hasMany(BookRole::class, 'book_id');
    }
}
