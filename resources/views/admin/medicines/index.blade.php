<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-[#2c3e50] leading-tight">
            {{ __('Medicine Master Database') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin.partials.subnav')
            
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-800">Master Medicine Database</h3>
                <a href="{{ route('admin.medicines.create') }}" class="btn-medical !rounded-xl text-sm">Add New Medicine</a>
            </div>

            <div class="medical-card overflow-hidden">
                <div class="p-6">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="p-4 font-bold text-gray-600">SKU</th>
                                <th class="p-4 font-bold text-gray-600">Name</th>
                                <th class="p-4 font-bold text-gray-600">Category</th>
                                <th class="p-4 font-bold text-gray-600">Manufacturer</th>
                                <th class="p-4 font-bold text-gray-600">Status</th>
                                <th class="p-4 font-bold text-gray-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($medicines as $medicine)
                                <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                                    <td class="p-4 text-xs font-mono text-gray-400">{{ $medicine->sku }}</td>
                                    <td class="p-4">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-xl bg-gray-50 overflow-hidden border border-gray-100 flex-shrink-0">
                                                @php
                                                    $imagePath = $medicine->image;
                                                    if ($imagePath && !str_starts_with($imagePath, 'http')) {
                                                        $imagePath = asset('storage/' . $imagePath);
                                                    }
                                                    $imagePath = $imagePath ?? 'https://via.placeholder.com/100';
                                                @endphp
                                                <img src="{{ $imagePath }}" class="w-full h-full object-contain">
                                            </div>
                                            <div>
                                                <div class="font-bold text-[#2c3e50]">{{ $medicine->name }}</div>
                                                <div class="text-[10px] text-gray-400 font-medium italic">{{ $medicine->generic_name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-4 text-sm font-medium text-gray-600">{{ $medicine->category->name }}</td>
                                    <td class="p-4 text-xs text-gray-400">{{ $medicine->manufacturer->name }}</td>
                                    <td class="p-4">
                                        <span class="px-2 py-1 rounded text-[10px] font-bold uppercase {{ $medicine->status === 'active' ? 'bg-[#00A676]/10 text-[#00A676]' : 'bg-red-100 text-red-700' }}">
                                            {{ $medicine->status }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-sm">
                                        <div class="flex gap-4">
                                            <a href="{{ route('admin.medicines.edit', $medicine) }}" class="text-[#0066CC] hover:underline font-bold">Edit</a>
                                            <a href="{{ route('medicines.show', $medicine->id) }}" class="text-gray-400 hover:text-gray-600 transition" target="_blank">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-12 text-center text-gray-400">
                                        No medicines found in master database.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-6">
                        {{ $medicines->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
