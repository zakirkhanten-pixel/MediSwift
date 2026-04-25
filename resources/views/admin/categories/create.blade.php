<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-[#2c3e50] leading-tight">
            {{ __('Create New Category') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="medical-card">
                <form action="{{ route('admin.categories.store') }}" method="POST" class="p-8">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Category Name</label>
                        <input type="text" name="name" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]" placeholder="e.g. Antibiotics" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Parent Category (Optional)</label>
                        <select name="parent_id" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]">
                            <option value="">None</option>
                            @foreach($parents as $parent)
                                <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Description</label>
                        <textarea name="description" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]" rows="4" placeholder="Brief description..."></textarea>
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
                        <a href="{{ route('admin.categories.index') }}" class="px-6 py-2 text-gray-500 hover:underline">Cancel</a>
                        <button type="submit" class="btn-medical">Create Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
