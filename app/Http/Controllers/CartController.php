<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Medicine;
use App\Models\PharmacyInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->first();
        } else {
            $cart = Cart::where('session_id', session()->getId())->whereNull('user_id')->first();
        }

        $items = $cart ? $cart->items()->with(['medicine', 'pharmacy'])->get() : collect();

        return view('cart.index', compact('items'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'medicine_id' => 'required|exists:medicines,id',
            'pharmacy_id' => 'required|exists:pharmacies,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if (Auth::check()) {
            $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        } else {
            $cart = Cart::firstOrCreate([
                'session_id' => session()->getId(),
                'user_id' => null
            ]);
        }

        // Check if item already in cart from SAME pharmacy
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('medicine_id', $request->medicine_id)
            ->where('pharmacy_id', $request->pharmacy_id)
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $request->quantity);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'medicine_id' => $request->medicine_id,
                'pharmacy_id' => $request->pharmacy_id,
                'quantity' => $request->quantity,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Medicine added to cart.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $item = CartItem::findOrFail($id);
        
        // Validate stock
        $inventory = PharmacyInventory::where('medicine_id', $item->medicine_id)
            ->where('pharmacy_id', $item->pharmacy_id)
            ->first();

        if ($inventory && $request->quantity > $inventory->stock_quantity) {
            return redirect()->back()->with('error', 'Only ' . $inventory->stock_quantity . ' items available.');
        }

        $item->update(['quantity' => $request->quantity]);

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function remove($id)
    {
        CartItem::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Item removed from cart.');
    }
}
