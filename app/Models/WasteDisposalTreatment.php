<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UsesPrimaryUuid;
use Illuminate\Support\Str;

class WasteDisposalTreatment extends Model
{
    use HasFactory, UsesPrimaryUuid;

    protected $guarded = [
        'id',
    ];

    public function pickup()
    {
        return $this->belongsTo(Pickup::class, 'pickup_id', 'pickup_id');
    }

    public function location()
    {
        return $this->belongsTo(LocationType::class, 'location_type_id');
    }

    public function authorizedBy()
    {
        return $this->belongsTo(User::class, 'authorized_by');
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
