<?php

namespace App\Http\Controllers\Web\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Site;
use App\Models\Company;
use App\Http\Requests\Web\Site\CreateSiteRequest;
use App\Http\Requests\Web\Site\UpdateSiteRequest;
use App\Models\Customer;

class SiteController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('sites.view')) {
            abort(403, 'Unauthorized action.');
        }

        $sites = Site::orderBy('created_at', 'DESC')->get();

        return view('sites.index')->with([
            'sites' => $sites
        ]);
    }

    public function create()
    {
        if (!auth()->user()->can('sites.create')) {
            abort(403, 'Unauthorized action.');
        }

        $companies = Customer::get();

        return view('sites.create')->with([
            'companies' => $companies
        ]);
    }

    public function store(CreateSiteRequest $request)
    {
        try {
            $data = $request->validated();
            $data['created_by'] = $request->user()->id;

            Site::create($data);

            return redirect()->route('sites.index')->with('status', 'Site created successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show(Site $site)
    {
        return view('sites.show')->with([
            'site' => $site
        ]);
    }

    public function edit(Site $site)
    {
        if (!auth()->user()->can('sites.update')) {
            abort(403, 'Unauthorized action.');
        }

        $companies = Customer::get();

        return view('sites.edit')->with([
            'site' => $site,
            'companies' => $companies
        ]);
    }

    public function update(UpdateSiteRequest $request, Site $site)
    {
        try {
            $site->update($request->validated());

            return redirect()->route('sites.index')->with('status', 'Site updated successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
