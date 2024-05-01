<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Http\Requests\Company\CreateCompanyRequest;
use App\Http\Requests\Company\UpdateCompanyRequest;
use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        try {
            $data = Company::query()->get();

            return response()->json([
                'message' => 'Get all companies',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreateCompanyRequest $request)
    {
        try {
            $data = $request->validated();

            $company = Company::create($data);

            return response()->json([
                'message' => 'Company created successfully',
                'data' => $company
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $company = Company::where('id', $id)
                ->first();

            if (empty($company)) {
                return response()->json([
                    'message' => 'Company not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular company',
                'data' => $company
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdateCompanyRequest $request, $id)
    {
        try {
            $company = Company::where('id', $id)
                ->first();

            if (empty($company)) {
                return response()->json([
                    'message' => 'Company not found'
                ], 422);
            }

            $company->update($request->validated());

            return response()->json([
                'message' => 'Company updated successfully',
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
