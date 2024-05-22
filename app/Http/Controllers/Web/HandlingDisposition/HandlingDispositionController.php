<?php

namespace App\Http\Controllers\Web\HandlingDisposition;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\HandlingDisposition\CreateHandlingDispositionRequest;
use App\Http\Requests\Web\HandlingDisposition\UpdateHandlingDispositionRequest;
use Illuminate\Http\Request;
use App\Models\HandlingDisposition;


class HandlingDispositionController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('handling-dispositions.view')) {
            abort(403, 'Unauthorized action.');
        }

        $handlingDispositions = HandlingDisposition::orderBy('created_at', 'DESC')->get();

        return view('handling-dispositions.index')->with([
            'handlingDispositions' => $handlingDispositions
        ]);
    }

    public function create()
    {
        if (!auth()->user()->can('handling-dispositions.create')) {
            abort(403, 'Unauthorized action.');
        }

        return view('handling-dispositions.create');
    }

    public function store(CreateHandlingDispositionRequest $request)
    {
        try {
            $data = $request->validated();
            $data['created_by'] = $request->user()->id;

            HandlingDisposition::create($data);

            return redirect()->route('handling-dispositions.index')->with('status', 'Handling disposition created successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show(HandlingDisposition $handlingDisposition)
    {
        return view('handling-dispositions.show')->with([
            'handlingDisposition' => $handlingDisposition
        ]);
    }

    public function edit(HandlingDisposition $handlingDisposition)
    {
        if (!auth()->user()->can('handling-dispositions.update')) {
            abort(403, 'Unauthorized action.');
        }

        return view('handling-dispositions.edit')->with([
            'handlingDisposition' => $handlingDisposition
        ]);
    }

    public function update(UpdateHandlingDispositionRequest $request, HandlingDisposition $handlingDisposition)
    {
        try {
            $handlingDisposition->update($request->validated());

            return redirect()->route('handling-dispositions.index')->with('status', 'Handling disposition updated successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
