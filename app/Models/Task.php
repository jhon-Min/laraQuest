<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category',
        'status',
        'attachment_path',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function categoryRecord(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category', 'name');
    }
}
