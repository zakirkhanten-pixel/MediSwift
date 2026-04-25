<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Pharmacy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'pharmacy_admin') {
            $pharmacy = $user->pharmacy;
            
            if (!$pharmacy) {
                return view('dashboard', [
                    'orderCount' => 0,
                    'pendingCount' => 0,
                    'deliveredCount' => 0,
                    'recentOrders' => collect(),
                    'isPharmacy' => true
                ]);
            }

            $orderCount = Order::where('pharmacy_id', $pharmacy->id)->count();
            $pendingCount = Order::where('pharmacy_id', $pharmacy->id)->where('order_status', 'pending')->count();
            $deliveredCount = Order::where('pharmacy_id', $pharmacy->id)->where('order_status', 'delivered')->count();
            $recentOrders = Order::with('customer')->where('pharmacy_id', $pharmacy->id)->latest()->limit(5)->get();

            return view('dashboard', compact('orderCount', 'pendingCount', 'deliveredCount', 'recentOrders'))->with('isPharmacy', true);
        }

        // Default Customer Dashboard
        $orderCount = $user->orders()->count();
        $pendingCount = $user->orders()->where('order_status', 'pending')->count();
        $deliveredCount = $user->orders()->where('order_status', 'delivered')->count();
        $recentOrders = $user->orders()->with('pharmacy')->latest()->limit(5)->get();

        return view('dashboard', compact('orderCount', 'pendingCount', 'deliveredCount', 'recentOrders'))->with('isPharmacy', false);
    }
}
