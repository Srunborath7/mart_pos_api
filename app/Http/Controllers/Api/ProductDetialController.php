<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateProductDetailRequest;
use App\Http\Requests\UpdateProductDetailRequest;
use App\Models\ProductDetail;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
class ProductDetialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use ApiResponseTrait;
    public function index(Request $req)
    {
        $user = $req->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $product_detail = ProductDetail::with(['product','user'])->get();
        return $this->successApiResponse($product_detail,'Product Detail retrieved successfully',200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateProductDetailRequest $request)
    {
        $user = $request->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $validated = $request->validated();
        $validated['create_by'] = $user->id;

        $productDetail = ProductDetail::create($validated);

        return $this->successApiResponse($productDetail,'Product detail created successfully.',201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request ,string $id)
    {
        $user = $request->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }

        $productDetail = ProductDetail::find($id);
        if(!$productDetail){
            return [
                'message' => 'Product not found'
            ];
        }
        return $this->successApiResponse($productDetail, "Products retrieved successfully",201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductDetailRequest $request, string $id)
{
    $user = $request->user();
    if (!$user) {
        return $this->errorApiResponse("Unauthorized! please login account.", 404);
    }

    $productDetail = ProductDetail::find($id);

    if (!$productDetail) {
        return $this->errorApiResponse("Product not found!", 404);
    }

    $validated = $request->validated();  // FIXED

    $productDetail->update($validated);

    return $this->successApiResponse($productDetail, "Product Detail updated successfully!", 200);
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
