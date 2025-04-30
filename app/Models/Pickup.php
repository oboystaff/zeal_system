<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UsesPrimaryUuid;
use Illuminate\Support\Facades\DB;

class Pickup extends Model
{
    use HasFactory, UsesPrimaryUuid;

    protected $guarded = [
        'id',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class, 'schedule_id', 'schedule_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function wasteGenerator()
    {
        return $this->hasMany(WasteGenerator::class, 'pickup_id', 'pickup_id');
    }

    public function customWasteGenerator()
    {
        return $this->wasteGenerator()
            ->select(
                'pickup_id',
                'waste_received_unit',
                'handling_dispositions.name as disposition',
                \DB::raw('SUM(waste_received) as total_waste')
            )
            ->leftJoin('handling_dispositions', 'waste_generators.handling_disposition_id', 'handling_dispositions.id')
            ->groupBy('pickup_id', 'waste_received_unit')
            ->get();
    }

    public function customWasteGenerator2()
    {
        return $this->wasteGenerator()
            ->select('pickup_id', \DB::raw('SUM(waste_received_pcs) as total_waste_pcs'))
            ->groupBy('pickup_id')
            ->get();
    }

    public function wasteTransporter()
    {
        return $this->hasOne(WasteTransporter::class, 'pickup_id', 'pickup_id');
    }

    public function wasteReceiver()
    {
        return $this->hasMany(WasteReceiver::class, 'pickup_id', 'pickup_id');
    }

    public function wasteDisposalTreatment()
    {
        return $this->hasOne(WasteDisposalTreatment::class, 'pickup_id', 'pickup_id');
    }

    public function companyRep()
    {
        return $this->hasOne(CompanyRep::class, 'pickup_id', 'pickup_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $routine) {
            $routine->pickup_id =  $routine->generatePickupId();
        });
    }

    public function generatePickupId()
    {
        $pickup_id = rand(10000000, 99999999);

        while (self::where('pickup_id', $pickup_id)->exists()) {
            $this->generatePickupId();
        }

        return $pickup_id;
    }
}
