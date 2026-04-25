<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-[#2c3e50] leading-tight">
            {{ $pharmacy->name }} - Incoming Orders
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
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
                                <th class="p-4 font-bold text-gray-600">Order #</th>
                                <th class="p-4 font-bold text-gray-600">Customer</th>
                                <th class="p-4 font-bold text-gray-600">Amount</th>
                                <th class="p-4 font-bold text-gray-600">Status</th>
                                <th class="p-4 font-bold text-gray-600">Date</th>
                                <th class="p-4 font-bold text-gray-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                                    <td class="p-4 font-mono text-sm">{{ $order->order_number }}</td>
                                    <td class="p-4">
                                        <div class="font-medium">{{ $order->customer->name }}</div>
                                        <div class="text-xs text-gray-400">{{ $order->customer->phone }}</div>
                                    </td>
                                    <td class="p-4 font-bold text-[#0066CC]">Rs. {{ number_format($order->total_amount, 2) }}</td>
                                    <td class="p-4">
                                        @php
                                            $statusColors = [
                                                'pending' => 'bg-yellow-100 text-yellow-700',
                                                'accepted' => 'bg-blue-100 text-blue-700',
                                                'dispatched' => 'bg-purple-100 text-purple-700',
                                                'delivered' => 'bg-green-100 text-green-700',
                                                'cancelled' => 'bg-red-100 text-red-700',
                                                'rejected' => 'bg-gray-100 text-gray-700',
                                            ];
                                        @endphp
                                        <span class="px-2 py-1 rounded text-[10px] font-bold uppercase {{ $statusColors[$order->order_status] ?? 'bg-gray-100' }}">
                                            {{ $order->order_status }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-sm text-gray-400">
                                        {{ $order->created_at->format('M d, H:i') }}
                                    </td>
                                    <td class="p-4 text-sm">
                                        <a href="{{ route('pharmacy.orders.show', $order->id) }}" class="text-[#0066CC] font-bold hover:underline">Manage</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-12 text-center text-gray-400">
                                        No orders received yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-6">
                        {{ $orders->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
