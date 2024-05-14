<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UsesPrimaryUuid;

class Schedule extends Model
{
    use HasFactory, UsesPrimaryUuid;

    protected $guarded = [
        'id',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function wasteType()
    {
        return $this->belongsTo(WasteType::class, 'waste_type_id');
    }

    public function pickup()
    {
        return $this->hasOne(Pickup::class, 'schedule_id', 'schedule_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignedVehicle()
    {
        return $this->belongsTo(Vehicle::class, 'assigned_vehicle');
    }

    public function assignedDriver()
    {
        return $this->belongsTo(Driver::class, 'assigned_driver');
    }

    public function assignable()
    {
        return $this->morphTo('assigned_driver');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $routine) {
            $routine->schedule_id =  $routine->generateScheduleId();
        });
    }

    public function generateScheduleId()
    {
        $schedule_id = rand(10000000, 99999999);

        while (self::where('schedule_id', $schedule_id)->exists()) {
            $this->generateScheduleId();
        }

        return $schedule_id;
    }
}
