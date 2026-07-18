<?php

namespace App\Http\Controllers;

use App\Models\Label;
use App\Models\Order;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_number' => 'required|string|unique:orders,order_number',
            'custumer_name' => 'required|string|max:255',
            'total_volumes' => 'required|integer|min:1',
            'weight' => 'required|numeric|min:0.001',
        ]);

        DB::beginTransaction();

        try{
            $order = Order::create([
                'order_number' => $validated['order_number'],
                'custumer_name' => $validated['custumer_name'],
            ]);

            $totalVolumes = $validated['total_volumes'];
            $weighrPerVolume = $validated['weight'] / $totalVolumes;

            for ($i = 1; $i <= $totalVolumes; $i++) {
                Label::create([
                    'order_id' => $order->id,
                    'weight' => $weighrPerVolume,
                    'current_volume' => $i,
                    'total_volumes' => $totalVolumes,
                ]);
            }
            DB::commit();

            return response()->json([
                'message' => 'Order created successfully.',
                'order' => $order->load('labels')
            ], 201);
        }
        catch (Exception $exception){
            DB::rollBack();

            return response()->json([
                'message' => 'Something went wrong.',
                'error' => $exception->getMessage()
            ], 500);
        }
    }
}
