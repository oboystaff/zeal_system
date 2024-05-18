<?php

namespace App\Http\Controllers\Web\Company;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Http\Requests\Web\Company\CreateCompanyRequest;
use App\Http\Requests\Web\Company\UpdateCompanyRequest;

class CompanyController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('companies.view')) {
            abort(403, 'Unauthorized action.');
        }

        $companies = Company::orderBy('created_at', 'DESC')->get();

        return view('companies.index')->with([
            'companies' => $companies
        ]);
    }

    public function create()
    {
        if (!auth()->user()->can('companies.create')) {
            abort(403, 'Unauthorized action.');
        }

        return view('companies.create');
    }

    public function store(CreateCompanyRequest $request)
    {
        try {
            $data = $request->validated();

            Company::create($data);

            return redirect()->route('companies.index')->with('status', 'Company created successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show(Company $company)
    {
        return view('companies.show')->with([
            'company' => $company
        ]);
    }

    public function edit(Company $company)
    {
        if (!auth()->user()->can('companies.update')) {
            abort(403, 'Unauthorized action.');
        }

        return view('companies.edit')->with([
            'company' => $company
        ]);
    }

    public function update(UpdateCompanyRequest $request, Company $company)
    {
        try {
            $company->update($request->validated());

            return redirect()->route('companies.index')->with('status', 'Company updated successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
