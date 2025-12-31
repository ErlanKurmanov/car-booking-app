<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function allowedCategories()
    {
        return $this->belongsToMany(ComfortCategory::class, 'comfort_category_position');
    }
}
