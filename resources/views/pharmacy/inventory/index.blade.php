<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-[#2c3e50] leading-tight">
                {{ $pharmacy->name }} - Inventory Management
            </h2>
            <button onclick="document.getElementById('add-inventory-modal').classList.toggle('hidden')" class="btn-medical">
                + Update Stock
            </button>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Summary Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="medical-card p-6 border-l-4 border-[#0066CC]">
                    <p class="text-sm text-gray-500 uppercase tracking-wider">Total Products</p>
                    <h3 class="text-3xl font-bold mt-1">{{ $inventory->total() }}</h3>
                </div>
                <div class="medical-card p-6 border-l-4 border-[#00A676]">
                    <p class="text-sm text-gray-500 uppercase tracking-wider">Active Listings</p>
                    <h3 class="text-3xl font-bold mt-1">{{ $inventory->where('status', 'active')->count() }}</h3>
                </div>
                <div class="medical-card p-6 border-l-4 border-red-500">
                    <p class="text-sm text-gray-500 uppercase tracking-wider">Out of Stock</p>
                    <h3 class="text-3xl font-bold mt-1">{{ $inventory->where('stock_quantity', 0)->count() }}</h3>
                </div>
            </div>

            <!-- Inventory List -->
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
                                <th class="p-4 font-bold text-gray-600">Medicine</th>
                                <th class="p-4 font-bold text-gray-600">Batch #</th>
                                <th class="p-4 font-bold text-gray-600">Quantity</th>
                                <th class="p-4 font-bold text-gray-600">Unit Price</th>
                                <th class="p-4 font-bold text-gray-600">Expiry</th>
                                <th class="p-4 font-bold text-gray-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inventory as $item)
                                <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                                    <td class="p-4">
                                        <div class="font-medium">{{ $item->medicine->name }}</div>
                                        <div class="text-xs text-gray-400">{{ $item->medicine->generic_name }}</div>
                                    </td>
                                    <td class="p-4 text-sm font-mono text-gray-500">{{ $item->batch_number ?? 'N/A' }}</td>
                                    <td class="p-4">
                                        <span class="{{ $item->stock_quantity > 10 ? 'text-green-600' : 'text-red-600' }} font-bold">
                                            {{ $item->stock_quantity }}
                                        </span>
                                    </td>
                                    <td class="p-4 font-medium">Rs. {{ number_format($item->unit_price, 2) }}</td>
                                    <td class="p-4 text-sm {{ \Carbon\Carbon::parse($item->expiry_date)->isPast() ? 'text-red-500 font-bold' : '' }}">
                                        {{ $item->expiry_date ? \Carbon\Carbon::parse($item->expiry_date)->format('M d, Y') : 'N/A' }}
                                    </td>
                                    <td class="p-4">
                                        <form action="{{ route('pharmacy.inventory.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Remove this item?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:underline">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-12 text-center text-gray-400">
                                        No items in inventory. Update stock to get started.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-6">
                        {{ $inventory->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Update Modal -->
    <div id="add-inventory-modal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[60] flex items-center justify-center hidden">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-xl overflow-hidden">
            <div class="p-6 border-b flex justify-between items-center bg-[#0066CC] text-white">
                <h3 class="font-bold text-xl">Update Inventory Stock</h3>
                <button onclick="document.getElementById('add-inventory-modal').classList.add('hidden')" class="text-2xl">&times;</button>
            </div>
            <form action="{{ route('pharmacy.inventory.store') }}" method="POST" class="p-8">
                @csrf
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Select Medicine (Master DB)</label>
                    <select name="medicine_id" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]" required>
                        @foreach($medicines as $med)
                            <option value="{{ $med->id }}">{{ $med->name }} ({{ $med->strength }}) - {{ $med->manufacturer->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Quantity</label>
                        <input type="number" name="stock_quantity" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]" required min="0">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Unit Price (Rs.)</label>
                        <input type="number" step="0.01" name="unit_price" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]" required min="0">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Batch #</label>
                        <input type="text" name="batch_number" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]" placeholder="Optional">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Expiry Date</label>
                        <input type="date" name="expiry_date" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]">
                    </div>
                </div>

                <div class="flex justify-end gap-4">
                    <button type="button" onclick="document.getElementById('add-inventory-modal').classList.add('hidden')" class="px-6 py-2 text-gray-500">Cancel</button>
                    <button type="submit" class="btn-medical">Update Inventory</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
