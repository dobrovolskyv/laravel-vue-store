<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductParent\StoreRequest;
use App\Http\Requests\Admin\ProductParent\UpdateRequest;
use Illuminate\Http\Response;
use App\Models\ProductParent;
use Illuminate\Http\Request;

class ProductParentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productParents = ProductParent::all();
        $productParents = ProductResource::collection($productParents)->resolve();
        return inertia('Admin/ProductParent/Index', compact('productParents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Admin/ProductParent/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validated();
        $productParent = ProductService::store($data);

        return ProductResource::make($productParent)->resolve();
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductParent $productParent)
    {
        $productParent = ProductResource::make($productParent)->resolve();
        return inertia('Admin/ProductParent/Show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductParent $productParent)
    {
        $productParent = ProductResource::make($productParent)->resolve();
        return inertia('Admin/ProductParent/Edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, ProductParent $productParent)
    {
        $data = $request->validated();
        $productParent = ProductService::update($productParent, $data);

        return ProductResource::make($productParent)->resolve();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductParent $productParent)
    {
        $productParent->delete();
        return response()->json([
            'message' => 'ProductParent deleted successfully'
        ], Response::HTTP_OK);
    }
}
