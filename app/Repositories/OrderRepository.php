<?php

namespace App\Repositories;

use App\Models\Order;

class OrderRepository implements OrderInterface
{
    protected $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function list($request)
    {
        $orderQuery = $this->order->where('user_id', $request->user()->id);

        // Filter by status
        if ($request->query('order_status') && in_array($request->query('order_status'), ['pending','processing','completed','cancelled'])) {
            $orderQuery->where('order_status', $request->query('order_status'));
        }

        // Filter by date range (eg. From date and To date
        if ($request->query('from_date') && $request->query('to_date')) {
            $orderQuery->whereBetween('created_at', [$request->query('from_date') . " 00:00:00", $request->query('to_date') . " 23:59:59"])
                ->orderBy('created_at', 'DESC');
        }
        return $orderQuery->paginate(5);
    }

    public function show($id)
    {
        return $this->order->find($id);
    }

    public function store($insertArray)
    {
        return $this->order->create($insertArray);
    }

    public function update($order, $updateArray)
    {
        return $order->update($updateArray);
    }

    public function destroy($order)
    {
        return $order->delete();
    }

    public function updateStatus($order)
    {
        return $order->save();
    }
}
