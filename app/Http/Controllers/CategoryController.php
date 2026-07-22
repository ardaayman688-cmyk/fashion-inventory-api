<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;


class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $categories = Category::all();

    return response()->json([
        'success' => true,
        'data' => $categories
    ], 200);
}
public function show($id)
{
    $category = Category::find($id);

    if (!$category) {
        return response()->json([
            'success' => false,
            'message' => 'Category not found'
        ], 404);
    }

    return response()->json([
        'success' => true,
        'data' => $category
    ], 200);
}

    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|array',
        'name.ar' => 'required|string|unique:categories,name',
        'name.en' => 'required|string',
        'description' => 'nullable|array',
        'status' => 'required|in:active,inactive'
    ]);

    $category = Category::create($validated);

    return response()->json([
        'success' => true,
        'message' => 'Category created successfully',
        'data' => $category
    ], 201);
}

   
   
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $category = Category::find($id);

    if (!$category) {
        return response()->json([
            'success' => false,
            'message' => 'Category not found'
        ], 404);
    }

    $validated = $request->validate([
        'name' => 'required|array',
        'description' => 'nullable|array',
        'status' => 'required|in:active,inactive'
    ]);

    $category->update($validated);

    return response()->json([
        'success' => true,
        'message' => 'Category updated successfully',
        'data' => $category
    ], 200);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $category = Category::find($id);

    if (!$category) {
        return response()->json([
            'success' => false,
            'message' => 'Category not found'
        ], 404);
    }

    $category->delete();

    return response()->json([
        'success' => true,
        'message' => 'Category deleted successfully'
    ], 200);
}
}
