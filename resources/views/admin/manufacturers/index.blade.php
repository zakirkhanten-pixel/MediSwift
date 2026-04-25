<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-[#2c3e50] leading-tight">
                {{ __('Manufacturer Management') }}
            </h2>
            <a href="{{ route('admin.manufacturers.create') }}" class="btn-medical">
                + Add New Manufacturer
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
                                <th class="p-4 font-bold text-gray-600">ID</th>
                                <th class="p-4 font-bold text-gray-600">Name</th>
                                <th class="p-4 font-bold text-gray-600">Country</th>
                                <th class="p-4 font-bold text-gray-600">Status</th>
                                <th class="p-4 font-bold text-gray-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($manufacturers as $manufacturer)
                                <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                                    <td class="p-4">#{{ $manufacturer->id }}</td>
                                    <td class="p-4 font-medium">{{ $manufacturer->name }}</td>
                                    <td class="p-4 text-gray-500">{{ $manufacturer->country ?? 'N/A' }}</td>
                                    <td class="p-4">
                                        <span class="{{ $manufacturer->status === 'active' ? 'badge-in-stock' : 'badge-out-stock' }}">
                                            {{ ucfirst($manufacturer->status) }}
                                        </span>
                                    </td>
                                    <td class="p-4">
                                        <div class="flex gap-2">
                                            <a href="{{ route('admin.manufacturers.edit', $manufacturer) }}" class="text-blue-600 hover:underline">Edit</a>
                                            <form action="{{ route('admin.manufacturers.destroy', $manufacturer) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-12 text-center text-gray-400">
                                        No manufacturers found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-6">
                        {{ $manufacturers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
