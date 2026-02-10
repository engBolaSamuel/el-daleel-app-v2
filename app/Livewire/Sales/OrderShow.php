<?php

namespace App\Livewire\Sales;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Modules\Sales\Models\Order;

#[Layout('components.layouts.admin')]
class OrderShow extends Component
{
    public Order $order;
    public $status = '';

    public function mount($id)
    {
        $this->order = Order::with(['user', 'merchant', 'items.product', 'transactions'])->findOrFail($id);
        $this->status = $this->order->status;
    }

    public function updateStatus()
    {
        $this->order->update(['status' => $this->status]);
        session()->flash('message', __('sales.status_updated'));
    }

    public function render()
    {
        return view('livewire.sales.order-show');
    }
}
