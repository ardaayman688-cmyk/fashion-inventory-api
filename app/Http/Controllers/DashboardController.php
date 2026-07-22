<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if($request->user()->role !== 'admin')
        {
            return response()->json([
                'success'=>false,
                'message'=>'Admin access only'
            ],403);
        }
        $dashboard = [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_suppliers' => Supplier::count(),
            'total_customers' => Customer::count(),
            'total_orders' => Order::count(),
            'total_revenue' => Order::where(
                'order_status',
                'completed'
            )->sum('total_amount'),
            'total_active_products' => Product::where(
                'status',
                'active'
            )->count(),
            'total_inactive_products' => Product::where(
                'status',
                'inactive'
            )->count(),
            'total_discounted_products' => Product::where(
                'discount',
                '>',
                0
            )->count(),
            'total_low_stock_products' => Product::whereColumn(
                'quantity',
                '<=',
                'low_stock_quantity'
            )->count(),
            'total_out_of_stock_products' => Product::where(
                'quantity',
                0
            )->count(),
        ];
        return response()->json([
            'success'=>true,
            'data'=>$dashboard
        ],200);
    }
}