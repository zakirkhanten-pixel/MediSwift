<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use App\Models\Pharmacy;
use App\Models\Medicine;
use App\Models\PharmacyInventory;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Create Users
$admin = User::firstOrCreate(['email' => 'admin@mediswift.com'], [
    'name' => 'Admin User',
    'password' => Hash::make('password'),
    'role' => 'super_admin'
]);

$pAdmin1 = User::firstOrCreate(['email' => 'pharmacy1@mediswift.com'], [
    'name' => 'Fazal Din Admin',
    'password' => Hash::make('password'),
    'role' => 'pharmacy_admin'
]);

$pAdmin2 = User::firstOrCreate(['email' => 'pharmacy2@mediswift.com'], [
    'name' => 'Clinix Admin',
    'password' => Hash::make('password'),
    'role' => 'pharmacy_admin'
]);

// Create Pharmacies
$p1 = Pharmacy::firstOrCreate(['user_id' => $pAdmin1->id], [
    'pharmacy_name' => 'Fazal Din Pharma Plus',
    'license_number' => 'LIC-12345',
    'address' => 'Mall Road, Lahore',
    'city' => 'Lahore',
    'state' => 'Punjab',
    'postal_code' => '54000',
    'phone' => '042-1234567',
    'email' => 'fazaldin@example.com',
    'status' => 'approved'
]);

$p2 = Pharmacy::firstOrCreate(['user_id' => $pAdmin2->id], [
    'pharmacy_name' => 'Clinix Pharmacy',
    'license_number' => 'LIC-67890',
    'address' => 'DHA Phase 5, Lahore',
    'city' => 'Lahore',
    'state' => 'Punjab',
    'postal_code' => '54792',
    'phone' => '042-7654321',
    'email' => 'clinix@example.com',
    'status' => 'approved'
]);

User::firstOrCreate(['email' => 'customer@gmail.com'], [
    'name' => 'Customer User',
    'password' => Hash::make('password'),
    'role' => 'customer'
]);

// Add Inventory
$meds = Medicine::all();
foreach ($meds as $med) {
    PharmacyInventory::firstOrCreate(
        ['pharmacy_id' => $p1->id, 'medicine_id' => $med->id],
        [
            'price' => rand(100, 1000),
            'stock_quantity' => rand(20, 100),
            'batch_number' => 'BATCH-' . rand(1000, 9999),
            'expiry_date' => '2027-12-31'
        ]
    );
    PharmacyInventory::firstOrCreate(
        ['pharmacy_id' => $p2->id, 'medicine_id' => $med->id],
        [
            'price' => rand(100, 1000),
            'stock_quantity' => rand(20, 100),
            'batch_number' => 'BATCH-' . rand(1000, 9999),
            'expiry_date' => '2027-12-31'
        ]
    );
}

echo "Seeding completed successfully.\n";
