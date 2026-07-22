<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;


class ProductController extends Controller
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
    $query = Product::with(['category','supplier']);


    
    if ($request->has('search')) {

        $query->where('name', 'like', '%' . $request->search . '%');

    }


    
    if ($request->has('sku')) {

        $query->where('sku', $request->sku);

    }



    if ($request->has('category_id')) {

        $query->where('category_id', $request->category_id);

    }


    
    if ($request->has('supplier_id')) {

        $query->where('supplier_id', $request->supplier_id);

    }



    if ($request->has('status')) {

        $query->where('status', $request->status);

    }


    $products = $query->paginate(10);


    return response()->json([
        'success' => true,
        'data' => $products
    ],200);
}

   public function store(Request $request)
{

    if($response = $this->checkAdmin($request)){
        return $response;
    }


    $validated = $request->validate([

        'name' => 'required|array',

        'description' => 'nullable|array',

        'sku' => 'required|unique:products,sku',

        'price' => 'required|numeric',

        'discount' => 'nullable|numeric',

        'cost_price' => 'required|numeric',

        'quantity' => 'required|integer',

        'low_stock_quantity' => 'required|integer',

        'status' => 'required|in:active,inactive',

        'category_id' => 'required|exists:categories,id',

        'supplier_id' => 'required|exists:suppliers,id',

    ]);


    $validated['discount'] = $validated['discount'] ?? 0;


    $validated['final_price'] =
        $validated['price'] - $validated['discount'];


    $product = Product::create($validated);


    return response()->json([
        'success'=>true,
        'message'=>'Product created successfully',
        'data'=>$product
    ],201);

}


    public function show($id)
    {

        $product = Product::with(['category','supplier'])
                         ->find($id);


        if(!$product){

            return response()->json([
                'success'=>false,
                'message'=>'Product not found'
            ],404);

        }


        return response()->json([
            'success'=>true,
            'data'=>$product
        ],200);

    }
   public function update(Request $request, $id)
{

    if($response = $this->checkAdmin($request)){
        return $response;
    }


    $product = Product::find($id);


    if(!$product){

        return response()->json([
            'success'=>false,
            'message'=>'Product not found'
        ],404);

    }


    $validated = $request->validate([

        'name' => 'sometimes|array',

        'description' => 'nullable|array',

        'sku' => 'sometimes|unique:products,sku,'.$id,

        'price' => 'sometimes|numeric',

        'discount' => 'nullable|numeric',

        'cost_price' => 'sometimes|numeric',

        'quantity' => 'sometimes|integer',

        'low_stock_quantity' => 'sometimes|integer',

        'status' => 'sometimes|in:active,inactive',

        'category_id' => 'sometimes|exists:categories,id',

        'supplier_id' => 'sometimes|exists:suppliers,id',

    ]);


    if(isset($validated['discount'])){

        $validated['final_price'] =
        $validated['price'] - $validated['discount'];

    }


    $product->update($validated);


    return response()->json([
        'success'=>true,
        'message'=>'Product updated successfully',
        'data'=>$product
    ],200);

}
public function destroy(Request $request, $id)
{

    if($response = $this->checkAdmin($request)){
        return $response;
    }


    $product = Product::find($id);


    if(!$product){

        return response()->json([
            'success'=>false,
            'message'=>'Product not found'
        ],404);

    }


    $product->delete();


    return response()->json([
        'success'=>true,
        'message'=>'Product deleted successfully'
    ],200);

}
public function discounted()
{
    $products = Product::with(['category','supplier'])
        ->where('discount','>',0)
        ->get();


    return response()->json([
        'success'=>true,
        'data'=>$products
    ],200);
}
public function lowStock()
{
    $products = Product::with(['category','supplier'])
    ->whereColumn('quantity','<=','low_stock_quantity')
    ->paginate(10);


    return response()->json([
        'success'=>true,
        'data'=>$products
    ],200);
}
public function outOfStock()
{
    $products = Product::with(['category','supplier'])
        ->where('quantity', 0)
        ->get();


    return response()->json([
        'success' => true,
        'data' => $products
    ],200);
}

public function trashed()
{
    $products = Product::onlyTrashed()
        ->with(['category','supplier'])
        ->get();


    return response()->json([
        'success'=>true,
        'data'=>$products
    ],200);
}
public function restore($id)
{
    $product = Product::onlyTrashed()
        ->find($id);


    if(!$product){

        return response()->json([
            'success'=>false,
            'message'=>'Product not found'
        ],404);

    }


    $product->restore();


    return response()->json([
        'success'=>true,
        'message'=>'Product restored successfully'
    ]);
}
}