<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    // Create orders
    public function store(OrderRequest $request)
    {
        try {
            $orderStored = $this->orderService->store($request);
            if ($orderStored) return response()->json(['success' => true, 'message' => 'Successfully Order Created.'], 201);
            return response()->json(['success' => false, 'message' => 'Something went wrong !!!'], 403);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // List all orders
    public function list(Request $request)
    {
        try {
            $result = $this->orderService->list($request);
            return OrderResource::collection($result)
                ->additional([
                    'success' => true,
                    'message' => 'Successfully Orders Listed.'
                ])
                ->response()
                ->setStatusCode(200);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // Show specific order details
    public function show(Request $request, $id)
    {
        try {
            $result = $this->orderService->show($id);
            if ($result) return (new OrderResource($result))
                ->additional(['success' => true, 'message' => 'Successfully Order Details Fetched.'])
                ->response()
                ->setStatusCode(200);
            return response()->json(['success' => false, 'message' => 'Something went wrong !!!'], 403);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], $e->getCode());
        }
    }

    // Update Status
    public function updateStatus(Request $request, $id)
    {
        try {
            $validation = Validator::make($request->all(), [
                'order_status' => 'required|in:pending,processing,completed,cancelled'
            ], [
                'order_status.required' => 'Order Status is required.',
                'order_status.in' => 'Supported order status are (pending, processing, completed, cancelled).'
            ]);
            if ($validation->fails()) return response()->json(['success' => false, 'message' => $validation->errors()->first()], 422);
            $result = $this->orderService->updateStatus($request, $id);
            if ($result) return response()->json(['success' => true, 'message' => 'Successfully Order Status Updated.'], 200);
            return response()->json(['success' => false, 'message' => 'Something went wrong !!!'], 403);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], $e->getCode());
        }
    }

    // Destroy specific order
    public function destroy(Request $request, $id)
    {
        try {
            $result = $this->orderService->destroy($id);
            if ($result) return response()->json(['success' => true, 'message' => 'Successfully Order Deleted.'], 204);
            return response()->json(['success' => false, 'message' => 'Something went wrong !!!'], 403);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], $e->getCode());
        }
    }

    // Update order details
    public function update(OrderRequest $request, $id)
    {
        try {
            $orderUpdated = $this->orderService->update($request, $id);
            if ($orderUpdated) return response()->json(['success' => true, 'message' => 'Successfully Order Updated.'], 200);
            return response()->json(['success' => false, 'message' => 'Something went wrong !!!'], 403);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}


