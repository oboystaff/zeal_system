<?php

namespace App\Http\Controllers\Web\Pickup;

use App\Http\Controllers\Controller;
use App\Models\Pickup;
use Illuminate\Http\Request;

class PickupController extends Controller
{
    public function index()
    {
        $pickups = Pickup::orderBy('created_at', 'DESC')->get();

        return view('pickups.index')->with([
            'pickups' => $pickups
        ]);
    }

    public function create()
    {
    }

    public function store()
    {
    }

    public function show(Pickup $pickup)
    {
        return view('pickups.show')->with([
            'pickup' => $pickup
        ]);
    }

    public function edit()
    {
    }

    public function update()
    {
    }
}
