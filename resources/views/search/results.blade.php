<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-10">
                <h1 class="text-3xl font-extrabold text-slate-900">Search Results</h1>
                @if($query)<p class="text-slate-500 mt-1">Showing results for "<span class="text-blue-600 font-bold">{{ $query }}</span>"</p>@endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($medicines as $medicine)
                    @php
                        $imagePath = $medicine->image;
                        if ($imagePath && !str_starts_with($imagePath, 'http')) {
                            $imagePath = asset('storage/' . $imagePath);
                        }
                        $imagePath = $imagePath ?? 'https://via.placeholder.com/400x400/eef5ff/0066FF?text=' . urlencode($medicine->name);
                        $inventory = \App\Models\PharmacyInventory::where('medicine_id', $medicine->id)->where('stock_quantity', '>', 0)->first();
                        $price = $inventory ? $inventory->price : null;
                    @endphp
                    <div class="product-card group flex flex-col">
                        <div class="product-image-container mb-4 relative">
                            <img src="{{ $imagePath }}" alt="{{ $medicine->name }}">
                            @if($medicine->requires_prescription)
                                <div class="absolute top-3 left-3">
                                    <span class="bg-red-500 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase">Rx</span>
                                </div>
                            @endif
                            <div class="absolute top-3 right-3">
                                <span class="bg-white/80 backdrop-blur-md px-3 py-1 rounded-full text-[10px] font-bold text-blue-600 border border-white/50">
                                    {{ strtoupper($medicine->dosage_form) }}
                                </span>
                            </div>
                        </div>
                        <div class="px-2 flex flex-col flex-1">
                            <div class="text-[10px] text-blue-500 font-bold uppercase tracking-wider mb-1">{{ $medicine->category->name }}</div>
                            <h3 class="font-bold text-lg text-slate-800 group-hover:text-blue-600 transition line-clamp-1">{{ $medicine->name }}</h3>
                            <p class="text-slate-400 text-xs mb-3 line-clamp-1">{{ $medicine->generic_name }} • {{ $medicine->strength }}</p>

                            <div class="mt-auto">
                                @if($price)
                                    <div class="font-black text-xl text-slate-900 mb-3">Rs. {{ number_format($price) }}</div>
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="medicine_id" value="{{ $medicine->id }}">
                                        <input type="hidden" name="pharmacy_id" value="{{ $inventory->pharmacy_id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="w-full py-3 bg-slate-50 text-slate-900 rounded-2xl font-bold flex items-center justify-center gap-2 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300 text-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                            Add to Cart
                                        </button>
                                    </form>
                                @else
                                    <div class="text-sm text-slate-400 font-bold mb-3">Currently Unavailable</div>
                                    <a href="{{ route('medicines.show', $medicine->id) }}" class="w-full py-3 bg-slate-50 text-slate-600 rounded-2xl font-bold flex items-center justify-center gap-2 text-sm hover:bg-slate-100 transition">
                                        View Details
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center medical-card p-12">
                        <div class="w-20 h-20 bg-slate-50 rounded-3xl flex items-center justify-center mx-auto mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-400">No medicines found</h3>
                        <p class="text-slate-400 mt-2">Try searching for "Panadol" or "Paracetamol".</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">{{ $medicines->appends(['q' => $query])->links() }}</div>
        </div>
    </div>
</x-app-layout>
