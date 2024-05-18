<?php

namespace App\Http\Controllers\Web\Driver;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Driver\CreateDriverRequest;
use App\Http\Requests\Web\Driver\UpdateDriverRequest;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('drivers.view')) {
            abort(403, 'Unauthorized action.');
        }

        $drivers = Driver::orderBy('created_at', 'DESC')->get();

        return view('drivers.index')->with([
            'drivers' => $drivers
        ]);
    }

    public function create()
    {
        if (!auth()->user()->can('drivers.create')) {
            abort(403, 'Unauthorized action.');
        }

        return view('drivers.create');
    }

    public function store(CreateDriverRequest $request)
    {
        try {
            Driver::create($request->validated());

            return redirect()->route('drivers.index')->with('status', 'Driver created successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show(Driver $driver)
    {
        return view('drivers.show')->with([
            'driver' => $driver
        ]);
    }

    public function edit(Driver $driver)
    {
        if (!auth()->user()->can('drivers.update')) {
            abort(403, 'Unauthorized action.');
        }

        return view('drivers.edit')->with([
            'driver' => $driver
        ]);
    }

    public function update(UpdateDriverRequest $request, Driver $driver)
    {
        try {
            $driver->update($request->validated());

            return redirect()->route('drivers.index')->with('status', 'Driver updated successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
