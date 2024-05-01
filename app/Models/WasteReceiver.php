<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UsesPrimaryUuid;

class WasteReceiver extends Model
{
    use HasFactory, UsesPrimaryUuid;

    protected $guarded = [
        'id',
    ];

    public function pickup()
    {
        return $this->belongsTo(Pickup::class, 'pickup_id', 'pickup_id');
    }

    public function receivedBy()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function locationType()
    {
        return $this->belongsTo(LocationType::class, 'location_type_id');
    }
}
