<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nutrient extends Model
{
    protected $fillable = [
        'name',
        'description',
        'unit',
        'category'
    ];

    /**
     * The foods that belong to the nutrient.
     */
    public function foods()
    {
        return $this->belongsToMany(Food::class)
                    ->withPivot('amount')
                    ->withTimestamps();
    }
}
