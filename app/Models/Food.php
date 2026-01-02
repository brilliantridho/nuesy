<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    protected $table = 'foods';
    
    protected $fillable = [
        'name',
        'description',
        'image_path',
        'category'
    ];

    /**
     * The nutrients that belong to the food.
     */
    public function nutrients()
    {
        return $this->belongsToMany(Nutrient::class)
                    ->withPivot('amount')
                    ->withTimestamps();
    }
}
