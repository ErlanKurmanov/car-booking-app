<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;
    protected $fillable = ['model', 'license_plate', 'driver_id', 'comfort_category_id'];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function category()
    {
        return $this->belongsTo(ComfortCategory::class, 'comfort_category_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeAvailableBetween(Builder $query, string $start, string $end): Builder
    {
        return $query->whereDoesntHave('bookings', function ($q) use ($start, $end) {

            $q->where('start_time', '<', $end)
                ->where('end_time', '>', $start);
        });
    }

    public function scopeAllowedForUser(Builder $query, User $user): Builder
    {
        if (!$user->position) {
            return $query->whereNull('id');
        }

        return $query->whereHas('category', function ($q) use ($user) {
            $q->whereIn('id', $user->position->allowedCategories()->select('comfort_categories.id'));
        });
    }
}
