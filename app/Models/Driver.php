<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UsesPrimaryUuid;

class Driver extends Model
{
    use HasFactory, UsesPrimaryUuid;

    protected $guarded = [
        'id',
    ];

    public function schedule()
    {
        return $this->morphOne(Schedule::class, 'assignable');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $routine) {
            $routine->driver_id =  $routine->generateDriverId();
        });
    }

    public function generateDriverId()
    {
        $driver_id = rand(10000000, 99999999);

        while (self::where('driver_id', $driver_id)->exists()) {
            $this->generateDriverId();
        }

        return $driver_id;
    }
}
