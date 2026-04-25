<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-10">
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Order History</h1>
                    <p class="text-slate-500 font-medium mt-1">View and manage all your past medicine orders.</p>
                </div>
                <a href="/" class="btn-medical">New Order</a>
            </div>

            <div class="medical-card p-0 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-xs font-bold text-slate-400 uppercase tracking-widest bg-slate-50/50">
                                <th class="px-8 py-4">Order ID</th>
                                <th class="px-8 py-4">Pharmacy</th>
                                <th class="px-8 py-4">Items</th>
                                <th class="px-8 py-4">Total</th>
                                <th class="px-8 py-4">Status</th>
                                <th class="px-8 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($orders as $order)
                                <tr class="hover:bg-slate-50/80 transition duration-200">
                                    <td class="px-8 py-6 font-bold text-slate-900">{{ $order->order_number }}</td>
                                    <td class="px-8 py-6">
                                        <div class="font-medium text-slate-700">{{ $order->pharmacy->pharmacy_name }}</div>
                                        <div class="text-xs text-slate-400 font-medium">{{ $order->created_at->format('M d, Y') }}</div>
                                    </td>
                                    <td class="px-8 py-6 text-sm text-slate-500">
                                        {{ $order->items->count() }} Items
                                    </td>
                                    <td class="px-8 py-6 font-black text-slate-900">Rs. {{ number_format($order->grand_total) }}</td>
                                    <td class="px-8 py-6">
                                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                            @if($order->order_status == 'pending') bg-orange-50 text-orange-600 border border-orange-100
                                            @elseif($order->order_status == 'delivered') bg-green-50 text-green-600 border border-green-100
                                            @else bg-blue-50 text-blue-600 border border-blue-100 @endif">
                                            {{ $order->order_status }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6 text-right">
                                        <a href="{{ route('order.show', $order->id) }}" class="btn-medical-outline !px-4 !py-2 text-xs">
                                            Manage Order
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-8 py-20 text-center">
                                        <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                                        </div>
                                        <p class="text-slate-400 font-bold">No orders found yet.</p>
                                        <a href="/" class="text-blue-600 font-bold text-sm mt-2 inline-block">Start Shopping &rarr;</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($orders->hasPages())
                    <div class="px-8 py-6 border-t border-slate-50">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
