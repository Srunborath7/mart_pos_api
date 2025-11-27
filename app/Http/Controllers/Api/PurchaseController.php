<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\ProductPurchase;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;

class PurchaseController extends Controller
{
    /**
     * Display a listing of purchases.
     */
    use ApiResponseTrait;
    public function summaryPurchase()
    {
        // Current month
        $startOfMonth = new \MongoDB\BSON\UTCDateTime(Carbon::now()->startOfMonth()->timestamp * 1000);
        $endOfMonth = new \MongoDB\BSON\UTCDateTime(Carbon::now()->endOfMonth()->timestamp * 1000);

        $purchasThisMonth = Purchase::whereBetween('created_at', [$startOfMonth, $endOfMonth])->get();

        // Current year
        $startOfYear = new \MongoDB\BSON\UTCDateTime(Carbon::now()->startOfYear()->timestamp * 1000);
        $endOfYear = new \MongoDB\BSON\UTCDateTime(Carbon::now()->endOfYear()->timestamp * 1000);

        $summaryPurchaseByMonth = Purchase::raw(function ($collection) use ($startOfYear, $endOfYear) {
            return $collection->aggregate([
                [
                    '$match' => [
                        'created_at' => [
                            '$gte' => $startOfYear,
                            '$lte' => $endOfYear,
                        ]
                    ]
                ],
                [
                    '$group' => [
                        '_id' => [
                            'month' => ['$month' => '$created_at'],
                            'year' => ['$year' => '$created_at'],
                        ],
                        'total' => ['$sum' => ['$toDouble' => '$paid']],
                    ]
                ],
                [
                    '$sort' => ['_id.month' => 1]
                ],
                [
                    '$project' => [
                        'title' => [
                            '$dateToString' => [
                                'format' => '%b',
                                'date' => [
                                    '$dateFromParts' => [
                                        'year' => '$_id.year',
                                        'month' => '$_id.month',
                                        'day' => 1,
                                    ]
                                ]
                            ]
                        ],
                        'total' => 1,
                        '_id' => 0
                    ]
                ]
            ]);
        })->toArray();

        return response()->json([
            'total_purchase_this_month' => $purchasThisMonth,
            'summary_purchase_by_month' => $summaryPurchaseByMonth
        ], 200);
    }

    public function search(Request $request)
    {
        $query = $request->input('q', '');

       $purchases = Purchase::with(['supplier', 'user', 'productPurchases.product'])
        ->whereHas('supplier', function ($q2) use ($query) {
            $q2->where('name', 'like', "%$query%");
        })
        ->orWhere('create_by', 'like', "%$query%")
        ->get();

        return $this->successApiResponse($purchases, 'Search results', 200);
    }

    public function index()
    {
        $purchases = Purchase::with(['supplier', 'user', 'productPurchases.product'])->get();
        return $this->successApiResponse($purchases, 'Purchases retrieved successfully', 200);
    }

    /**
     * Store a newly created purchase with product purchases.
     */
    public function store(Request $request)
    {
        $user = $request->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $validator = Validator::make($request->all(), [
            'supplier_id' => 'required',
            'shipping_cost' => 'nullable|numeric',
            'paid' => 'nullable|numeric',
            'paid_date' => 'nullable|date',
            'products' => 'required|array',
            'products.*.product_id' => 'required',
            'products.*.cost' => 'required|numeric',
            'products.*.qty' => 'required|numeric',
            'products.*.retail_price' => 'required|numeric',
            'products.*.ref' => 'nullable|string',
            'products.*.remark' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->errorApiResponse($validator->errors(), 422);
        }

        $purchase = Purchase::create([
            'supplier_id' => $request->supplier_id,
            'shipping_cost' => $request->shipping_cost ?? 0,
            'paid' => $request->paid ?? 0,
            'paid_date' => $request->paid_date ?? null,
            'create_by'  => $user->_id,
        ]);

        
        foreach ($request->products as $productData) {
            $purchase->productPurchases()->create($productData);
        }

        $purchase->load(['supplier', 'user', 'productPurchases.product']);

        return $this->successApiResponse($purchase, 'Purchase created successfully', 200);
    }

    /**
     * Display the specified purchase.
     */
    public function show(Request $request, string $id)
    {
        $user = $request->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $purchase = Purchase::with(['supplier', 'user', 'productPurchases.product'])->find($id);

        if (!$purchase) {
            return $this->errorApiResponse('Purchase not found', 404);
        }

        return $this->successApiResponse($purchase, 'Purchase retrieved successfully', 200);
    }

    /**
     * Update the specified purchase and its product purchases.
     */
    public function update(Request $request, string $id)
    {
        $purchase = Purchase::find($id);
        $user = $request->user();
        if(!$user){
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }

        if (!$purchase) {
            return $this->errorApiResponse('Purchase not found', 404);
        }

        $purchase->update($request->only(['supplier_id', 'shipping_cost', 'paid', 'paid_date', 'create_by']));

        // Update product purchases if provided
        if ($request->has('products')) {
            foreach ($request->products as $productData) {
                if (isset($productData['_id'])) {
                    $pp = ProductPurchase::find($productData['_id']);
                    if ($pp) $pp->update($productData);
                } else {
                    $purchase->productPurchases()->create($productData);
                }
            }
        }

        $purchase->load(['supplier', 'user', 'productPurchases.product']);

        return response()->json($purchase);
    }

    /**
     * Remove the specified purchase and its product purchases.
     */
    public function destroy(string $id)
    {
        $purchase = Purchase::find($id);

        if (!$purchase) {
            return response()->json(['message' => 'Purchase not found'], 404);
        }

        // Delete related product purchases first
        $purchase->productPurchases()->delete();

        // Delete purchase
        $purchase->delete();

        return response()->json(['message' => 'Purchase deleted successfully']);
    }
}
