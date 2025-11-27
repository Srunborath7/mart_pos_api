<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use ApiResponseTrait;
    public function search(Request $req){
        $query = $req->query('q');
        $product = Product::where('name','like',"%" . $query . "%")->with(['user', 'brand', 'category'])->get();
        return response()->json([
            'Query' => $query,
            'data' => $product->load("user"),
            'message' => "Get product successfully!"
        ]);
    }
    public function index(Request $req)
    {
        $user = $req->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $products = Product::with(['productDetail','user','category','brand'])->get();
        return $this->successApiResponse($products,'Products retrieved successfully',200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateProductRequest $request)
    {
        $user = $request->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $validated = $request->validated();
        $validated['create_by'] = $user->id;

        // if($request->hasFile('image')){
        //     $validated['image'] = $request->file('image')->store('products','public');
        // }
        // Handle upload image with Cloudinary
        if ($request->hasFile("image")) {
            $upload = Cloudinary::uploadApi()->upload(
                $request["image"]->getRealPath(),
                ["folder" => config("cloudinary.upload_preset", "mart_pos")]
            );

            $validated["image_url"] = $upload['secure_url'];
            $validated["image_public_id"] = $upload['public_id'];
        }
        $product = Product::create($validated);

        return $this->successApiResponse($product,"Create product successfully",201);
    }

    /**
     * Display the specified resource.
     */
    public function show(UpdateProductRequest $req , string $id)
    {
        $user = $req->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $product = Product::find($id);
        if(!$product){
            return [
                'message' => 'Product not found'
            ];
        }
        return $this->successApiResponse($product, "Products retrieved successfully",201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, string $id)
{
    $user = $request->user();
    if(!$user){
        return $this->errorApiResponse("Unauthorized! please login account.", 404);
    }

    $product = Product::find($id);
    if(!$product){
        return [
            'message' => 'Product not found'
        ];
    }

    $validated = $request->validated();
    // if($request->hasFile('image')){
    //     if($product->image && Storage::disk('public')->exists($product->image)) {
    //         Storage::disk('public')->delete($product->image);
    //     }
    //     $validated['image'] = $request->file('image')->store('products','public');
    // }
     // Handle upload image with Cloudinary
        if ($request->hasFile("image")) {

            //delete old image
            if (!empty($product->image_public_id)) {
                Cloudinary::uploadApi()->destroy($product->image_public_id);
            }

            //update new image
            $upload = Cloudinary::uploadApi()->upload(
                $validated["image"]->getRealPath(),
                ["folder" => config("cloudinary.upload_preset", "mart_pos")]
            );

            $validated["image_url"] = $upload['secure_url'];
            $validated["image_public_id"] = $upload['public_id'];
        }

    $product->update($validated);

    return $this->successApiResponse($product, "Product updated successfully!", 200);
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $req, string $id)
    {
        $user = $req->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $product = Product::find($id);
        if(!$product){
            return [
                'message' => 'Product not found'
            ];
        }
        // if($product->image && Storage::disk('public')->exists($product->image)) {
        //     Storage::disk('public')->delete($product->image);
        // }
        if (!empty($product->image_public_id)) {
            Cloudinary::uploadApi()->destroy($product->image_public_id);
        }
        $product->delete();
        return $this->successApiResponse($product,"Delete product successfully",200);
    }
}
