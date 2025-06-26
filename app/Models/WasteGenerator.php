<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UsesPrimaryUuid;
use Illuminate\Support\Str;

class WasteGenerator extends Model
{
    use HasFactory, UsesPrimaryUuid;

    protected $guarded = [
        'id',
    ];

    public function pickup()
    {
        return $this->belongsTo(Pickup::class, 'pickup_id', 'pickup_id');
    }

    public function wasteType()
    {
        return $this->belongsTo(WasteType::class, 'waste_type_id');
    }

    public function wasteTransporter()
    {
        return $this->belongsTo(WasteTransporter::class, 'pickup_id', 'pickup_id');
    }

    public function wasteReceivers()
    {
        return $this->hasMany(WasteReceiver::class, 'pickup_id', 'pickup_id');
    }

    public function hazardClass()
    {
        return $this->belongsTo(HazardClass::class, 'hazard_class_id');
    }

    public function handlingDisposition()
    {
        return $this->belongsTo(HandlingDisposition::class, 'handling_disposition_id');
    }

    public function location()
    {
        return $this->belongsTo(LocationType::class, 'disposition_location_id');
    }

    public static function generateImageFileName()
    {
        $fileName = Str::random();
        while (self::where('signature', $fileName)->first()) {
            self::generateImageFileName();
        }

        return $fileName;
    }
}
