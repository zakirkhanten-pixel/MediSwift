<x-app-layout>
    <div class="min-h-screen bg-[#f8fafc] py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumbs -->
            <nav class="flex mb-8 text-sm text-gray-500 font-medium" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2">
                    <li><a href="/" class="hover:text-[#0066CC] transition">Home</a></li>
                    <li><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg></li>
                    <li><a href="#" class="hover:text-[#0066CC] transition">{{ $medicine->category->name }}</a></li>
                    <li><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg></li>
                    <li class="text-gray-900">{{ $medicine->name }}</li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <!-- Product Image Section (Sticky) -->
                <div class="lg:col-span-5">
                    <div class="sticky top-24">
                        <div class="premium-card p-12 bg-white rounded-[2rem] shadow-xl shadow-blue-900/5 relative overflow-hidden group">
                            <div class="absolute top-6 left-6 bg-[#0066CC] text-white text-[10px] font-black uppercase tracking-widest px-4 py-2 rounded-full z-10">
                                {{ $medicine->category->name }}
                            </div>
                            
                            @php
                                $imagePath = $medicine->image;
                                if ($imagePath && !str_starts_with($imagePath, 'http')) {
                                    $imagePath = asset('storage/' . $imagePath);
                                }
                                $imagePath = $imagePath ?? 'https://via.placeholder.com/600x600?text=Medicine+Image';
                            @endphp
                            
                            <div class="aspect-square flex items-center justify-center transform group-hover:scale-105 transition-transform duration-700">
                                <img src="{{ $imagePath }}" alt="{{ $medicine->name }}" class="max-w-full max-h-full object-contain drop-shadow-2xl">
                            </div>

                            <div class="mt-12 grid grid-cols-3 gap-4">
                                <div class="bg-gray-50 rounded-2xl p-4 text-center border border-gray-100">
                                    <div class="text-[10px] text-gray-400 font-bold uppercase mb-1">Type</div>
                                    <div class="font-black text-[#2c3e50]">{{ $medicine->dosage_form ?? 'Tablet' }}</div>
                                </div>
                                <div class="bg-gray-50 rounded-2xl p-4 text-center border border-gray-100">
                                    <div class="text-[10px] text-gray-400 font-bold uppercase mb-1">Potency</div>
                                    <div class="font-black text-[#2c3e50]">{{ $medicine->strength ?? 'N/A' }}</div>
                                </div>
                                <div class="bg-gray-50 rounded-2xl p-4 text-center border border-gray-100">
                                    <div class="text-[10px] text-gray-400 font-bold uppercase mb-1">Pack</div>
                                    <div class="font-black text-[#2c3e50]">{{ $medicine->pack_size ?? '10s' }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Trust Badges -->
                        <div class="mt-8 grid grid-cols-2 gap-4">
                            <div class="flex items-center gap-3 p-4 bg-blue-50/50 rounded-2xl border border-blue-100/50">
                                <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-[#0066CC]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04c0 4.833 1.807 9.356 5.015 12.868A11.952 11.952 0 0012 21.48a11.952 11.952 0 003.603-2.628c3.208-3.512 5.015-8.135 5.015-12.868z" /></svg>
                                </div>
                                <span class="text-xs font-bold text-[#0066CC]">DRAP Approved</span>
                            </div>
                            <div class="flex items-center gap-3 p-4 bg-green-50/50 rounded-2xl border border-green-100/50">
                                <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-[#00A676]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                </div>
                                <span class="text-xs font-bold text-[#00A676]">Instant Delivery</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Info Section -->
                <div class="lg:col-span-7">
                    <div class="bg-white rounded-[2.5rem] p-8 lg:p-12 shadow-sm border border-gray-100">
                        <div class="mb-8">
                            <h4 class="text-[#0066CC] font-black tracking-widest text-xs uppercase mb-4">{{ $medicine->manufacturer->name }}</h4>
                            <h1 class="text-5xl font-black text-[#2c3e50] mb-4 leading-tight">{{ $medicine->name }}</h1>
                            <p class="text-xl text-gray-400 font-medium italic">{{ $medicine->generic_name }}</p>
                        </div>

                        <div class="flex items-center gap-6 mb-12">
                            <div class="flex items-baseline gap-2">
                                <span class="text-2xl text-gray-400 font-normal">Rs.</span>
                                <span class="text-5xl font-black text-[#2c3e50]">
                                    @if($availability->count() > 0)
                                        {{ number_format($availability->min('price'), 2) }}
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                            @if($medicine->requires_prescription)
                                <div class="bg-red-50 text-red-600 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-wider flex items-center gap-2 border border-red-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    Prescription Required
                                </div>
                            @endif
                        </div>

                        <!-- Pharmacy Selection -->
                        <div class="mb-12">
                            <h3 class="font-black text-lg text-[#2c3e50] mb-6 flex items-center gap-3">
                                <span>Choose Pharmacy</span>
                                <span class="h-[2px] flex-1 bg-gray-50"></span>
                            </h3>
                            
                            <div class="space-y-4 max-h-80 overflow-y-auto pr-2 custom-scrollbar">
                                @forelse($availability as $index => $stock)
                                    <label class="relative block cursor-pointer group">
                                        <input type="radio" name="pharmacy_id_select" value="{{ $stock->pharmacy_id }}" 
                                               class="peer absolute opacity-0" 
                                               {{ $index === 0 ? 'checked' : '' }}
                                               onchange="document.getElementById('selected-pharmacy').value = this.value; document.getElementById('max-stock').innerText = '{{ $stock->stock_quantity }}';">
                                        <div class="p-6 bg-gray-50 border-2 border-transparent rounded-[1.5rem] peer-checked:bg-blue-50 peer-checked:border-[#0066CC] peer-checked:shadow-lg peer-checked:shadow-blue-900/5 transition-all duration-300">
                                            <div class="flex justify-between items-center">
                                                <div class="flex items-center gap-4">
                                                    <div class="w-12 h-12 bg-white rounded-xl shadow-sm flex items-center justify-center text-[#00A676]">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                                    </div>
                                                    <div>
                                                        <div class="font-black text-[#2c3e50]">{{ $stock->pharmacy->name }}</div>
                                                        <div class="text-xs text-gray-400 font-medium">{{ $stock->pharmacy->address }}</div>
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <div class="text-xl font-black text-[#2c3e50]">Rs. {{ number_format($stock->price, 2) }}</div>
                                                    <div class="text-[10px] font-black uppercase text-[#00A676] tracking-tighter">{{ $stock->stock_quantity }} Available</div>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                @empty
                                    <div class="p-12 text-center bg-gray-50 rounded-3xl border border-dashed border-gray-200">
                                        <p class="text-gray-400 font-bold">Currently unavailable in all pharmacies.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Purchase Controls -->
                        @if($availability->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100 flex items-center justify-between">
                                    <div class="text-sm font-bold text-gray-400 uppercase">Quantity</div>
                                    <div class="flex items-center gap-6">
                                        <button type="button" onclick="const q = document.getElementById('qty-input'); if(q.value > 1) q.value--;" class="w-12 h-12 flex items-center justify-center bg-white rounded-xl shadow-md hover:bg-gray-100 transition active:scale-95">-</button>
                                        <input type="number" id="qty-input" name="quantity" value="1" min="1" class="w-12 text-center bg-transparent border-none focus:ring-0 font-black text-2xl text-[#2c3e50]">
                                        <button type="button" onclick="const q = document.getElementById('qty-input'); q.value++;" class="w-12 h-12 flex items-center justify-center bg-white rounded-xl shadow-md hover:bg-gray-100 transition active:scale-95">+</button>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-4">
                                    <form action="{{ route('cart.add') }}" method="POST" id="add-to-cart-form">
                                        @csrf
                                        <input type="hidden" name="medicine_id" value="{{ $medicine->id }}">
                                        <input type="hidden" name="pharmacy_id" id="selected-pharmacy" value="{{ $availability->first()->pharmacy_id }}">
                                        <input type="hidden" name="quantity" id="final-quantity" value="1">
                                        <button type="submit" 
                                                onclick="document.getElementById('final-quantity').value = document.getElementById('qty-input').value;"
                                                class="w-full h-full bg-[#0066CC] text-white font-black text-lg py-6 rounded-2xl hover:bg-blue-700 hover:shadow-2xl hover:shadow-blue-900/20 transition-all duration-300 flex items-center justify-center gap-4 group">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transform group-hover:-translate-y-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                            ADD TO CART
                                        </button>
                                    </form>

                                    <button onclick="document.getElementById('quick-order-modal').classList.remove('hidden')" class="w-full h-full bg-[#2c3e50] text-white font-black text-lg py-6 rounded-2xl hover:bg-black hover:shadow-2xl hover:shadow-blue-900/20 transition-all duration-300 flex items-center justify-center gap-4 group">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                        QUICK ORDER NOW
                                    </button>
                                </div>
                            </div>
                        @endif

                        <!-- Quick Order Modal -->
                        <div id="quick-order-modal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
                            <div class="bg-white rounded-[2.5rem] p-8 lg:p-12 max-w-xl w-full shadow-2xl relative animate-in fade-in zoom-in duration-300">
                                <button onclick="document.getElementById('quick-order-modal').classList.add('hidden')" class="absolute top-8 right-8 text-gray-400 hover:text-black">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                                
                                <h2 class="text-3xl font-black text-[#2c3e50] mb-2">Quick Checkout</h2>
                                <p class="text-gray-400 mb-8 font-medium">Please provide your details to place the order instantly.</p>
                                
                                <form action="{{ route('order.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                                    @csrf
                                    <input type="hidden" name="quick_order" value="1">
                                    <input type="hidden" name="medicine_id" value="{{ $medicine->id }}">
                                    <input type="hidden" name="pharmacy_id" id="quick-pharmacy-id" value="{{ $availability->first()->pharmacy_id }}">
                                    <input type="hidden" name="quantity" id="quick-quantity" value="1">

                                    <div class="grid grid-cols-1 gap-6">
                                        <div>
                                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Delivery Address</label>
                                            <textarea name="address" required class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-[#0066CC] text-gray-700 font-medium" rows="3" placeholder="Enter your full street address"></textarea>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Phone Number</label>
                                            <input type="text" name="phone" required class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-[#0066CC] text-gray-700 font-bold text-lg" placeholder="e.g. 0300-1234567">
                                        </div>
                                        @if($medicine->requires_prescription)
                                            <div>
                                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Upload Prescription</label>
                                                <input type="file" name="prescription" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:text-sm file:font-black file:bg-red-50 file:text-red-700 hover:file:bg-red-100 transition">
                                            </div>
                                        @endif
                                    </div>

                                    <button type="submit" 
                                            onclick="document.getElementById('quick-quantity').value = document.getElementById('qty-input').value; document.getElementById('quick-pharmacy-id').value = document.getElementById('selected-pharmacy').value;"
                                            class="w-full bg-[#00A676] text-white font-black text-xl py-6 rounded-2xl hover:bg-green-700 shadow-xl shadow-green-900/10 transition active:scale-95">
                                        CONFIRM ORDER (Rs. <span id="modal-total">{{ number_format($availability->first()->price, 2) }}</span>)
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Description & Details -->
                        <div class="mt-16 space-y-12">
                            <div>
                                <h3 class="font-black text-lg text-[#2c3e50] mb-4 uppercase tracking-widest">Product Description</h3>
                                <p class="text-gray-500 leading-relaxed text-lg">
                                    {{ $medicine->description ?? 'No detailed description available for this medicine. Please consult with your doctor or pharmacist before use.' }}
                                </p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="p-6 bg-gray-50 rounded-3xl border border-gray-100">
                                    <h4 class="font-black text-xs text-gray-400 uppercase mb-4 tracking-widest">Usage Instructions</h4>
                                    <p class="text-sm text-gray-600 font-medium">Use as directed by your physician. Do not exceed the recommended dose.</p>
                                </div>
                                <div class="p-6 bg-gray-50 rounded-3xl border border-gray-100">
                                    <h4 class="font-black text-xs text-gray-400 uppercase mb-4 tracking-widest">Storage</h4>
                                    <p class="text-sm text-gray-600 font-medium">Store in a cool, dry place below 30°C. Keep away from direct sunlight and moisture.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        .premium-card { background: linear-gradient(145deg, #ffffff, #f1f5f9); }
    </style>
</x-app-layout>
