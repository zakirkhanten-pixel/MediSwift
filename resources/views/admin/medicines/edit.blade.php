<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-[#2c3e50] leading-tight">
            Edit Medicine: {{ $medicine->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="medical-card p-8">
                <form action="{{ route('admin.medicines.update', $medicine->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Medicine Name</label>
                            <input type="text" name="name" value="{{ $medicine->name }}" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Generic Name</label>
                            <input type="text" name="generic_name" value="{{ $medicine->generic_name }}" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Category</label>
                            <select name="category_id" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $medicine->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Manufacturer</label>
                            <select name="manufacturer_id" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]">
                                @foreach($manufacturers as $man)
                                    <option value="{{ $man->id }}" {{ $medicine->manufacturer_id == $man->id ? 'selected' : '' }}>{{ $man->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Dosage Form</label>
                            <select name="dosage_form" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]">
                                @foreach(['tablet', 'capsule', 'syrup', 'injection', 'cream', 'drops'] as $form)
                                    <option value="{{ $form }}" {{ $medicine->dosage_form == $form ? 'selected' : '' }}>{{ ucfirst($form) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Strength</label>
                            <input type="text" name="strength" value="{{ $medicine->strength }}" placeholder="e.g. 500mg" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Pack Size</label>
                            <input type="text" name="pack_size" value="{{ $medicine->pack_size }}" placeholder="e.g. 10s" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">SKU / Unique Code</label>
                            <input type="text" name="sku" value="{{ $medicine->sku }}" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]">
                        </div>
                    </div>

                    <div class="mb-8">
                        <label class="block text-gray-700 font-bold mb-2">Change Image</label>
                        @if($medicine->image)
                            <div class="mb-4">
                                <p class="text-xs text-gray-400 mb-2">Current Image:</p>
                                <img src="{{ $medicine->image }}" class="w-24 h-24 object-contain border rounded-xl">
                            </div>
                        @endif
                        <div class="border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center hover:border-[#0066CC] transition cursor-pointer" onclick="document.getElementById('img-input').click()">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-sm text-gray-500">Click to replace medicine photo</p>
                            <input type="file" id="img-input" name="image" class="hidden">
                        </div>
                    </div>

                    <div class="flex items-center gap-4 mb-8">
                        <input type="checkbox" name="requires_prescription" value="1" {{ $medicine->requires_prescription ? 'checked' : '' }} class="rounded text-[#0066CC] focus:ring-[#0066CC]">
                        <label class="text-gray-700 font-bold">Requires Prescription?</label>
                    </div>

                    <div class="mb-8">
                        <label class="block text-gray-700 font-bold mb-2">Status</label>
                        <select name="status" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]">
                            <option value="active" {{ $medicine->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="discontinued" {{ $medicine->status == 'discontinued' ? 'selected' : '' }}>Discontinued</option>
                            <option value="banned" {{ $medicine->status == 'banned' ? 'selected' : '' }}>Banned</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-4">
                        <a href="{{ route('admin.medicines.index') }}" class="px-6 py-3 rounded-xl text-gray-500 font-bold hover:bg-gray-100 transition">Cancel</a>
                        <button type="submit" class="btn-medical !rounded-xl !px-10">Update Medicine</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
