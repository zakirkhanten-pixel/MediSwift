<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-[#2c3e50] leading-tight">
            {{ __('Register New Pharmacy') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="medical-card">
                <form action="{{ route('admin.pharmacies.store') }}" method="POST" class="p-8">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Pharmacy Name</label>
                            <input type="text" name="name" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]" placeholder="e.g. Life Care Pharmacy" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Assign Owner (Admin)</label>
                            <select name="user_id" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]" required>
                                <option value="">Select a Pharmacy Admin</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-400 mt-1">Only users with 'pharmacy_admin' role are listed.</p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Address</label>
                        <textarea name="address" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]" rows="2" placeholder="Full physical address..." required></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Phone Number</label>
                            <input type="text" name="phone" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]" placeholder="e.g. +92 300 1234567" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">License Number</label>
                            <input type="text" name="license_number" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]" placeholder="e.g. LIC-998877" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Status</label>
                            <select name="status" class="w-full border-gray-200 rounded-lg focus:ring-[#0066CC] focus:border-[#0066CC]">
                                <option value="active">Active</option>
                                <option value="pending">Pending Verification</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-4">
                        <a href="{{ route('admin.pharmacies.index') }}" class="px-6 py-2 text-gray-500 hover:underline">Cancel</a>
                        <button type="submit" class="btn-medical">Register Pharmacy</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
