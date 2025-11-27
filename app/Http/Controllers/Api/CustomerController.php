<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use ApiResponseTrait;
    public function search(Request $req){
        $query = $req->query('q');
        $customer = Customer::where('name','like',"%" . $query . "%")->with(['user'])->get();
        return response()->json([
            'Query' => $query,
            'data' => $customer,
            'message' => "Get customer successfully!"
        ]);
    }
    public function index(Request $req)
    {   
        $user = $req->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $customer = Customer::with('user')->get();
        return $this->successApiResponse($customer,'Customers retrieved successfully',200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateCustomerRequest $request)
    {
        $user = $request->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $validated = $request->validated();
        $validated['create_by'] = $user->id;

        $customer = Customer::create($validated);

        return $this->successApiResponse($customer,"Create Customer successfully!",200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request,string $id)
    {
        $user = $request->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $customer = Customer::find($id);
        if(!$customer){
            return [
                'message' => 'customer not found'
            ];
        }
        return $this->successApiResponse($customer, "Customer retrieved successfully",201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCustomerRequest $request, string $id)
    {
        $user = $request->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $customer = Customer::find($id);
        if(!$customer){
            return [
                'message' => 'customer not found'
            ];
        }
        $validated = $request->validated();
        $customer->update($validated);

        return $this->successApiResponse($customer,"Update Customer successfully!",201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request ,string $id)
    {
        $user = $request->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $customer = Customer::find($id);
        if(!$customer){
            return [
                'message' => 'customer not found'
            ];
        }
        $customer->delete();
        return $this->successApiResponse("Delete Customer successfully!",200);
    }
    public function bulkStore(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }

        if (!$request->customers || !is_array($request->customers)) {
            return $this->errorApiResponse("Invalid data format. Expected customers[] array.", 400);
        }

        $customers = [];

        foreach ($request->customers as $item) {

            $customers[] = [
                'name'      => $item['name'] ?? null,
                'phone'     => $item['phone'] ?? null,
                'email'     => $item['email'] ?? null,
                'gender'    => $item['gender'] ?? null,
                'address'   => $item['address'] ?? null,
                'remark'    => $item['remark'] ?? null,
                'create_by' => $user->id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Customer::insert($customers);

        return $this->successApiResponse($customers, "Bulk customers created successfully!", 200);
    }


}
