<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['name' => 'users.view'],
            ['name' => 'users.create'],
            ['name' => 'users.update'],

            ['name' => 'roles.view'],
            ['name' => 'roles.create'],
            ['name' => 'roles.update'],

            ['name' => 'permissions.view'],
            ['name' => 'permissions.create'],
            ['name' => 'permissions.update'],

            ['name' => 'companies.view'],
            ['name' => 'companies.create'],
            ['name' => 'companies.update'],

            ['name' => 'sites.view'],
            ['name' => 'sites.create'],
            ['name' => 'sites.update'],

            ['name' => 'customers.view'],
            ['name' => 'customers.create'],
            ['name' => 'customers.update'],

            ['name' => 'drivers.view'],
            ['name' => 'drivers.create'],
            ['name' => 'drivers.update'],

            ['name' => 'vehicles.view'],
            ['name' => 'vehicles.create'],
            ['name' => 'vehicles.update'],

            ['name' => 'transporters.view'],
            ['name' => 'transporters.create'],
            ['name' => 'transporters.update'],

            ['name' => 'waste-types.view'],
            ['name' => 'waste-types.create'],
            ['name' => 'waste-types.update'],

            ['name' => 'hazard-classes.view'],
            ['name' => 'hazard-classes.create'],
            ['name' => 'hazard-classes.update'],

            ['name' => 'handling-dispositions.view'],
            ['name' => 'handling-dispositions.create'],
            ['name' => 'handling-dispositions.update'],

            ['name' => 'location-types.view'],
            ['name' => 'location-types.create'],
            ['name' => 'location-types.update'],

            ['name' => 'schedules.view'],
            ['name' => 'schedules.create'],
            ['name' => 'schedules.update'],

            ['name' => 'pickups.view'],
            ['name' => 'pickups.create'],
            ['name' => 'pickups.update'],

            ['name' => 'reports.view'],

            ['name' => 'dashboards.operational']
        ];

        $insert_data = [];
        $time_stamp = \Carbon\Carbon::now()->toDateTimeString();
        foreach ($data as $d) {
            $d['guard_name'] = 'web';
            $d['created_at'] = $time_stamp;
            $d['updated_at'] = $time_stamp;
            $insert_data[] = $d;
        }

        Permission::insert($insert_data);
    }
}
