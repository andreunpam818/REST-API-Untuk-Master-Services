<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * @param  array{order_number: string, order_date: string, service_id: int|string, total_price: float|int|string, status: string}  $data
     */
    public function createOrder(Customer $customer, array $data): Order
    {
        return DB::transaction(function () use ($customer, $data): Order {
            $data['approved_by'] = null;
            $data['approved_at'] = null;

            $order = $customer->orders()->create($data);

            $order->logs()->create([
                'activity' => 'New Order Created',
                'performed_by' => auth()->id(),
            ]);

            return $order;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateOrder(Order $order, array $data): Order
    {
        return DB::transaction(function () use ($order, $data): Order {
            $order->update($data);

            return $order;
        });
    }

    public function approveOrder(Order $order, int $approved_by): Order
    {
        return DB::transaction(function () use ($order, $approved_by): Order {
            $order->update([
                'status' => 'approved',
                'approved_by' => $approved_by,
                'approved_at' => now(),
            ]);

            $order->logs()->create([
                'activity' => 'Order Approved',
                'performed_by' => $approved_by,
            ]);

            return $order;
        });
    }
}
