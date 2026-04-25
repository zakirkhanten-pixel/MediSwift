<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-[#2c3e50] leading-tight">
            {{ __('Global Order Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="medical-card overflow-hidden">
                <div class="p-8">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-100">
                                    <th class="p-4 font-bold text-gray-600">Order #</th>
                                    <th class="p-4 font-bold text-gray-600">Customer</th>
                                    <th class="p-4 font-bold text-gray-600">Pharmacy</th>
                                    <th class="p-4 font-bold text-gray-600">Amount</th>
                                    <th class="p-4 font-bold text-gray-600">Status</th>
                                    <th class="p-4 font-bold text-gray-600">Date</th>
                                    <th class="p-4 font-bold text-gray-600 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                                        <td class="p-4 font-mono text-sm font-bold text-gray-700">{{ $order->order_number }}</td>
                                        <td class="p-4">
                                            <div class="font-medium">{{ $order->customer->name }}</div>
                                            <div class="text-xs text-gray-400">{{ $order->customer->email }}</div>
                                        </td>
                                        <td class="p-4">
                                            <div class="text-sm font-semibold">{{ $order->pharmacy->name }}</div>
                                            <div class="text-[10px] text-gray-400">{{ $order->pharmacy->city }}</div>
                                        </td>
                                        <td class="p-4">
                                            <div class="font-black text-[#0066CC]">Rs. {{ number_format($order->grand_total, 2) }}</div>
                                        </td>
                                        <td class="p-4">
                                            @php
                                                $statusColors = [
                                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                                    'accepted' => 'bg-blue-100 text-blue-700',
                                                    'processing' => 'bg-indigo-100 text-indigo-700',
                                                    'dispatched' => 'bg-purple-100 text-purple-700',
                                                    'delivered' => 'bg-green-100 text-green-700',
                                                    'cancelled' => 'bg-red-100 text-red-700',
                                                    'rejected' => 'bg-gray-100 text-gray-700',
                                                ];
                                            @endphp
                                            <span class="px-2 py-1 rounded text-[10px] font-bold uppercase {{ $statusColors[$order->order_status] ?? 'bg-gray-100' }}">
                                                {{ str_replace('_', ' ', $order->order_status) }}
                                            </span>
                                        </td>
                                        <td class="p-4 text-xs text-gray-400">
                                            {{ $order->created_at->format('M d, Y') }}<br>
                                            {{ $order->created_at->format('H:i') }}
                                        </td>
                                        <td class="p-4 text-center">
                                            <div class="flex justify-center gap-2">
                                                <a href="{{ route('admin.orders.show', $order->id) }}" class="p-2 bg-blue-50 text-[#0066CC] rounded-lg hover:bg-blue-100 transition">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </a>
                                                <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this order record?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="p-12 text-center text-gray-400">
                                            <div class="flex flex-col items-center gap-4">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                </svg>
                                                No orders found in the system.
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-8">
                        {{ $orders->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
