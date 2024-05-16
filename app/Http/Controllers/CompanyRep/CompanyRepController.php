<?php

namespace App\Http\Controllers\CompanyRep;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompanyRep\CreateCompanyRepRequest;
use App\Http\Requests\CompanyRep\UpdateCompanyRepRequest;
use App\Models\CompanyRep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File as FileDelete;

class CompanyRepController extends Controller
{
    public function index()
    {
        try {
            $data = CompanyRep::with(['pickup.schedule', 'rep'])->get();

            return response()->json([
                'message' => 'Get all waste company rep confirmations',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreateCompanyRepRequest $request)
    {
        try {
            $pickupExist = CompanyRep::where('pickup_id', $request->pickup_id)->first();

            if (!empty($pickupExist)) {
                return response()->json([
                    'message' => 'Pickup confirmation already exist for this schedule'
                ], 422);
            }

            if ($request->hasFile('signature')) {
                $image = $request->file('signature');
                $image_name = CompanyRep::generateImageFileName();
                $image_name = $image_name . '.' . $image->getClientOriginalExtension();
                $pictureDestinationPath = storage_path('app/public/images/companyRep');
                $image->move($pictureDestinationPath, $image_name);
            }

            $data = $request->validated();
            $data['rep_id'] = $request->user()->id;
            $data['signature'] = $image_name ?? null;

            $companyRep = CompanyRep::create($data);

            return response()->json([
                'message' => 'Company rep confirmation created successfully',
                'data' => $companyRep
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $companyRep = CompanyRep::with(['pickup.schedule', 'rep'])
                ->where('id', $id)
                ->orwhere('pickup_id', $id)
                ->first();

            if (empty($companyRep)) {
                return response()->json([
                    'message' => 'Company rep confirmation not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular company rep confirmation',
                'data' => $companyRep
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdateCompanyRepRequest $request, $id)
    {
        try {
            $companyRep = CompanyRep::with(['pickup.schedule', 'rep'])
                ->where('id', $id)
                ->orwhere('pickup_id', $id)
                ->first();

            if (empty($companyRep)) {
                return response()->json([
                    'message' => 'Company rep confirmation not found'
                ], 422);
            }

            if ($request->hasFile('signature')) {
                $image = $request->file('signature');
                $image_name = CompanyRep::generateImageFileName();
                $image_name = $image_name . '.' . $image->getClientOriginalExtension();
                $pictureDestinationPath = storage_path('app/public/images/companyRep');
                $image->move($pictureDestinationPath, $image_name);
            }

            if ($request->hasFile('signature')) {
                $image_path = storage_path() . '/app/public/images/companyRep/' . $companyRep->signature;
                FileDelete::delete($image_path);
            }

            $data = $request->validated();
            $data['signature'] = $image_name ?? $companyRep->signature;

            $companyRep->update($data);

            return response()->json([
                'message' => 'Company rep confirmation updated successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
