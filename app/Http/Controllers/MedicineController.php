<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\PharmacyInventory;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function show($id)
    {
        $medicine = Medicine::with(['category', 'manufacturer'])->findOrFail($id);
        
        $availability = PharmacyInventory::with('pharmacy')
            ->where('medicine_id', $id)
            ->where('stock_quantity', '>', 0)
            ->get();

        return view('medicines.show', compact('medicine', 'availability'));
    }
}
