<?php

namespace App\Services;

use App\Models\Order;
use App\Repositories\OrderInterface;
use Exception;
use Illuminate\Support\Facades\Gate;

class OrderService
{
    protected $order;

    public function __construct(OrderInterface $orderInterface)
    {
        $this->order = $orderInterface;
    }

    public function store($request)
    {
        $totalAmount = 0;
        $orderItems = array_map(function($item) use (&$totalAmount) {
            $totalAmount += $item['price'] * $item['quantity'];
            return [
                'product_name' => $item['product_name'],
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ];
        }, $request->order_items);

        $insertArray = [
            'user_id' => $request->user()->id,
            'customer_name' => $request->user()->name,
            'order_items' => $orderItems,
            'total_amount' => $totalAmount
        ];
        $order = $this->order->store($insertArray);
        if ($order) return true;
        return false;
    }

    public function update($request, $id)
    {
        $order = Order::find($id);
        if (!$order) throw new Exception('Order Not Found', 404);
        if (Gate::denies('update', $order)) throw new Exception ('Sorry, you cannot update order details.', 403);
        if ($order->order_status == 'completed') throw new Exception('Sorry, you cannot update completed order.', 403);

        $totalAmount = 0;
        $orderItems = array_map(function($item) use (&$totalAmount) {
            $totalAmount += $item['price'] * $item['quantity'];
            return [
                'product_name' => $item['product_name'],
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ];
        }, $request->order_items);

        $updateArray = [
            'order_items' => $orderItems,
            'total_amount' => $totalAmount
        ];
        return $this->order->update($order, $updateArray);
    }

    public function list($request)
    {
        return $this->order->list($request);
    }

    public function show($id)
    {
        $order = $this->order->show($id);
        if ($order) {
            if (Gate::denies('show', $order)) throw new Exception ('Sorry, you cannot fetch order details.', 403);
            return $order;
        }
        throw new Exception('Order Not Found', 404);
    }

    public function destroy($id)
    {
        $order = Order::find($id);
        if (!$order) throw new Exception('Order Not Found', 404);
        if (Gate::denies('delete', $order)) throw new Exception ('Sorry, you cannot delete order.', 403);
        if (!in_array($order->order_status, ['pending', 'cancelled'])) throw new Exception('Only pending and cancelled order can be deleted.', 403);
        return $this->order->destroy($order, $id);
    }

    public function updateStatus ($request, $id)
    {
        $order = Order::find($id);
        if (!$order) return false;
        if (Gate::denies('change', $order)) throw new Exception ('Sorry, you cannot update order status.', 403);

        if ($order->order_status == 'completed') throw new Exception('Sorry, you cannot update completed order.', 403);
        if ($request->order_status == 'cancelled' && $order->order_status !== 'pending') throw new Exception('Sorry, you can cancel pending order only.', 403);

        $order->order_status = $request->order_status;
        return $this->order->updateStatus($order);
    }
}
