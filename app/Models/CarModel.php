<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarModel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'make_id'
    ];

    public $timestamps = false;

    public const TYPES = [
        'city_car' => 'City car',
        'hatchback' => 'Hatchback',
        'saloon' => 'Saloon',
        'suv' => 'SUV',
        'sports' => 'Sports',
        'pickup' => 'Pickup',
        'van' => 'Van',
    ];

    public function make()
    {
        return $this->belongsTo(Make::class, 'make_id');
    }

    public function cars()
    {
        return $this->hasMany(Car::class);
    }
}
