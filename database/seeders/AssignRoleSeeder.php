<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AssignRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminUser = User::find(1);
        $adminUser->assignRole('admin');

        $productManagerUser = User::find(2);
        $productManagerUser->assignRole('product_manager');

        $salesStaffUser = User::find(3);
        $salesStaffUser->assignRole('sales_staff');
    }
}
