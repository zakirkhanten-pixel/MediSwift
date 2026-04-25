<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Sample Categories
        $cat1 = \App\Models\Category::create(['name' => 'Antibiotics', 'slug' => 'antibiotics', 'status' => 'active']);
        $cat2 = \App\Models\Category::create(['name' => 'Pain Relief', 'slug' => 'pain-relief', 'status' => 'active']);
        $cat3 = \App\Models\Category::create(['name' => 'Vitamins', 'slug' => 'vitamins', 'status' => 'active']);

        // Sample Manufacturers
        $m1 = \App\Models\Manufacturer::create(['name' => 'GSK', 'country' => 'UK', 'status' => 'active']);
        $m2 = \App\Models\Manufacturer::create(['name' => 'Pfizer', 'country' => 'USA', 'status' => 'active']);
        $m3 = \App\Models\Manufacturer::create(['name' => 'Abbott', 'country' => 'USA', 'status' => 'active']);

        // Sample Medicines
        \App\Models\Medicine::create([
            'category_id' => $cat2->id,
            'manufacturer_id' => $m1->id,
            'name' => 'Panadol CF',
            'generic_name' => 'Paracetamol',
            'dosage_form' => 'tablet',
            'strength' => '500mg',
            'pack_size' => '10s',
            'sku' => 'PAN-001',
            'status' => 'active'
        ]);

        \App\Models\Medicine::create([
            'category_id' => $cat1->id,
            'manufacturer_id' => $m3->id,
            'name' => 'Augmentin',
            'generic_name' => 'Amoxicillin',
            'dosage_form' => 'tablet',
            'strength' => '625mg',
            'pack_size' => '6s',
            'sku' => 'AUG-001',
            'requires_prescription' => true,
            'status' => 'active'
        ]);

        // Super Admin
        \App\Models\User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@mediswift.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'super_admin',
        ]);

        // Pharmacy Admin
        $pharmacyUser = \App\Models\User::factory()->create([
            'name' => 'Pharmacy Admin',
            'email' => 'pharmacy@mediswift.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'pharmacy_admin',
        ]);

        // Customer
        \App\Models\User::factory()->create([
            'name' => 'Test Customer',
            'email' => 'customer@mediswift.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'customer',
            'address' => '123 Health Street, Medical City',
            'phone' => '0300-1234567'
        ]);

        // Create Pharmacy for the pharmacy admin
        \App\Models\Pharmacy::create([
            'user_id' => $pharmacyUser->id,
            'pharmacy_name' => 'MediSwift Central Pharmacy',
            'license_number' => 'MED-123456',
            'address' => 'Main Market, Block C, Lahore',
            'city' => 'Lahore',
            'state' => 'Punjab',
            'postal_code' => '54000',
            'email' => 'pharmacy@mediswift.com',
            'phone' => '042-35123456',
            'status' => 'approved'
        ]);

        // Seed 500 medicines + pharmacy inventory
        $this->call(MedicineDatasetSeeder::class);
    }
}
