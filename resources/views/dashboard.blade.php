<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Top Welcome Section -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Health Overview</h1>
                    <p class="text-slate-500 font-medium mt-1">Welcome back, {{ Auth::user()->name }}! Here's what's happening today.</p>
                </div>
                <div class="flex gap-3">
                    <button class="btn-medical-outline !px-4 !py-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    </button>
                    <a href="/" class="btn-medical !px-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        New Order
                    </a>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
                <div class="stat-card">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">{{ $isPharmacy ? 'Pharmacy Orders' : 'Total Orders' }}</p>
                            <h3 class="text-3xl font-black text-slate-900">{{ $orderCount }}</h3>
                        </div>
                        <div class="stat-icon bg-blue-50 text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center gap-2 text-xs font-bold text-blue-600">
                        <span>{{ $isPharmacy ? 'Incoming requests' : 'All time history' }}</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Pending</p>
                            <h3 class="text-3xl font-black text-slate-900">{{ $pendingCount }}</h3>
                        </div>
                        <div class="stat-icon bg-orange-50 text-orange-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center gap-2 text-xs font-bold text-orange-600">
                        <span>{{ $isPharmacy ? 'Action required' : 'Awaiting confirmation' }}</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Completed</p>
                            <h3 class="text-3xl font-black text-slate-900">{{ $deliveredCount }}</h3>
                        </div>
                        <div class="stat-icon bg-green-50 text-green-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center gap-2 text-xs font-bold text-green-600">
                        <span>Successfully delivered</span>
                    </div>
                </div>

                <div class="stat-card bg-slate-900 text-white">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Health Tips</p>
                            <p class="text-sm font-medium mt-2 leading-tight">Complete your antibiotics course even if feeling better.</p>
                        </div>
                        <div class="stat-icon bg-slate-800 text-blue-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Recent Activity Table -->
                <div class="lg:col-span-2">
                    <div class="medical-card p-0 overflow-hidden">
                        <div class="p-8 border-b border-slate-50 flex justify-between items-center">
                            <h3 class="text-xl font-bold text-slate-900">Recent Orders</h3>
                            @if(!$isPharmacy)
                                <a href="{{ route('orders.index') }}" class="text-sm font-bold text-blue-600">History &rarr;</a>
                            @else
                                <a href="{{ route('pharmacy.orders.index') }}" class="text-sm font-bold text-blue-600">All Orders &rarr;</a>
                            @endif
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-xs font-bold text-slate-400 uppercase tracking-widest bg-slate-50/50">
                                        <th class="px-8 py-4">Order ID</th>
                                        <th class="px-8 py-4">{{ $isPharmacy ? 'Customer' : 'Pharmacy' }}</th>
                                        <th class="px-8 py-4">Total</th>
                                        <th class="px-8 py-4">Status</th>
                                        <th class="px-8 py-4 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @forelse($recentOrders as $order)
                                        <tr class="hover:bg-slate-50/80 transition duration-200">
                                            <td class="px-8 py-6 font-bold text-slate-900">{{ $order->order_number }}</td>
                                            <td class="px-8 py-6">
                                                <div class="font-medium text-slate-700">{{ $isPharmacy ? $order->customer->name : $order->pharmacy->pharmacy_name }}</div>
                                                <div class="text-xs text-slate-400 font-medium">{{ $order->created_at->format('M d, Y') }}</div>
                                            </td>
                                            <td class="px-8 py-6 font-black text-slate-900">Rs. {{ number_format($order->grand_total) }}</td>
                                            <td class="px-8 py-6">
                                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                                    @if($order->order_status == 'pending') bg-orange-50 text-orange-600 border border-orange-100
                                                    @elseif($order->order_status == 'delivered') bg-green-50 text-green-600 border border-green-100
                                                    @else bg-blue-50 text-blue-600 border border-blue-100 @endif">
                                                    {{ $order->order_status }}
                                                </span>
                                            </td>
                                            <td class="px-8 py-6 text-right">
                                                @if($isPharmacy)
                                                    <a href="{{ route('pharmacy.orders.show', $order->id) }}" class="p-2 hover:bg-slate-100 rounded-lg transition inline-block">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                                    </a>
                                                @else
                                                    <a href="{{ route('order.show', $order->id) }}" class="p-2 hover:bg-slate-100 rounded-lg transition inline-block">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-8 py-20 text-center">
                                                <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                                                </div>
                                                <p class="text-slate-400 font-bold">No orders found yet.</p>
                                                <a href="/" class="text-blue-600 font-bold text-sm mt-2 inline-block">Start Shopping &rarr;</a>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Sidebar / Quick Actions -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="medical-card p-8">
                        <h3 class="text-lg font-bold text-slate-900 mb-6">Quick Actions</h3>
                        <div class="grid gap-4">
                            <a href="#" class="flex items-center gap-4 p-4 rounded-2xl bg-blue-50/50 hover:bg-blue-50 transition border border-blue-100/50 group">
                                <div class="w-12 h-12 bg-white rounded-xl shadow-sm flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                                </div>
                                <div>
                                    <div class="font-bold text-slate-800">Upload RX</div>
                                    <div class="text-xs text-slate-500">Fast verification</div>
                                </div>
                            </a>
                            <a href="#" class="flex items-center gap-4 p-4 rounded-2xl bg-green-50/50 hover:bg-green-50 transition border border-green-100/50 group">
                                <div class="w-12 h-12 bg-white rounded-xl shadow-sm flex items-center justify-center text-green-600 group-hover:bg-green-600 group-hover:text-white transition-colors duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                                </div>
                                <div>
                                    <div class="font-bold text-slate-800">Track Order</div>
                                    <div class="text-xs text-slate-500">Live GPS tracking</div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="medical-card p-8 bg-gradient-to-br from-blue-600 to-blue-800 text-white border-none shadow-blue-200">
                        <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-2 text-white">MediSwift Plus</h3>
                        <p class="text-blue-100/80 text-sm mb-6 leading-relaxed">Get free deliveries and 10% extra discount on all monthly medicines.</p>
                        <button class="w-full py-4 bg-white text-blue-600 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-blue-50 transition">Upgrade Now</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
