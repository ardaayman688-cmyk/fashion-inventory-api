<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    private function checkAdmin(Request $request)
    {
        if($request->user()->role !== 'admin')
        {
            return response()->json([
                'success'=>false,
                'message'=>'Admin access only'
            ],403);
        }
        return null;
    }
    public function index(Request $request)
    {
        if($response = $this->checkAdmin($request)){
            return $response;
        }
        $orders = Order::with([
            'customer',
            'items.product'
        ])->paginate(10);
        return response()->json([
            'success'=>true,
            'data'=>$orders
        ],200);
    }
    public function show($id)
    {
        $order = Order::with([
            'customer',
            'items.product'
        ])->find($id);
        if(!$order){
            return response()->json([
                'success'=>false,
                'message'=>'Order not found'
            ],404);
        }
        return response()->json([
            'success'=>true,
            'data'=>$order
        ],200);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id'=>'required|exists:customers,id',
            'payment_status'=>'required|in:paid,unpaid,partial',
            'order_status'=>'required|in:pending,completed,cancelled',
            'order_date'=>'required|date',
            'notes'=>'nullable|string',
            'items'=>'required|array|min:1',
            'items.*.product_id'=>'required|exists:products,id',
            'items.*.quantity'=>'required|integer|min:1',
        ]);
        DB::beginTransaction();
        try{
            $total = 0;
            $order = Order::create([
                'customer_id'=>$validated['customer_id'],
                'total_amount'=>0,
                'payment_status'=>$validated['payment_status'],
                'order_status'=>$validated['order_status'],
                'order_date'=>$validated['order_date'],
                'notes'=>$validated['notes'] ?? null,
            ]);
            foreach($validated['items'] as $item){
                $product = Product::find($item['product_id']);
                if($product->quantity < $item['quantity']){

                    throw new \Exception(
                        'Not enough quantity available for this product'
                    );
                }
                $unit_price = $product->final_price;
                $subtotal = $unit_price * $item['quantity'];
                OrderItem::create([
                    'order_id'=>$order->id,
                    'product_id'=>$product->id,
                    'quantity'=>$item['quantity'],
                    'unit_price'=>$unit_price,
                    'discount'=>$product->discount,
                    'subtotal'=>$subtotal,
                ]);
                $product->decrement(
                    'quantity',
                    $item['quantity']
                );
                $total += $subtotal;
            }
            $order->update([
                'total_amount'=>$total
            ]);
            DB::commit();
            return response()->json([
                'success'=>true,
                'message'=>'Order created successfully',
                'data'=>$order->load(
                    'items.product'
                )
            ],201);
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json([
                'success'=>false,
                'message'=>$e->getMessage()
            ],400);
        }
    }
    public function updateStatus(Request $request,$id)
    {
        if($response = $this->checkAdmin($request)){
            return $response;
        }
        $request->validate([
            'order_status'=>'required|in:pending,completed,cancelled'
        ]);
        $order = Order::find($id);
        if(!$order){
            return response()->json([
                'success'=>false,
                'message'=>'Order not found'
            ],404);
        }
        if($order->order_status == 'cancelled'){
            return response()->json([
                'success'=>false,
                'message'=>'Cancelled order cannot be updated'
            ],400);
        }
        $order->update([
            'order_status'=>$request->order_status
        ]);
        return response()->json([
            'success'=>true,
            'message'=>'Order status updated successfully',
            'data'=>$order
        ],200);
    }
    public function updatePaymentStatus(Request $request,$id)
    {
        if($response = $this->checkAdmin($request)){
            return $response;
        }
        $request->validate([
            'payment_status'=>'required|in:paid,unpaid,partial'
        ]);
        $order = Order::find($id);
        if(!$order){
            return response()->json([
                'success'=>false,
                'message'=>'Order not found'
            ],404);
        }
        $order->update([
            'payment_status'=>$request->payment_status
        ]);
        return response()->json([
            'success'=>true,
            'message'=>'Payment status updated successfully',
            'data'=>$order
        ],200);
    }
    public function cancel(Request $request,$id)
    {
        if($response = $this->checkAdmin($request)){
            return $response;
        }
        $order = Order::with('items.product')
                    ->find($id);
        if(!$order){
            return response()->json([
                'success'=>false,
                'message'=>'Order not found'
            ],404);
        }
        if($order->order_status == 'cancelled'){
            return response()->json([
                'success'=>false,
                'message'=>'Order already cancelled'
            ],400);
        }
        DB::beginTransaction();
        try{
            foreach($order->items as $item){
                $product = $item->product;
                if($product){
                    $product->increment(
                        'quantity',
                        $item->quantity
                    );
                }
            }
            $order->update([
                'order_status'=>'cancelled'
            ]);
            DB::commit();
            return response()->json([
                'success'=>true,
                'message'=>'Order cancelled successfully',
                'data'=>$order->fresh()->load(
                    'items.product'
                )
            ],200);
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json([
                'success'=>false,
                'message'=>$e->getMessage()
            ],400);
        }
    }
    public function destroy(Request $request,$id)
    {
        if($response = $this->checkAdmin($request)){
            return $response;
        }
        $order = Order::find($id);
        if(!$order){
            return response()->json([
                'success'=>false,
                'message'=>'Order not found'
            ],404);
        }
        $order->delete();
        return response()->json([
            'success'=>true,
            'message'=>'Order deleted successfully'
        ],200);
    }
}