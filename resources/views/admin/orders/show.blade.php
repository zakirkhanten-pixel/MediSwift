<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-[#2c3e50] leading-tight">
                {{ __('Order Details') }}: {{ $order->order_number }}
            </h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Orders
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Order Info -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Medicine Items -->
                    <div class="medical-card p-8">
                        <h3 class="font-bold text-xl mb-6">Ordered Medicines</h3>
                        <div class="space-y-6">
                            @foreach($order->items as $item)
                                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl">
                                    <div class="w-16 h-16 bg-white rounded-xl flex items-center justify-center p-2 shadow-sm">
                                        @if($item->medicine->image)
                                            <img src="{{ asset('storage/' . $item->medicine->image) }}" class="max-h-full object-contain">
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-bold text-gray-800">{{ $item->medicine->name }}</div>
                                        <div class="text-xs text-gray-400">{{ $item->medicine->generic_name }}</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm font-bold text-[#0066CC]">Rs. {{ number_format($item->unit_price, 2) }}</div>
                                        <div class="text-xs text-gray-400">Qty: {{ $item->quantity }}</div>
                                        <div class="font-black text-gray-700">Subtotal: Rs. {{ number_format($item->subtotal, 2) }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Prescription -->
                    @if($order->prescription_file)
                        <div class="medical-card p-8 border-2 border-dashed border-blue-200 bg-blue-50/20">
                            <h3 class="font-bold text-xl mb-6 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#0066CC]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Prescription Uploaded
                            </h3>
                            <a href="{{ asset('storage/' . $order->prescription_file) }}" target="_blank" class="block group relative overflow-hidden rounded-2xl shadow-lg">
                                <img src="{{ asset('storage/' . $order->prescription_file) }}" class="w-full max-h-96 object-cover group-hover:scale-105 transition duration-500">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white font-bold">
                                    Click to View Full Size
                                </div>
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Customer & Status -->
                <div class="space-y-8">
                    <!-- Status Management -->
                    <div class="medical-card p-8">
                        <h3 class="font-bold text-xl mb-6">Manage Status</h3>
                        <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Current Status</label>
                                    <select name="status" class="w-full border-gray-200 rounded-xl focus:ring-[#0066CC] focus:border-[#0066CC] font-bold">
                                        @foreach(['pending', 'accepted', 'processing', 'dispatched', 'delivered', 'cancelled', 'rejected'] as $status)
                                            <option value="{{ $status }}" {{ $order->order_status === $status ? 'selected' : '' }}>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="btn-medical w-full !py-3">Update Order Status</button>
                            </div>
                        </form>
                    </div>

                    <!-- Customer Info -->
                    <div class="medical-card p-8">
                        <h3 class="font-bold text-xl mb-6">Customer Info</h3>
                        <div class="space-y-4 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-400">Name</span>
                                <span class="font-bold">{{ $order->customer->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Email</span>
                                <span class="font-bold">{{ $order->customer->email }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Phone</span>
                                <span class="font-bold">{{ $order->delivery_phone }}</span>
                            </div>
                            <div class="border-t pt-4">
                                <span class="text-gray-400 block mb-1">Delivery Address</span>
                                <p class="font-medium text-gray-700 leading-relaxed">
                                    {{ $order->delivery_address }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="medical-card p-8 bg-[#2c3e50] text-white">
                        <h3 class="font-bold text-xl mb-6 text-white/80">Payment Summary</h3>
                        <div class="space-y-4">
                            <div class="flex justify-between text-white/60">
                                <span>Subtotal</span>
                                <span>Rs. {{ number_format($order->total_amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-white/60">
                                <span>Delivery Fee</span>
                                <span>Rs. {{ number_format($order->delivery_fee, 2) }}</span>
                            </div>
                            <div class="border-t border-white/10 pt-4 flex justify-between font-black text-2xl">
                                <span>Total</span>
                                <span class="text-[#3498db]">Rs. {{ number_format($order->grand_total, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
