<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CreateCustomerRequest;
use App\Http\Requests\Customer\UpdateCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        try {
            $data = Customer::with(['createdBy'])->get();

            return response()->json([
                'message' => 'Get all customers',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreateCustomerRequest $request)
    {
        try {
            $data = $request->validated();
            $data['created_by'] = $request->user()->id;

            $customer = Customer::create($data);

            return response()->json([
                'message' => 'Customer created successfully',
                'data' => $customer
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $customer = Customer::with(['createdBy'])->where('id', $id)
                ->orwhere('customer_id', $id)
                ->first();

            if (empty($customer)) {
                return response()->json([
                    'message' => 'Customer not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular customer',
                'data' => $customer
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdateCustomerRequest $request, $id)
    {
        try {
            $customer = Customer::with(['createdBy'])->where('id', $id)
                ->orwhere('customer_id', $id)
                ->first();

            if (empty($customer)) {
                return response()->json([
                    'message' => 'Customer not found'
                ], 422);
            }

            $customer->update($request->validated());

            return response()->json([
                'message' => 'Customer updated successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
