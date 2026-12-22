<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'category', 'condition_status', 'is_available'];

    protected $casts = ['is_available' => 'boolean'];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}
