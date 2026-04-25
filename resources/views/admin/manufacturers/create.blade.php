<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-[#2c3e50] leading-tight">
            {{ __('Create New Manufacturer') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="medical-card">
                <form action="{{ route('admin.manufacturers.store') }}" method="POST" class="p-8">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Manufacturer Name</label>
                        <input type="text" name="name" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]" placeholder="e.g. GSK, Pfizer" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Country</label>
                        <input type="text" name="country" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]" placeholder="e.g. Pakistan, USA">
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Website</label>
                        <input type="url" name="website" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]" placeholder="https://example.com">
                    </div>

                    <div class="mb-8">
                        <label class="block text-gray-700 font-bold mb-2">Status</label>
                        <div class="flex gap-4 mt-2">
                            <label class="inline-flex items-center">
                                <input type="radio" name="status" value="active" checked class="text-[#0066CC] focus:ring-[#0066CC]">
                                <span class="ml-2">Active</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" name="status" value="inactive" class="text-[#0066CC] focus:ring-[#0066CC]">
                                <span class="ml-2">Inactive</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end gap-4">
                        <a href="{{ route('admin.manufacturers.index') }}" class="px-6 py-2 text-gray-500 hover:underline">Cancel</a>
                        <button type="submit" class="btn-medical">Create Manufacturer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
