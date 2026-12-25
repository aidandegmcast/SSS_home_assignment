<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\User;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'car_model_id',
        'year',
        'price',
        'mileage',
        'fuel_type',
        'transmission',
        'description'
    ];

    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function carModel()
    {
        return $this->belongsTo(CarModel::class);
    }

    public function carImages()
    {
        return $this->hasMany(CarImage::class);
    }

    public function getSlug(): string
    {
        return Str::slug($this->carModel->make->name . ' ' . $this->carModel->name . ' ' . $this->year . ' ' . User::find($this->user_id)->name);
    }
}
