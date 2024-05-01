<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\CreateSiteRequest;
use App\Http\Requests\Site\UpdateSiteRequest;
use App\Models\Site;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index()
    {
        try {
            $data = Site::with(['company', 'createdBy'])
                ->get();

            return response()->json([
                'message' => 'Get all sites',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreateSiteRequest $request)
    {
        try {
            $data = $request->validated();
            $data['created_by'] = $request->user()->id;

            $site = Site::create($data);

            return response()->json([
                'message' => 'Site created successfully',
                'data' => $site
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $site = Site::with(['company', 'createdBy'])
                ->where('id', $id)
                ->first();

            if (empty($site)) {
                return response()->json([
                    'message' => 'Site not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular site',
                'data' => $site
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function showByCompany($id)
    {
        try {
            $site = Site::with(['company', 'createdBy'])
                ->where('company_id', $id)
                ->get();

            if (count($site) == 0) {
                return response()->json([
                    'message' => 'Company not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular sites based on company',
                'data' => $site
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdateSiteRequest $request, $id)
    {
        try {
            $site = Site::with(['company', 'createdBy'])
                ->where('id', $id)
                ->first();

            if (empty($site)) {
                return response()->json([
                    'message' => 'Site not found'
                ], 422);
            }

            $site->update($request->validated());

            return response()->json([
                'message' => 'Site updated successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
