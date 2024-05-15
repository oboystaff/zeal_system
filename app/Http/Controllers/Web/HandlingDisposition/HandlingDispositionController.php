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
        $handlingDispositions = HandlingDisposition::orderBy('created_at', 'DESC')->get();

        return view('handling-dispositions.index')->with([
            'handlingDispositions' => $handlingDispositions
        ]);
    }

    public function create()
    {
        return view('handling-dispositions.create');
    }

    public function store(CreateHandlingDispositionRequest $request)
    {
        try {
            HandlingDisposition::create($request->validated());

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
