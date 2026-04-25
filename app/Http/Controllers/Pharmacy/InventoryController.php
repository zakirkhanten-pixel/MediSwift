<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $pharmacy = auth()->user()->pharmacy;
        
        if (!$pharmacy) {
            return redirect()->route('dashboard')->with('error', 'You do not have an assigned pharmacy.');
        }

        $inventory = \App\Models\PharmacyInventory::with('medicine')
            ->where('pharmacy_id', $pharmacy->id)
            ->latest()
            ->paginate(15);

        $medicines = \App\Models\Medicine::where('status', 'active')->get();

        return view('pharmacy.inventory.index', compact('inventory', 'medicines', 'pharmacy'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $pharmacy = auth()->user()->pharmacy;

        $request->validate([
            'medicine_id' => 'required|exists:medicines,id',
            'stock_quantity' => 'required|integer|min:0',
            'unit_price' => 'required|numeric|min:0',
            'batch_number' => 'nullable|string',
            'expiry_date' => 'nullable|date|after:today',
        ]);

        \App\Models\PharmacyInventory::updateOrCreate(
            [
                'pharmacy_id' => $pharmacy->id,
                'medicine_id' => $request->medicine_id,
                'batch_number' => $request->batch_number,
            ],
            [
                'stock_quantity' => $request->stock_quantity,
                'unit_price' => $request->unit_price,
                'expiry_date' => $request->expiry_date,
                'status' => 'active',
            ]
        );

        return redirect()->back()->with('success', 'Inventory updated successfully.');
    }

    public function destroy($id)
    {
        $pharmacy = auth()->user()->pharmacy;
        \App\Models\PharmacyInventory::where('id', $id)->where('pharmacy_id', $pharmacy->id)->delete();
        return redirect()->back()->with('success', 'Item removed from inventory.');
    }
}
