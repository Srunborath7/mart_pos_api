<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use ApiResponseTrait;
    public function search(Request $req){
        $query = $req->query('q');
        $suppliers = Supplier::where('name','like',"%" . $query . "%")->get();
        return response()->json([
            'Query' => $query,
            'data' => $suppliers
        ]);
    }
    public function index(Request $req)
    {
        $user = $req->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $suppliers = Supplier::with('user')->get();
        return $this->successApiResponse($suppliers, 'Suppliers retrieved successfully', 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateSupplierRequest $request)
    {
        $user = $request->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $validated = $request->validated();
        $validated['create_by'] = $user->id;
        $supplier = Supplier::create($validated);
        return $this->successApiResponse($supplier, 'Supplier created successfully', 201);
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
        $supplier = Supplier::find($id);
        if(!$supplier){
            return $this->errorApiResponse("Supplier not found.", 404);
        }
        return $this->successApiResponse($supplier, 'Supplier retrieved successfully', 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSupplierRequest $request, string $id)
    {
        $user = $request->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $supplier = Supplier::find($id);
        if(!$supplier){
            return $this->errorApiResponse("Supplier not found.", 404);
        }
        $validated = $request->validated();
        $supplier->update($validated);
        return $this->successApiResponse($supplier, 'Supplier updated successfully', 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $supplier = Supplier::find($id);
        if(!$supplier){
            return $this->errorApiResponse("Supplier not found.", 404);
        }
        $supplier->delete();
        return $this->successApiResponse(null, 'Supplier deleted successfully', 200);
    }
    public function bulkStore(Request $request){
        $user = $request->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $suppliersData = $request->input('suppliers', []);
        $createdSuppliers = [];
        foreach($suppliersData as $data){
            $data['create_by'] = $user->id;
            $createdSuppliers[] = Supplier::create($data);
        }
        return $this->successApiResponse($createdSuppliers, 'Suppliers created successfully', 201);
    }
}
