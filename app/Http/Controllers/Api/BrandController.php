<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use App\Http\Requests\CreateBrandRequest;
use App\Http\Requests\UpdateBrandRequest;
class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use ApiResponseTrait;
    public function search(Request $req){
        $query = $req->query('q');
        $brands = Brand::where('name','like',"%" . $query . "%")->with('products.brand')->get();
        return response()->json([
            'Query' => $query,
            'data' => $brands
        ]);
    }
    public function index()
    {
        $brand = Brand::with('user')->get();
        return $this->successApiResponse($brand,"Get all brand successfully!");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateBrandRequest $request)
    {
        $user = $request->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }

        $validated = $request->validated();
        $validated['create_by'] = $user->id; 

        $brand = Brand::create($validated);

        return $this->successApiResponse("Brand created successfully.", $brand);
    }


    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        $user = $request->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }

        $brand = Brand::find($id);

        if (!$brand) {
            return $this->errorApiResponse("Brand not found.", 404);
        }

        return $this->successApiResponse("Brand detail.", $brand);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBrandRequest $request, string $id)
    {
        $user = $request->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $brand = Brand::find($id);
        if(!$brand){
            return $this->errorApiResponse("Brand not found.", 404);
        }
        $validated = $request->validated(); 
        $brand->update($validated); 
        return $this->successApiResponse("Update brand successfully.", $brand,200);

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
        $brand = Brand::find($id);
        if(!$brand){
            return $this->errorApiResponse("Brand not found.", 404);
        }
        $brand->delete();
        return $this->errorApiResponse("Delete brand successfully.",200);
    }
    public function bulkStore(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }

        if (!$request->brands || !is_array($request->brands)) {
            return $this->errorApiResponse("Invalid data format. Expected brands[] array.", 400);
        }

        $brands = [];

        foreach ($request->brands as $item) {

            $brands[] = [
                'name'        => $item['name'] ?? null,
                'description' => $item['description'] ?? null,
                'create_by'   => $user->id,
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        }

        Brand::insert($brands);

        return $this->successApiResponse($brands, "Bulk brands created successfully!", 200);
    }

}
