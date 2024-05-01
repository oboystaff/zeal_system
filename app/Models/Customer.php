<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UsesPrimaryUuid;

class Customer extends Model
{
    use HasFactory, UsesPrimaryUuid;

    protected $guarded = [
        'id',
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $routine) {
            $routine->customer_id =  $routine->generateCustomerId();
        });
    }

    public function generateCustomerId()
    {
        $customer_id = rand(10000000, 99999999);

        while (self::where('customer_id', $customer_id)->exists()) {
            $this->generateCustomerId();
        }

        return $customer_id;
    }
}
