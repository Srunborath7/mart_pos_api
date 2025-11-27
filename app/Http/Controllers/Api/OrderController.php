<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use Barryvdh\DomPDF\Facade\Pdf;
use MongoDB\BSON\UTCDateTime;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    use ApiResponseTrait;
    public function getSale()
    {
        $startOfMonth = Carbon::now("UTC")->startOfMonth();
        $endOfMonth   = Carbon::now("UTC")->endOfMonth();

        $totalSaleThisMonth = Order::raw(function ($collection) use ($startOfMonth, $endOfMonth) {
            return $collection->aggregate([
                [
                    '$match' => [
                        'created_at' => [
                            '$gte' => new UTCDateTime($startOfMonth->getTimestamp() * 1000),
                            '$lte' => new UTCDateTime($endOfMonth->getTimestamp() * 1000),
                        ]
                    ]
                ],
                [
                    '$group' => [
                        "_id" => null,
                        "total" => ['$sum' => ['$toDouble' => '$total_amount']],
                        "total_order" => ['$sum' => 1]
                    ]
                ]
            ]);
        });

        $totalSale  = $totalSaleThisMonth[0]->total        ?? 0;
        $totalOrder = $totalSaleThisMonth[0]->total_order  ?? 0;
        $startOfYear = Carbon::now("UTC")->startOfYear();
        $endOfYear   = Carbon::now("UTC")->endOfYear();

        $summarySaleByMonth = Order::raw(function ($collection) use ($startOfYear, $endOfYear) {
            return $collection->aggregate([
                [
                    '$match' => [
                        'created_at' => [
                            '$gte' => new UTCDateTime($startOfYear->getTimestamp() * 1000),
                            '$lte' => new UTCDateTime($endOfYear->getTimestamp() * 1000),
                        ]
                    ]
                ],
                [
                    '$group' => [
                        "_id" => [
                            'month' => ['$month' => '$created_at'],
                            'year'  => ['$year' => '$created_at']
                        ],
                        "total" => ['$sum' => ['$toDouble' => '$total_amount']],
                    ]
                ],
                [
                    '$sort' => ['_id.year' => 1, '_id.month' => 1],
                ],
                [
                    '$project' => [
                        "_id" => 0,
                        'title' => [
                            '$dateToString' => [
                                'format' => '%b',
                                'date' => [
                                    '$dateFromParts' => [
                                        'year'  => '$_id.year',
                                        'month' => '$_id.month',
                                        'day'   => 1
                                    ]
                                ]
                            ]
                        ],
                        'total' => 1,
                    ]
                ]
            ]);
        });
        $startOfToday = Carbon::now("UTC")->startOfDay();
        $endOfToday   = Carbon::now("UTC")->endOfDay();

        $totalSaleToday = Order::raw(function ($collection) use ($startOfToday, $endOfToday) {
            return $collection->aggregate([
                [
                    '$match' => [
                        'created_at' => [
                            '$gte' => new UTCDateTime($startOfToday->getTimestamp() * 1000),
                            '$lte' => new UTCDateTime($endOfToday->getTimestamp() * 1000),
                        ]
                    ]
                ],
                [
                    '$group' => [
                        "_id" => null,
                        "total" => ['$sum' => ['$toDouble' => '$total_amount']],
                        "total_order" => ['$sum' => 1]
                    ]
                ]
            ]);
        });

        $todaySale  = $totalSaleToday[0]->total        ?? 0;
        $todayOrder = $totalSaleToday[0]->total_order  ?? 0;

        return response()->json([
            "total_sale_this_Month" => [
                "total" => $totalSale,
                "total_order" => $totalOrder,
            ],
            "total_sale_today" => [
                "total" => $todaySale,
                "total_order" => $todayOrder,
            ],
            "summary_sale_by_month" => $summarySaleByMonth
        ], 200);
    }
    public function search(Request $req)
    {
        $query = $req->query('q');
        $orders = Order::where('invoice_number', 'like', '%' . $query . '%')
            ->with(['user', 'customer', 'orderDetails.product'])
            ->get();

        return response()->json([
            'query' => $query,
            'data' => $orders,
            'message' => 'Orders fetched successfully!',
        ]);
    }

    public function index(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return $this->errorApiResponse("Unauthorized! please login account.", 404);
        }
        $orders = Order::with("orderDetails","user","customer")->get();
        return $this->successApiResponse($orders, "Orders retrieved successfully", 200);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return $this->errorApiResponse("Unauthorized! Please login.", 401);
        }

        $request->validate([
            'paid_amount'     => 'required|string',
            'total_amount'    => 'required|string',
            'payment_method'  => 'required|string',
            'cash_received'   => 'required|string',
            'change_amount'   => 'required|string',
            'detail'          => 'required|array|min:1',
            'detail.*.price'      => 'required|numeric',
            'detail.*.qty'        => 'required|numeric',
            'detail.*.discount'   => 'nullable|numeric',
            'detail.*.total'      => 'required|numeric',
            'detail.*.product_id' => 'required|string|exists:products,_id',
        ]);

        try {
            $lastOrder = Order::orderBy('_id', 'desc')->first();
            $invoice_number = "INV00001";
            if ($lastOrder && $lastOrder->invoice_number) {
                $invOnly = preg_replace('/[^0-9]/', '', $lastOrder->invoice_number);
                $nextInv = intval($invOnly) + 1;
                $invoice_number = "INV" . str_pad($nextInv, 5, "0", STR_PAD_LEFT);
            }

            $order = Order::create([
                'invoice_number' => $invoice_number,
                'paid_amount'    => $request->paid_amount,
                'total_amount'   => $request->total_amount,
                'payment_method' => $request->payment_method,
                'cash_received'  => $request->cash_received,
                'change_amount'  => $request->change_amount,
                'customer_id'    => $request->customer_id ?? null,
                'create_by'      => $user->_id,
            ]);
            foreach ($request->detail as $item) {
                $product = Product::find($item['product_id']);
                if (!$product) {
                    return $this->errorApiResponse("Product not found: {$item['product_id']}", 404);
                }

                OrderDetail::create([
                    'price'      => $item['price'],
                    'qty'        => $item['qty'],
                    'discount'   => $item['discount'] ?? 0,
                    'total'      => $item['total'],
                    'product_id' => $item['product_id'],
                    'order_id'   => $order->_id,
                    'create_by'  => $user->_id,
                ]);
                $product->update([
                    'qty' => max(0, (int)$product->qty - (int)$item['qty'])
                ]);
            }

        $invoiceData = $order->load('orderDetails.product', 'user', 'customer');
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', ['order' => $invoiceData]);

        $invoiceFileName = $order->invoice_number . '.pdf';
        $path = 'invoices/' . $invoiceFileName;
        \Illuminate\Support\Facades\Storage::disk('public')->put($path, $pdf->output());
        $invoiceUrl = asset('storage/' . $path);
        return $this->successApiResponse([
            'order'       => $invoiceData,
            'invoice_pdf' => $invoiceUrl
        ], "Order Created Successfully", 201);

        } catch (\Exception $e) {
            return $this->errorApiResponse("Order creation failed: " . $e->getMessage(), 500);
        }
    }


    public function show(Request $request, string $id)
    {
        $user = $request->user();
        if (!$user) return $this->errorApiResponse("Unauthorized!", 404);

        $order = Order::with("orderDetails.product")->find($id);
        if (!$order) return $this->errorApiResponse("Order not found.", 404);

        return $this->successApiResponse($order, "Order retrieved successfully", 200);
    }

    public function update(Request $request, $id)
    {
        $user = $request->user();
        if (!$user) return $this->errorApiResponse("Unauthorized!", 401);

        $order = Order::with('orderDetails.product')->find($id);
        if (!$order) return $this->errorApiResponse("Order not found.", 404);

        $updateData = $request->only([
            'paid_amount','total_amount','payment_method','invoice_number','cash_received','change_amount','customer_id'
        ]);

        $order->update($updateData);

        return $this->successApiResponse($order->load('orderDetails.product', 'user'), "Order Updated Successfully", 200);
    }

    public function destroy(Request $request, string $id)
    {
        $user = $request->user();
        if (!$user) return $this->errorApiResponse("Unauthorized!", 404);

        $order = Order::find($id);
        if (!$order) return $this->errorApiResponse("Order Not Found", 404);

        $order->delete();
        return $this->successApiResponse("Order Deleted Successfully", 200);
    }
    public function viewInvoice(Request $request, $id)
    {
        $order = Order::with('orderDetails.product', 'user', 'customer')->find($id);

        if (!$order) {
            return $this->errorApiResponse("Order not found.", 404);
        }

        $pdf = Pdf::loadView('pdf.invoice', ['order' => $order]);

        return $pdf->stream($order->invoice_number . '.pdf', [
            "Attachment" => false
        ]);
        

    }
}
