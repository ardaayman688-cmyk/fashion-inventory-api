<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{

    
    public function index()
    {
        $suppliers = Supplier::all();

        return response()->json([
            'success' => true,
            'data' => $suppliers
        ], 200);
    }


    
    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => 'required|string',

            'company_name' => 'nullable|string',

            'email' => 'required|email|unique:suppliers,email',

            'phone_number' => 'required|string',

            'address' => 'nullable|string',

            'status' => 'required|in:active,inactive'

        ]);


        $supplier = Supplier::create($validated);


        return response()->json([
            'success' => true,
            'message' => 'Supplier created successfully',
            'data' => $supplier
        ], 201);
    }



    
    public function show($id)
    {
        $supplier = Supplier::find($id);


        if (!$supplier) {

            return response()->json([
                'success' => false,
                'message' => 'Supplier not found'
            ],404);

        }


        return response()->json([
            'success' => true,
            'data' => $supplier
        ],200);
    }



    
    public function update(Request $request,$id)
    {

        $supplier = Supplier::find($id);


        if (!$supplier) {

            return response()->json([
                'success'=>false,
                'message'=>'Supplier not found'
            ],404);

        }


        $validated = $request->validate([

            'name'=>'required|string',

            'company_name'=>'nullable|string',

            'email'=>'required|email|unique:suppliers,email,'.$id,

            'phone_number'=>'required|string',

            'address'=>'nullable|string',

            'status'=>'required|in:active,inactive'

        ]);


        $supplier->update($validated);


        return response()->json([
            'success'=>true,
            'message'=>'Supplier updated successfully',
            'data'=>$supplier
        ],200);

    }



    
    public function destroy($id)
    {

        $supplier = Supplier::find($id);


        if (!$supplier) {

            return response()->json([
                'success'=>false,
                'message'=>'Supplier not found'
            ],404);

        }


        $supplier->delete();


        return response()->json([
            'success'=>true,
            'message'=>'Supplier deleted successfully'
        ],200);

    }

}