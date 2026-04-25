<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PharmacyInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $pharmacy = auth()->user()->pharmacy;
        
        if (!$pharmacy) {
            return redirect()->route('dashboard')->with('error', 'You do not have an assigned pharmacy.');
        }

        $orders = Order::with('customer')
            ->where('pharmacy_id', $pharmacy->id)
            ->latest()
            ->paginate(15);

        return view('pharmacy.orders.index', compact('orders', 'pharmacy'));
    }

    public function show($id)
    {
        $pharmacy = auth()->user()->pharmacy;
        $order = Order::with(['customer', 'items.medicine'])
            ->where('pharmacy_id', $pharmacy->id)
            ->findOrFail($id);

        return view('pharmacy.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $pharmacy = auth()->user()->pharmacy;
        $order = Order::where('pharmacy_id', $pharmacy->id)->findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,accepted,processing,dispatched,delivered,cancelled,rejected',
        ]);

        $oldStatus = $order->order_status;
        $newStatus = $request->status;

        DB::beginTransaction();
        try {
            // Logic for inventory deduction (e.g. when accepted)
            if ($newStatus === 'accepted' && $oldStatus === 'pending') {
                foreach ($order->items as $item) {
                    $inventory = PharmacyInventory::where('pharmacy_id', $pharmacy->id)
                        ->where('medicine_id', $item->medicine_id)
                        ->first();
                    
                    if (!$inventory || $inventory->stock_quantity < $item->quantity) {
                        throw new \Exception("Insufficient stock for " . $item->medicine->name);
                    }

                    $inventory->decrement('stock_quantity', $item->quantity);
                }
            }

            $order->update(['order_status' => $newStatus]);

            DB::commit();
            return redirect()->back()->with('success', 'Order status updated to ' . ucfirst($newStatus));

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
