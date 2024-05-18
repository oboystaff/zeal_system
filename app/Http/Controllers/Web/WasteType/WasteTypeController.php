<?php

namespace App\Http\Controllers\Web\WasteType;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\WasteType\CreateWasteTypeRequest;
use App\Http\Requests\Web\WasteType\UpdateWasteTypeRequest;
use App\Models\WasteType;
use Illuminate\Http\Request;

class WasteTypeController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('waste-types.view')) {
            abort(403, 'Unauthorized action.');
        }

        $wasteTypes = WasteType::orderBy('created_at', 'DESC')->get();

        return view('waste-types.index')->with([
            'wasteTypes' => $wasteTypes
        ]);
    }

    public function create()
    {
        if (!auth()->user()->can('waste-types.create')) {
            abort(403, 'Unauthorized action.');
        }

        return view('waste-types.create');
    }

    public function store(CreateWasteTypeRequest $request)
    {
        try {
            $data = $request->validated();
            $data['created_by'] = $request->user()->id;

            WasteType::create($data);

            return redirect()->route('waste-types.index')->with('status', 'Waste type created successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show(WasteType $wasteType)
    {
        return view('waste-types.show')->with([
            'wasteType' => $wasteType
        ]);
    }

    public function edit(WasteType $wasteType)
    {
        if (!auth()->user()->can('waste-types.update')) {
            abort(403, 'Unauthorized action.');
        }

        return view('waste-types.edit')->with([
            'wasteType' => $wasteType
        ]);
    }

    public function update(UpdateWasteTypeRequest $request, WasteType $wasteType)
    {
        try {
            $wasteType->update($request->validated());

            return redirect()->route('waste-types.index')->with('status', 'Waste type updated successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
