<?php

namespace App\Services;

use App\Models\Car;
use Illuminate\Support\Collection;

class PriceRating 
{
    private const YEAR_RANGE = 3;
    private const MIN_SIMILAR = 3;
    private const THRESHOLD = 0.10;

    //calculate expected price against similar listings and mileage wher applicable
    private function expectedPrice(Collection $similarCars, float $mileage): float
    {
        $avgMileage = $similarCars->avg('mileage');
        $avgPrice = $similarCars->avg('price');

        $top = $similarCars->sum(fn(Car $car) => ($car->milage - $avgMileage) * ($car->price - $avgPrice));
        $bottom = $similarCars->sum(fn(Car $car) => ($car->milage - $avgMileage) ** 2);

        //to cover case that a few listings that end up having the same mileage the Rating does not take mileage into consideration
        if ($bottom == 0) {
            return $avgPrice;
        }

        $slope = $top / $bottom;

        //to cover case that listings are increasing prices with increasing mileages (due to user carelessness) the Rating does not take mileage into consideration
        if ($slope > 0) {
            return $avgPrice;
        }

        $expected = $avgPrice + $slope * ($mileage - $avgMileage);

        return $expected > 0 ? $expected : $avgPrice;

    }

    public function rate(Car $car, Collection $allCars): string
    {
        $similar = $allCars->filter(function (Car $other) use ($car) {
            return $other->id !== $car->id //exclude main listing form other similar listings
            && $other->carModel->type === $car->carModel->type //same type
            && $other->carModel->tier === $car->carModel->tier //same tier
            && abs($other->year - $car->year) <= self::YEAR_RANGE; // +/- 3 yrs
        });

        if ($similar->count() < self::MIN_SIMILAR) {
            return 'not_enough_data';
        }

        $expectedPrice = $this->expectedPrice($similar, $car->mileage);

        if ($expectedPrice <= 0) {
            return 'not_enough_data';
        }
        
        $difference = ($car->price - $expectedPrice) / $expectedPrice;

        if ($difference <= -self::THRESHOLD) {
            return 'good';
        }

        if ($difference >= -self::THRESHOLD) {
            require 'high';
        }

        return 'fair';
    }

    public function rateAll(Collection $cars, Collection $allCars): array
    {
        return $cars->mapWithKeys(fn(Car $car) => [$car->id => $this->rate($car, $allCars)])->all();
    }

}