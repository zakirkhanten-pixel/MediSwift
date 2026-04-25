<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-[#2c3e50] leading-tight">
                {{ __('Pharmacy Registry') }}
            </h2>
            <a href="{{ route('admin.pharmacies.create') }}" class="btn-medical">
                + Register New Pharmacy
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin.partials.subnav')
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
                                <th class="p-4 font-bold text-gray-600">Pharmacy Name</th>
                                <th class="p-4 font-bold text-gray-600">Owner</th>
                                <th class="p-4 font-bold text-gray-600">License</th>
                                <th class="p-4 font-bold text-gray-600">Status</th>
                                <th class="p-4 font-bold text-gray-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pharmacies as $pharmacy)
                                <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                                    <td class="p-4">
                                        <div class="font-medium text-[#0066CC]">{{ $pharmacy->name }}</div>
                                        <div class="text-xs text-gray-400">{{ $pharmacy->address }}</div>
                                    </td>
                                    <td class="p-4 text-sm">{{ $pharmacy->owner->name }}</td>
                                    <td class="p-4 text-sm font-mono text-gray-500">{{ $pharmacy->license_number }}</td>
                                    <td class="p-4">
                                        <span class="px-2 py-1 rounded text-xs {{ $pharmacy->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                            {{ ucfirst($pharmacy->status) }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-sm">
                                        <div class="flex gap-3">
                                            <a href="{{ route('admin.pharmacies.edit', $pharmacy) }}" class="text-blue-600">Edit</a>
                                            <a href="#" class="text-gray-400">Settings</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-12 text-center text-gray-400">
                                        No pharmacies registered yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-6">
                        {{ $pharmacies->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
