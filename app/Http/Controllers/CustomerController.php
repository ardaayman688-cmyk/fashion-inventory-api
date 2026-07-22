<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{

    
    public function index()
    {
        $customers = Customer::all();

        return response()->json([
    'success' => true,
    'data' => $customers
], 200);
    }


    
    public function store(Request $request)
    {
        $validated = $request->validate([
    'name' => 'required|string',
    'email' => 'required|email|unique:customers,email',
    'phone_number' => 'required|string',
    'address' => 'nullable|string',
    'status' => 'required|in:active,inactive',
]);

        $customer = Customer::create($validated);

return response()->json([
    'success' => true,
    'message' => 'Customer created successfully',
    'data' => $customer
], 201);
    }



    
    public function show($id)
    {
        $customer = Customer::find($id);


        if (!$customer) {

            return response()->json([
                'success' => false,
                'message' => 'Customer not found'
            ],404);

        }


        return response()->json([
            'success' => true,
            'data' => $customer
        ],200);
    }



    
    public function update(Request $request,$id)
    {

       $customer = Customer::find($id);


        if (! $customer) {

            return response()->json([
                'success'=>false,
                'message'=>'Customer not found'
            ],404);

        }


        $validated = $request->validate([
    'name' => 'required|string',
    'email' => 'required|email|unique:customers,email,' . $id,
    'phone_number' => 'required|string',
    'address' => 'nullable|string',
    'status' => 'required|in:active,inactive',
]);

       $customer->update($validated);


        return response()->json([
            'success'=>true,
            'message' => 'Customer updated successfully',
            'data' => $customer
        ],200);

    }



    
    public function destroy($id)
    {

       $customer = Customer::find($id);


        if (!$customer) {

            return response()->json([
                'success'=>false,
                'message' => 'Customer not found'
            ],404);

        }


        $customer->delete();


        return response()->json([
            'success'=>true,
            'message'=>'Customer deleted successfully'
        ],200);

    }

}