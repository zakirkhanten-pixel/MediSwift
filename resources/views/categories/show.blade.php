<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-[#2c3e50] leading-tight">
                {{ $category->name }}
            </h2>
            <p class="text-sm text-gray-500">Browsing all medicines in this category</p>
        </div>
    </x-slot>

    <div class="py-12 bg-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @forelse($medicines as $medicine)
                    <div class="product-card flex flex-col h-full group">
                        <div class="product-image-container">
                        @php
                            $imagePath = $medicine->image;
                            if ($imagePath && !str_starts_with($imagePath, 'http')) {
                                $imagePath = asset('storage/' . $imagePath);
                            }
                            $imagePath = $imagePath ?? 'https://via.placeholder.com/400x400.png?text=' . urlencode($medicine->name);
                        @endphp
                        <img src="{{ $imagePath }}" alt="{{ $medicine->name }}">
                        <div class="absolute top-4 left-4">
                            @if($medicine->requires_prescription)
                                <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded-full uppercase shadow-sm">
                                    Rx Only
                                </span>
                            @endif
                        </div>
                        </div>
                        
                        <div class="p-6 flex flex-col flex-1">
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-[10px] font-bold text-[#0066CC] uppercase tracking-wider">
                                    {{ $medicine->manufacturer->name }}
                                </span>
                                <span class="text-[10px] text-gray-400 font-medium">
                                    {{ $medicine->dosage_form }} • {{ $medicine->strength }}
                                </span>
                            </div>
                            
                            <h3 class="text-lg font-bold mb-1 group-hover:text-[#0066CC] transition line-clamp-1">{{ $medicine->name }}</h3>
                            <p class="text-xs text-gray-500 mb-6 line-clamp-2">{{ $medicine->generic_name }}</p>
                            
                            <div class="mt-auto flex justify-between items-center">
                                <div class="price-tag text-lg">Rs. {{ number_format(rand(100, 2500)) }}</div>
                                <a href="{{ route('medicines.show', $medicine->id) }}" class="bg-blue-50 text-[#0066CC] p-2 rounded-lg hover:bg-[#0066CC] hover:text-white transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-32 text-center text-gray-400">
                        <div class="mb-6 opacity-20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold mb-2">No medicines found</h3>
                        <p>We're still updating the inventory for this category.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-16">
                {{ $medicines->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
