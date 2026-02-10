<div class="spectrum-animate-in space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="spectrum-Heading spectrum-Heading--sizeXL">{{ __('sales.order_details') }} #{{ $order->id }}</h1>
            <p class="spectrum-Body spectrum-Body--secondary">{{ $order->created_at->format('M d, Y H:i A') }}</p>
        </div>
        <div class="flex gap-2">
            <select wire:model="status" wire:change="updateStatus" class="spectrum-Picker">
                <option value="pending">Pending</option>
                <option value="processing">Processing</option>
                <option value="shipped">Shipped</option>
                <option value="delivered">Delivered</option>
                <option value="cancelled">Cancelled</option>
            </select>
            <a href="{{ route('admin.sales.orders.index') }}" class="spectrum-Button spectrum-Button--outline spectrum-Button--secondary">
                {{ __('sales.back_to_list') }}
            </a>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
            {{ session('message') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Order Info -->
        <div class="spectrum-Card col-span-2 space-y-6">
            <h2 class="spectrum-Heading spectrum-Heading--sizeM border-b pb-2">{{ __('sales.items') }}</h2>
            <table class="spectrum-Table w-full">
                <thead>
                    <tr>
                        <th class="text-left py-2">{{ __('sales.product') }}</th>
                        <th class="text-left py-2">{{ __('sales.price') }}</th>
                        <th class="text-left py-2">{{ __('sales.quantity') }}</th>
                        <th class="text-right py-2">{{ __('sales.subtotal') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr class="border-t">
                            <td class="py-3">
                                <div class="font-medium">{{ $item->product_name }}</div>
                                @if($item->attributes)
                                    <div class="text-sm text-(--spectrum-gray-500)">
                                        @foreach(json_decode($item->attributes, true) as $key => $value)
                                            <span class="mr-2">{{ ucfirst($key) }}: {{ $value }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="py-3">{{ number_format($item->price, 2) }}</td>
                            <td class="py-3">{{ $item->quantity }}</td>
                            <td class="text-right py-3 font-medium">{{ number_format($item->price * $item->quantity, 2) }}</td>
                        </tr>
                    @endforeach
                    <tr class="border-t-2">
                        <td colspan="3" class="text-right py-3 font-bold">{{ __('sales.total') }}</td>
                        <td class="text-right py-3 font-bold text-lg">{{ number_format($order->grand_total, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Customer & Payment Info -->
        <div class="space-y-6">
            <div class="spectrum-Card">
                <h2 class="spectrum-Heading spectrum-Heading--sizeM border-b pb-2 mb-4">{{ __('sales.customer') }}</h2>
                <div class="space-y-2">
                    <p><strong>Name:</strong> {{ $order->user->name ?? 'Guest' }}</p>
                    <p><strong>Email:</strong> {{ $order->user->email ?? '-' }}</p>
                    <p><strong>Phone:</strong> {{ $order->user->phone ?? '-' }}</p>
                </div>
            </div>

            <div class="spectrum-Card">
                <h2 class="spectrum-Heading spectrum-Heading--sizeM border-b pb-2 mb-4">{{ __('sales.shipping_address') }}</h2>
                <p class="whitespace-pre-line">{{ $order->shipping_address }}</p>
            </div>

            <div class="spectrum-Card">
                <h2 class="spectrum-Heading spectrum-Heading--sizeM border-b pb-2 mb-4">{{ __('sales.transaction_history') }}</h2>
                @forelse($order->transactions as $transaction)
                    <div class="mb-3 pb-3 border-b last:border-0 last:pb-0">
                        <div class="flex justify-between">
                            <span class="font-medium text-sm">{{ $transaction->transaction_ref }}</span>
                            <span class="spectrum-Badge spectrum-Badge--sizeS
                                @if($transaction->status == 'paid') spectrum-Badge--positive
                                @elseif($transaction->status == 'failed') spectrum-Badge--negative
                                @else spectrum-Badge--neutral @endif">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </div>
                        <div class="text-sm text-(--spectrum-gray-500) mt-1 flex justify-between">
                            <span>{{ ucfirst($transaction->payment_method) }}</span>
                            <span>{{ number_format($transaction->amount, 2) }}</span>
                        </div>
                        <div class="text-xs text-(--spectrum-gray-400) mt-1">
                            {{ $transaction->created_at->format('M d, H:i') }}
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-(--spectrum-gray-500)">No transactions found.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
