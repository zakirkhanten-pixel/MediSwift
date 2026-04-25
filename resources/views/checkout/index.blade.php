<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-[#2c3e50] leading-tight">
            {{ __('Checkout') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('order.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Shipping & Prescription Info -->
                    <div class="lg:col-span-2 space-y-8">
                        <!-- Delivery Address -->
                        <div class="medical-card p-8">
                            <h3 class="font-bold text-xl mb-6 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#0066CC]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Delivery Details
                            </h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-gray-700 font-bold mb-2">Shipping Address</label>
                                    <textarea name="address" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]" rows="3" placeholder="Street, City, Building etc." required>{{ auth()->user()->address }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-bold mb-2">Phone Number</label>
                                    <input type="text" name="phone" value="{{ auth()->user()->phone }}" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]" placeholder="e.g. +92 300 1234567" required>
                                </div>
                            </div>
                        </div>

                        <!-- Prescription Upload (Conditional) -->
                        @if($requiresPrescription)
                            <div class="medical-card p-8 border-2 border-dashed border-red-200 bg-red-50/30">
                                <h3 class="font-bold text-xl mb-4 text-red-600 flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Prescription Required
                                </h3>
                                <p class="text-sm text-gray-600 mb-6">One or more items in your cart require a valid medical prescription. Please upload a clear image of your prescription.</p>
                                
                                <input type="file" name="prescription" class="block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-full file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-red-50 file:text-red-700
                                    hover:file:bg-red-100" required>
                            </div>
                        @endif
                    </div>

                    <!-- Order Review -->
                    <div class="lg:col-span-1">
                        <div class="medical-card p-6">
                            <h3 class="font-bold text-xl mb-6">Review Order</h3>
                            
                            <div class="space-y-4 mb-8">
                                @foreach($items as $item)
                                    <div class="flex justify-between items-start gap-4">
                                        <div class="flex-1">
                                            <div class="font-bold text-sm text-[#2c3e50]">{{ $item->medicine->name }}</div>
                                            <div class="text-[10px] text-gray-400">From: {{ $item->pharmacy->name }}</div>
                                        </div>
                                        <div class="text-sm font-bold text-gray-700">x{{ $item->quantity }}</div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="border-t pt-6 space-y-4 mb-8">
                                <div class="flex justify-between text-gray-500">
                                    <span>Subtotal</span>
                                    <span>Rs. {{ number_format(collect($totals)->sum(), 2) }}</span>
                                </div>
                                <div class="flex justify-between text-gray-500">
                                    <span>Delivery Fee</span>
                                    <span class="text-[#00A676]">Rs. 250.00</span>
                                </div>
                                <div class="border-t pt-4 flex justify-between font-bold text-2xl text-[#0066CC]">
                                    <span>Total</span>
                                    <span>Rs. {{ number_format(collect($totals)->sum(), 2) + 250 }}</span>
                                </div>
                            </div>

                            <button type="submit" class="btn-medical w-full text-center block !py-4 text-lg">
                                Confirm Order
                            </button>
                            
                            <p class="text-[10px] text-center text-gray-400 mt-4 px-4">
                                By placing the order, you agree to our Terms of Service and Privacy Policy.
                            </p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
