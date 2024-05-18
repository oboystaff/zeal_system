<?php

namespace App\Http\Controllers\Web\Transporter;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Transporter\CreateTransporterRequest;
use App\Http\Requests\Web\Transporter\UpdateTransporterRequest;
use App\Models\Transporter;
use Illuminate\Http\Request;

class TransporterController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('transporters.view')) {
            abort(403, 'Unauthorized action.');
        }

        $transporters = Transporter::orderBy('created_at', 'DESC')->get();

        return view('transporters.index')->with([
            'transporters' => $transporters
        ]);
    }

    public function create()
    {
        if (!auth()->user()->can('transporters.create')) {
            abort(403, 'Unauthorized action.');
        }

        return view('transporters.create');
    }

    public function store(CreateTransporterRequest $request)
    {
        try {
            $data = $request->validated();
            $data['created_by'] = $request->user()->id;

            Transporter::create($data);

            return redirect()->route('transporters.index')->with('status', 'Transporter created successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show(Transporter $transporter)
    {
        return view('transporters.show')->with([
            'transporter' => $transporter
        ]);
    }

    public function edit(Transporter $transporter)
    {
        if (!auth()->user()->can('transporters.update')) {
            abort(403, 'Unauthorized action.');
        }

        return view('transporters.edit')->with([
            'transporter' => $transporter
        ]);
    }

    public function update(UpdateTransporterRequest $request, Transporter $transporter)
    {
        try {
            $transporter->update($request->validated());

            return redirect()->route('transporters.index')->with('status', 'Transporter created successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
