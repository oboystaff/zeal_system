<?php

namespace App\Http\Controllers\Web\LocationType;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\LocationType\CreateLocationTypeRequest;
use App\Http\Requests\Web\LocationType\UpdateLocationTypeRequest;
use App\Models\LocationType;
use Illuminate\Http\Request;

class LocationTypeController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('location-types.view')) {
            abort(403, 'Unauthorized action.');
        }

        $locationTypes = LocationType::orderBy('created_at', 'DESC')->get();

        return view('location-types.index')->with([
            'locationTypes' => $locationTypes
        ]);
    }

    public function create()
    {
        if (!auth()->user()->can('location-types.create')) {
            abort(403, 'Unauthorized action.');
        }

        return view('location-types.create');
    }

    public function store(CreateLocationTypeRequest $request)
    {
        try {
            $data = $request->validated();
            $data['created_by'] = $request->user()->id;

            LocationType::create($data);

            return redirect()->route('location-types.index')->with('status', 'Location type created successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show(LocationType $locationType)
    {
        return view('location-types.show')->with([
            'locationType' => $locationType
        ]);
    }

    public function edit(LocationType $locationType)
    {
        if (!auth()->user()->can('location-types.update')) {
            abort(403, 'Unauthorized action.');
        }

        return view('location-types.edit')->with([
            'locationType' => $locationType
        ]);
    }

    public function update(UpdateLocationTypeRequest $request, LocationType $locationType)
    {
        try {
            $locationType->update($request->validated());

            return redirect()->route('location-types.index')->with('status', 'Location type updated successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
