<div class="spectrum-animate-in">
    <!-- Page Header -->
    <div class="spectrum-PageHeader">
        <div>
            <h1 class="spectrum-Heading spectrum-Heading--sizeXL">{{ __('sales.orders') }}</h1>
            <p class="spectrum-Body spectrum-Body--secondary mt-1">{{ __('sales.manage_orders') }}</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="flex gap-4 mb-4">
        <div class="spectrum-Textfield w-64">
            <input type="text" wire:model.live="search" class="spectrum-Textfield-input" placeholder="Search Order ID or Customer...">
        </div>
        <div class="w-48">
            <select wire:model.live="statusFilter" class="spectrum-Picker">
                <option value="">All Statuses</option>
                <option value="pending">Pending</option>
                <option value="processing">Processing</option>
                <option value="shipped">Shipped</option>
                <option value="delivered">Delivered</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>
    </div>

    <!-- Table Card -->
    <div class="spectrum-Card">
        <table class="spectrum-Table">
            <thead class="spectrum-Table-head">
                <tr>
                    <th class="spectrum-Table-headCell">{{ __('sales.id') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('sales.customer') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('sales.merchant') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('sales.total') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('sales.status') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('sales.payment') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('sales.date') }}</th>
                    <th class="spectrum-Table-headCell">{{ __('sales.actions') }}</th>
                </tr>
            </thead>
            <tbody class="spectrum-Table-body">
                @forelse($orders as $order)
                    <tr class="spectrum-Table-row">
                        <td class="spectrum-Table-cell font-medium">#{{ $order->id }}</td>
                        <td class="spectrum-Table-cell">{{ $order->user->name ?? '-' }}</td>
                        <td class="spectrum-Table-cell">{{ $order->merchant->name ?? '-' }}</td>
                        <td class="spectrum-Table-cell font-bold">{{ number_format($order->grand_total, 2) }}</td>
                        <td class="spectrum-Table-cell">
                            <span class="spectrum-Badge 
                                @if($order->status === 'delivered') spectrum-Badge--positive 
                                @elseif($order->status === 'cancelled') spectrum-Badge--negative
                                @elseif($order->status === 'processing') spectrum-Badge--informative
                                @else spectrum-Badge--neutral @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="spectrum-Table-cell">
                            <span class="spectrum-Badge
                                @if($order->payment_status === 'paid') spectrum-Badge--positive
                                @elseif($order->payment_status === 'failed') spectrum-Badge--negative
                                @else spectrum-Badge--neutral @endif">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </td>
                        <td class="spectrum-Table-cell text-sm text-(--spectrum-gray-500)">{{ $order->created_at->format('M d, Y') }}</td>
                        <td class="spectrum-Table-cell">
                            <a href="{{ route('admin.sales.orders.show', $order->id) }}" 
                               class="spectrum-Button spectrum-Button--outline spectrum-Button--secondary spectrum-Button--sizeS">
                                {{ __('sales.view') }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr class="spectrum-Table-row">
                        <td colspan="8" class="spectrum-Table-cell text-center py-8 text-(--spectrum-gray-600)">
                            {{ __('sales.no_orders') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</div>
