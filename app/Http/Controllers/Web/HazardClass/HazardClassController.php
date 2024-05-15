<?php

namespace App\Http\Controllers\Web\HazardClass;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\HazardClass\CreateHazardClassRequest;
use App\Http\Requests\Web\HazardClass\UpdateHazardClassRequest;
use App\Models\HazardClass;
use Illuminate\Http\Request;

class HazardClassController extends Controller
{
    public function index()
    {
        $hazardClasses = HazardClass::orderBy('created_at', 'DESC')->get();

        return view('hazard-classes.index')->with([
            'hazardClasses' => $hazardClasses
        ]);
    }

    public function create()
    {
        return view('hazard-classes.create');
    }

    public function store(CreateHazardClassRequest $request)
    {
        try {
            $data = $request->validated();
            $data['created_by'] = $request->user()->id;

            HazardClass::create($data);

            return redirect()->route('hazard-classes.index')->with('status', 'Hazard class created successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show(HazardClass $hazardClass)
    {
        return view('hazard-classes.show')->with([
            'hazardClass' => $hazardClass
        ]);
    }

    public function edit(HazardClass $hazardClass)
    {
        return view('hazard-classes.edit')->with([
            'hazardClass' => $hazardClass
        ]);
    }

    public function update(UpdateHazardClassRequest $request, HazardClass $hazardClass)
    {
        try {
            $hazardClass->update($request->validated());

            return redirect()->route('hazard-classes.index')->with('status', 'Hazard class updated successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
