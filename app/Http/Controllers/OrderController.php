<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PharmacyInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = Cart::where('user_id', Auth::id())->first();
        
        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $items = $cart->items()->with(['medicine', 'pharmacy'])->get();
        $requiresPrescription = $items->pluck('medicine.requires_prescription')->contains(true);

        $groupedItems = $items->groupBy('pharmacy_id');
        
        $totals = [];
        foreach ($groupedItems as $pharmacyId => $pItems) {
            $total = 0;
            foreach ($pItems as $item) {
                $inventory = PharmacyInventory::where('pharmacy_id', $pharmacyId)
                    ->where('medicine_id', $item->medicine_id)
                    ->first();
                $total += $inventory->price * $item->quantity;
            }
            $totals[$pharmacyId] = $total;
        }

        return view('checkout.index', compact('items', 'requiresPrescription', 'totals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required|string',
            'phone' => 'required|string',
            'prescription' => 'nullable|image|max:2048',
        ]);

        if ($request->has('quick_order')) {
            $request->validate([
                'medicine_id' => 'required|exists:medicines,id',
                'pharmacy_id' => 'required|exists:pharmacies,id',
                'quantity' => 'required|integer|min:1',
            ]);

            $items = collect([(object)[
                'medicine_id' => $request->medicine_id,
                'pharmacy_id' => $request->pharmacy_id,
                'quantity' => $request->quantity,
                'medicine' => \App\Models\Medicine::find($request->medicine_id)
            ]]);
        } else {
            $cart = Cart::where('user_id', Auth::id())->first();
            if (!$cart) return redirect()->back()->with('error', 'Cart not found.');
            $items = $cart->items()->with(['medicine', 'pharmacy'])->get();
        }

        $requiresPrescription = $items->pluck('medicine.requires_prescription')->contains(true);
        if ($requiresPrescription && !$request->hasFile('prescription')) {
            return redirect()->back()->with('error', 'Prescription is required for some items.');
        }

        $prescriptionPath = null;
        if ($request->hasFile('prescription')) {
            $prescriptionPath = $request->file('prescription')->store('prescriptions', 'public');
        }

        DB::beginTransaction();
        try {
            $groupedItems = $items->groupBy('pharmacy_id');

            foreach ($groupedItems as $pharmacyId => $pItems) {
                $totalAmount = 0;
                foreach ($pItems as $item) {
                    $inventory = PharmacyInventory::where('pharmacy_id', $pharmacyId)
                        ->where('medicine_id', $item->medicine_id)
                        ->first();
                    $totalAmount += $inventory->price * $item->quantity;
                }

                $order = Order::create([
                    'order_number' => 'ORD-' . strtoupper(uniqid()),
                    'customer_id' => Auth::id(),
                    'pharmacy_id' => $pharmacyId,
                    'total_amount' => $totalAmount,
                    'delivery_fee' => 250,
                    'grand_total' => $totalAmount + 250,
                    'payment_method' => 'cod',
                    'payment_status' => 'pending',
                    'order_status' => 'pending',
                    'delivery_address' => $request->address,
                    'delivery_phone' => $request->phone,
                    'delivery_city' => 'Unknown',
                    'prescription_required' => $requiresPrescription,
                    'prescription_file' => $prescriptionPath,
                ]);

                foreach ($pItems as $item) {
                    $inventory = PharmacyInventory::where('pharmacy_id', $pharmacyId)
                        ->where('medicine_id', $item->medicine_id)
                        ->first();

                    OrderItem::create([
                        'order_id' => $order->id,
                        'medicine_id' => $item->medicine_id,
                        'quantity' => $item->quantity,
                        'unit_price' => $inventory->price,
                        'subtotal' => $inventory->price * $item->quantity,
                    ]);
                }
            }

            if (!$request->has('quick_order')) {
                $cart->items()->delete();
                $cart->delete();
            }

            DB::commit();
            return redirect()->route('order.show', $order->id)->with('success', 'Order placed successfully! 🎉');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $order = Order::with(['customer', 'pharmacy', 'items.medicine'])
            ->where('customer_id', Auth::id())
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    public function index()
    {
        $orders = \App\Models\Order::with('pharmacy')
            ->where('customer_id', \Illuminate\Support\Facades\Auth::id())
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }
}
