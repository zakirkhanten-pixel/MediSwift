<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-[#2c3e50] leading-tight">
                Order Detail: {{ $order->order_number }}
            </h2>
            <a href="{{ route('pharmacy.orders.index') }}" class="text-sm text-gray-500 hover:underline">&larr; Back to List</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Order Content -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Items -->
                    <div class="medical-card p-8">
                        <h3 class="font-bold text-xl mb-6">Ordered Items</h3>
                        <div class="space-y-4">
                            @foreach($order->items as $item)
                                <div class="flex justify-between items-center p-4 bg-gray-50 rounded-2xl">
                                    <div>
                                        <div class="font-bold">{{ $item->medicine->name }}</div>
                                        <div class="text-xs text-gray-400">{{ $item->medicine->generic_name }}</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-bold">x{{ $item->quantity }}</div>
                                        <div class="text-sm text-[#0066CC]">Rs. {{ number_format($item->unit_price, 2) }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Prescription -->
                    @if($order->prescription_path)
                        <div class="medical-card p-8">
                            <h3 class="font-bold text-xl mb-6 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Customer Prescription
                            </h3>
                            <div class="rounded-3xl overflow-hidden border">
                                <img src="{{ asset('storage/' . $order->prescription_path) }}" alt="Prescription" class="w-full h-auto">
                            </div>
                            <div class="mt-4 text-center">
                                <a href="{{ asset('storage/' . $order->prescription_path) }}" target="_blank" class="text-[#0066CC] font-bold hover:underline">View Full Image</a>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Customer & Status -->
                <div class="lg:col-span-1 space-y-8">
                    <!-- Status Update -->
                    <div class="medical-card p-6">
                        <h3 class="font-bold text-xl mb-6">Update Status</h3>
                        
                        <form action="{{ route('pharmacy.orders.update-status', $order->id) }}" method="POST">
                            @csrf
                            <div class="mb-6">
                                <select name="status" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]">
                                    <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $order->order_status == 'confirmed' ? 'selected' : '' }}>Confirm Order</option>
                                    <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="shipped" {{ $order->order_status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Cancel</option>
                                </select>
                            </div>
                            <button type="submit" class="btn-medical w-full">Update Status</button>
                        </form>
                    </div>

                    <!-- Customer Info -->
                    <div class="medical-card p-6">
                        <h3 class="font-bold text-lg mb-4">Customer Details</h3>
                        <div class="space-y-4">
                            <div>
                                <div class="text-xs text-gray-400">Name</div>
                                <div class="font-bold">{{ $order->customer->name }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-400">Phone</div>
                                <div class="font-bold">{{ $order->customer->phone }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-400">Delivery Address</div>
                                <div class="text-sm leading-relaxed">{{ $order->shipping_address }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Total -->
                    <div class="medical-card p-6 bg-[#0066CC] text-white">
                        <div class="text-xs opacity-70">Total Earnings</div>
                        <div class="text-3xl font-black">Rs. {{ number_format($order->total_amount, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
