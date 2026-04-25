<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-[#2c3e50] leading-tight">
            {{ __('Your Shopping Cart') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="medical-card p-6">
                        @if(session('success'))
                            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">
                                {{ session('success') }}
                            </div>
                        @endif

                        @php $totalAmount = 0; @endphp
                        @forelse($items as $item)
                            @php 
                                $inventory = \App\Models\PharmacyInventory::where('medicine_id', $item->medicine_id)
                                    ->where('pharmacy_id', $item->pharmacy_id)
                                    ->first();
                                $price = $inventory ? $inventory->price : 0;
                                $itemSubtotal = $price * $item->quantity;
                                $totalAmount += $itemSubtotal;
                            @endphp
                            <div class="flex flex-col md:flex-row items-center gap-6 p-4 border-b border-gray-50 last:border-0 hover:bg-gray-50 transition rounded-2xl">
                                <div class="bg-blue-50 p-4 rounded-2xl text-[#0066CC] w-20 h-20 flex items-center justify-center overflow-hidden">
                                    @php
                                        $imagePath = $item->medicine->image;
                                        if ($imagePath && !str_starts_with($imagePath, 'http')) {
                                            $imagePath = asset('storage/' . $imagePath);
                                        }
                                        $imagePath = $imagePath ?? 'https://via.placeholder.com/100';
                                    @endphp
                                    <img src="{{ $imagePath }}" class="w-full h-full object-contain">
                                </div>
                                
                                <div class="flex-1 text-center md:text-left">
                                    <h4 class="font-bold text-lg text-[#2c3e50]">{{ $item->medicine->name }}</h4>
                                    <p class="text-sm text-gray-500 mb-1">{{ $item->medicine->generic_name }}</p>
                                    <div class="flex items-center justify-center md:justify-start gap-2 text-xs text-[#00A676] font-semibold">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                        {{ $item->pharmacy->name }}
                                    </div>
                                </div>

                                <div class="flex flex-col items-end gap-2">
                                    <div class="flex items-center gap-4 bg-gray-100 rounded-xl p-1">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="quantity" value="{{ $item->quantity - 1 }}">
                                            <button type="submit" class="w-8 h-8 flex items-center justify-center bg-white rounded-lg shadow-sm hover:bg-gray-50 transition" {{ $item->quantity <= 1 ? 'disabled' : '' }}>-</button>
                                        </form>
                                        <span class="font-bold text-sm w-4 text-center">{{ $item->quantity }}</span>
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                            <button type="submit" class="w-8 h-8 flex items-center justify-center bg-white rounded-lg shadow-sm hover:bg-gray-50 transition" {{ $inventory && $item->quantity >= $inventory->stock_quantity ? 'disabled' : '' }}>+</button>
                                        </form>
                                    </div>
                                    <div class="text-xs text-gray-400">@ Rs. {{ number_format($price, 2) }} each</div>
                                </div>

                                <div class="text-right min-w-[100px]">
                                    <div class="font-black text-[#2c3e50]">Rs. {{ number_format($itemSubtotal, 2) }}</div>
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="mt-2">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-600 text-xs font-bold uppercase tracking-wider">Remove</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="py-20 text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 mx-auto text-gray-200 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <h3 class="text-xl font-bold text-gray-400">Your cart is empty</h3>
                                <a href="/" class="text-[#0066CC] font-bold hover:underline mt-2 inline-block">Start Shopping</a>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="medical-card p-6 sticky top-24">
                        <h3 class="font-bold text-xl mb-6">Order Summary</h3>
                        
                        <div class="space-y-4 mb-8">
                            <div class="flex justify-between text-gray-500">
                                <span>Items Total</span>
                                <span>{{ $items->sum('quantity') }}</span>
                            </div>
                            <div class="flex justify-between text-gray-500">
                                <span>Delivery Fee</span>
                                <span class="text-[#00A676]">Rs. {{ $items->count() > 0 ? '250.00' : '0.00' }}</span>
                            </div>
                            <div class="border-t pt-4 flex justify-between font-bold text-xl text-[#2c3e50]">
                                <span>Total</span>
                                <span>Rs. {{ number_format($totalAmount + ($items->count() > 0 ? 250 : 0), 2) }}</span>
                            </div>
                        </div>

                        @if($items->count() > 0)
                            <a href="{{ route('checkout') }}" class="btn-medical w-full text-center block !py-4 text-lg">
                                Proceed to Checkout
                            </a>
                        @endif

                        <div class="mt-6 flex items-center gap-3 p-4 bg-gray-50 rounded-2xl">
                            <div class="bg-white p-2 rounded-lg text-orange-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04c0 4.833 1.807 9.356 5.015 12.868A11.952 11.952 0 0012 21.48a11.952 11.952 0 003.603-2.628c3.208-3.512 5.015-8.135 5.015-12.868z" />
                                </svg>
                            </div>
                            <p class="text-xs text-gray-500">Secure checkout with encrypted data protection.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
