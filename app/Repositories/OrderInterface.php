<?php

namespace App\Repositories;

use App\Models\Order;
use Illuminate\Http\Request;

interface OrderInterface
{
    public function list(Request $request);
    public function show(int $id);
    public function store(array $insertArray);
    public function update(Order $order, array $updateArray);
    public function destroy(Order $order);
    public function updateStatus(Order $order);
}
