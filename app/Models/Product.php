<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'hatch_date',
        'stock',
        'price',
        'description',
        'image',
    ];

    // Calculate age in weeks (for chicks)
    public function getAgeInWeeksAttribute()
    {
        if($this->hatch_date && $this->type === 'chick') {
            return Carbon::parse($this->hatch_date)->diffInWeeks(now());
        }
        return null;
    }

    // Calculate age in months (for big chicken)
    public function getAgeInMonthsAttribute()
    {
        if($this->hatch_date && $this->type === 'big_chicken') {
            return Carbon::parse($this->hatch_date)->diffInMonths(now());
        }
        return null;
    }

    public function getAgeAttribute()
{
    if (!$this->hatch_date) {
        return null;
    }

    if ($this->type === 'chick') {
        return $this->age_in_weeks . ' weeks';
    }

    if ($this->type === 'big_chicken') {
        return $this->age_in_months . ' months';
    }

    return null;
}
}