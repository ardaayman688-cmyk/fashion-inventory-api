<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class ReportController extends Controller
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
    public function lowStock(Request $request)
    {
        if($response = $this->checkAdmin($request)){
            return $response;
        }
        $products = Product::with([
            'category',
            'supplier'
        ])
        ->whereColumn(
            'quantity',
            '<=',
            'low_stock_quantity'
        )
        ->get();
        return response()->json([
            'success'=>true,
            'data'=>$products
        ],200);
    }
    public function outOfStock(Request $request)
    {
        if($response = $this->checkAdmin($request)){
            return $response;
        }
        $products = Product::with([
            'category',
            'supplier'
        ])
        ->where(
            'quantity',
            0
        )
        ->get();
        return response()->json([
            'success'=>true,
            'data'=>$products
        ],200);
    }
    public function discountedProducts(Request $request)
    {
        if($response = $this->checkAdmin($request)){
            return $response;
        }
        $products = Product::with([
            'category',
            'supplier'
        ])
        ->where(
            'discount',
            '>',
            0
        )
        ->get();
        return response()->json([
            'success'=>true,
            'data'=>$products
        ],200);
    }
    public function orders(Request $request)
    {
        if($response = $this->checkAdmin($request)){
            return $response;
        }
        $orders = Order::with([
            'customer',
            'items.product'
        ])
        ->latest()
        ->get();
        return response()->json([
            'success'=>true,
            'data'=>$orders
        ],200);
    }
    public function revenue(Request $request)
    {
        if($response = $this->checkAdmin($request)){
            return $response;
        }
        $revenue = Order::where(
            'order_status',
            'completed'
        )
        ->sum('total_amount');
        return response()->json([
            'success'=>true,
            'total_revenue'=>$revenue
        ],200);
    }
    public function bestSellingProducts(Request $request)
    {
        if($response = $this->checkAdmin($request)){
            return $response;
        }
        $products = OrderItem::select(
                'product_id'
            )
            ->selectRaw(
                'SUM(quantity) as total_sold'
            )
            ->groupBy(
                'product_id'
            )
            ->orderByDesc(
                'total_sold'
            )
            ->with(
                'product'
            )
            ->get();
        return response()->json([
            'success'=>true,
            'data'=>$products
        ],200);
    }
}