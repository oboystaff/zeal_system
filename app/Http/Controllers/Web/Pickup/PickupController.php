<?php

namespace App\Http\Controllers\Web\Pickup;

use App\Http\Controllers\Controller;
use App\Models\Pickup;
use Illuminate\Http\Request;

class PickupController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('pickups.view')) {
            abort(403, 'Unauthorized action.');
        }

        $pickups = Pickup::orderBy('created_at', 'DESC')->get();

        return $pickups->customWasteGenerator();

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
