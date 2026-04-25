<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Success Banner -->
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-8 flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span class="font-bold">{{ session('success') }}</span>
                </div>
            @endif

            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-900">Order Details</h1>
                    <p class="text-slate-500 mt-1">Order <span class="font-bold text-blue-600">{{ $order->order_number }}</span></p>
                </div>
                <a href="{{ route('dashboard') }}" class="btn-medical-outline">← Back to Dashboard</a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Order Items -->
                <div class="lg:col-span-2">
                    <div class="medical-card p-0 overflow-hidden">
                        <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                            <h3 class="font-bold text-lg text-slate-900">Items Ordered</h3>
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                @if($order->order_status == 'pending') bg-orange-50 text-orange-600 border border-orange-100
                                @elseif($order->order_status == 'delivered') bg-green-50 text-green-600 border border-green-100
                                @elseif($order->order_status == 'cancelled') bg-red-50 text-red-600 border border-red-100
                                @else bg-blue-50 text-blue-600 border border-blue-100 @endif">
                                {{ $order->order_status }}
                            </span>
                        </div>
                        <div class="divide-y divide-slate-50">
                            @foreach($order->items as $item)
                                <div class="p-6 flex items-center gap-4">
                                    <div class="w-16 h-16 bg-slate-50 rounded-xl overflow-hidden flex-shrink-0">
                                        @php
                                            $img = $item->medicine->image;
                                            if ($img && !str_starts_with($img, 'http')) $img = asset('storage/' . $img);
                                        @endphp
                                        <img src="{{ $img }}" alt="{{ $item->medicine->name }}" class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-bold text-slate-800">{{ $item->medicine->name }}</div>
                                        <div class="text-xs text-slate-400">{{ $item->medicine->generic_name }}</div>
                                    </div>
                                    <div class="text-sm text-slate-500">x{{ $item->quantity }}</div>
                                    <div class="font-black text-slate-900">Rs. {{ number_format($item->subtotal) }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="medical-card p-6">
                        <h3 class="font-bold text-lg text-slate-900 mb-4">Summary</h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between"><span class="text-slate-500">Subtotal</span><span class="font-bold">Rs. {{ number_format($order->total_amount) }}</span></div>
                            <div class="flex justify-between"><span class="text-slate-500">Delivery</span><span class="font-bold text-green-600">Rs. {{ number_format($order->delivery_fee) }}</span></div>
                            <div class="border-t pt-3 flex justify-between text-lg"><span class="font-bold">Total</span><span class="font-black text-blue-600">Rs. {{ number_format($order->grand_total) }}</span></div>
                        </div>
                    </div>

                    <div class="medical-card p-6">
                        <h3 class="font-bold text-lg text-slate-900 mb-4">Delivery Info</h3>
                        <div class="space-y-3 text-sm">
                            <div><span class="text-slate-400 block text-xs font-bold uppercase mb-1">Address</span><span class="text-slate-700">{{ $order->delivery_address }}</span></div>
                            <div><span class="text-slate-400 block text-xs font-bold uppercase mb-1">Phone</span><span class="text-slate-700">{{ $order->delivery_phone }}</span></div>
                            <div><span class="text-slate-400 block text-xs font-bold uppercase mb-1">Pharmacy</span><span class="text-slate-700">{{ $order->pharmacy->name }}</span></div>
                            <div><span class="text-slate-400 block text-xs font-bold uppercase mb-1">Placed</span><span class="text-slate-700">{{ $order->created_at->format('M d, Y h:i A') }}</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
