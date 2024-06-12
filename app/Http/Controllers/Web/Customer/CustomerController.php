<?php

namespace App\Http\Controllers\Web\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Customer\CreateCustomerRequest;
use App\Http\Requests\Web\Customer\UpdateCustomerRequest;
use App\Models\Customer;
use App\Models\Pickup;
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

    public function statement(Request $request, Customer $customer)
    {
        $endDate = Pickup::query()
            ->selectRaw('DATE(wg.created_at) as pickup_date,wg.pickup_id')
            ->leftJoin('waste_generators as wg', 'pickups.pickup_id', 'wg.pickup_id')
            ->groupBy('pickup_date', 'wg.pickup_id')
            ->havingRaw('pickup_date IS NOT NULL')
            ->where('customer_id', $customer->customer_id)
            ->orderBy('pickup_date', 'desc')
            ->value('pickup_date');

        $statemnts = Pickup::query()
            ->selectRaw(
                'pickups.id as id,
                customer_id,
                DATE(wg.created_at) as pickup_date,
                wg.pickup_id,
                SUM(CASE WHEN wg.waste_received_unit = "kg" THEN wg.waste_received ELSE 0 END) as waste_picked_kg,
                SUM(CASE WHEN wg.waste_received_unit = "m3" THEN wg.waste_received ELSE 0 END) as waste_picked_m3,
                SUM(wg.waste_received_pcs) as waste_picked_pcs,
                lt.name as site,
                tr.name as transporter,
                wt.vehicle_id as vehicle,
                cp.name as company_rep'
            )
            ->leftJoin('waste_generators as wg', 'pickups.pickup_id', 'wg.pickup_id')
            ->leftJoin('waste_disposal_treatments as wdt', 'wg.pickup_id', 'wdt.pickup_id')
            ->leftJoin('location_types as lt', 'wdt.location_type_id', 'lt.id')
            ->leftJoin('waste_transporters as wt', 'wg.pickup_id', 'wt.pickup_id')
            ->leftJoin('transporters as tr', 'wt.transporter_id', 'tr.transporter_id')
            ->leftJoin('company_reps as cp', 'wg.pickup_id', 'cp.pickup_id')
            ->groupBy('pickup_date', 'wg.pickup_id')
            ->havingRaw('pickup_date IS NOT NULL')
            ->where('customer_id', $customer->customer_id)
            ->get();

        $wasteData = Pickup::query()
            ->selectRaw('hd.name as handling_disposition, SUM(CASE WHEN wg.waste_received_unit = "kg" THEN wg.waste_received ELSE 0 END) 
            as waste_picked_kg,SUM(CASE WHEN wg.waste_received_unit = "m3" THEN wg.waste_received ELSE 0 END) as waste_picked_m3,
            SUM(wg.waste_received_pcs) as waste_picked_pcs')
            ->leftJoin('waste_generators as wg', 'pickups.pickup_id', 'wg.pickup_id')
            ->leftJoin('handling_dispositions as hd', 'wg.handling_disposition_id', 'hd.id')
            ->groupBy('wg.handling_disposition_id')
            ->havingRaw('handling_disposition IS NOT NULL')
            ->where('customer_id', $customer->customer_id)
            ->get();

        return view('customers.statement')->with([
            'customer' => $customer,
            'statements' => $statemnts,
            'wasteData' => $wasteData,
            'endDate' => $endDate
        ]);
    }
}
