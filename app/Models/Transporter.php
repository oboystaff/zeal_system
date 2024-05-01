<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UsesPrimaryUuid;

class Transporter extends Model
{
    use HasFactory, UsesPrimaryUuid;

    protected $guarded = [
        'id',
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function schedule()
    {
        return $this->morphOne(Schedule::class, 'assignable');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $routine) {
            $routine->transporter_id =  $routine->generateTransporterId();
        });
    }

    public function generateTransporterId()
    {
        $transporter_id = rand(10000000, 99999999);

        while (self::where('transporter_id', $transporter_id)->exists()) {
            $this->generateTransporterId();
        }

        return $transporter_id;
    }
}
