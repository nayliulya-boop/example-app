<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    public const CATEGORIES = ['Kerja', 'Peribadi', 'Belajar'];

    protected $fillable = ['title', 'category', 'due_date', 'is_done'];

    protected function casts(): array
    {
        return [
            'is_done' => 'boolean',
            'due_date' => 'date',
        ];
    }
}