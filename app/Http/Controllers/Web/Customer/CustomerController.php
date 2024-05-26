<?php

namespace App\Http\Controllers\Web\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Customer\CreateCustomerRequest;
use App\Http\Requests\Web\Customer\UpdateCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Jobs\Customer\SendCustomerSMS;


class CustomerController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('customers.view')) {
            abort(403, 'Unauthorized action.');
        }

        $customers = Customer::orderBy('created_at', 'DESC')
            ->when($request->display == "active", function ($query) {
                $query->where('status', 'Active');
            })
            ->when($request->display == "inactive", function ($query) {
                $query->where('status', 'InActive');
            })
            ->get();

        return view('customers.index')->with([
            'customers' => $customers
        ]);
    }

    public function create()
    {
        if (!auth()->user()->can('customers.create')) {
            abort(403, 'Unauthorized action.');
        }

        return view('customers.create');
    }

    public function store(CreateCustomerRequest $request)
    {
        try {
            $data = $request->validated();
            $data['created_by'] = $request->user()->id;

            $customer = Customer::create($data);
            dispatch(new SendCustomerSMS($customer));

            return redirect()->route('customers.index')->with('status', 'Customer created successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show(Customer $customer)
    {
        return view('customers.show')->with([
            'customer' => $customer
        ]);
    }

    public function edit(Customer $customer)
    {
        if (!auth()->user()->can('customers.update')) {
            abort(403, 'Unauthorized action.');
        }

        return view('customers.edit')->with([
            'customer' => $customer
        ]);
    }

    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        try {
            $customer->update($request->validated());

            return redirect()->route('customers.index')->with('status', 'Customer updated successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
