<?php

namespace App\Http\Controllers\Api\CmsBackend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\OrderService;
use App\Models\OrderItem;
use App\Models\Menu;

class OrderController extends Controller
{
    // 建構子注入：跟 Laravel 說「我需要 OrderService」，它會自動建好塞進 $this->orderService
    public function __construct(
        protected OrderService $orderService,
    ) {
    }

    //入座
    public function start(Request $request)
    {
                    $request->validate([
        'table_no' => 'required|integer|min:1',
                'people' => 'required|integer|min:1',
            ]);
        $start = $request->only(['table_no', 'people']);
        $startorder = $this->orderService->start($start);
            return response()->json([
        'status_code' => '0x00000000',
        'data' => $startorder,
    ]);
    }
    //點單
    public function items(Request $request)
    {
            $request->validate([
        'item_quantity' => 'required|integer|min:1',
    ]);
        $item = $request->only(['order_id', 'item_name', 'item_quantity']);
        $itemorder = $this->orderService->items($item);
            return response()->json([
                'status_code' => '0x00000000',
                 'data' => $itemorder,
    ]);
    }
    //送餐
    public function serve(Request $request)
    {
        $serve = $request->all();
        $serveorder = $this->orderService->serve($serve);
        return response()->json([
    'status_code' => '0x00000000',
    'data' => $serveorder,
]); 
    }

    //結帳
    public function checkout(Request $request)
    {
        $checkout = $request->only(['order_id']);
        $checkoutorder = $this->orderService->checkout($checkout);
        return response()->json([
    'status_code' => '0x00000000',
    'data' => $checkoutorder,
    ]); 
    }

    public function payment(Request $request)
    {
        $payment = $request->only(['order_id']);
        $paymentorder = $this->orderService->payment($payment);
            return response()->json([
    'status_code' => '0x00000000',
    'data' => $paymentorder,
    ]); 
    }

    public function kitchen()
    {
            $kitchenItem = OrderItem::where('status', '未出餐')->get();
return response()->json([
    'status_code' => '0x00000000',
    'data' => $kitchenItem,
    ]);
    }

    //收銀台：列出所有結帳中的訂單
    public function cashier()
    {
        $list = $this->orderService->checkoutList();
        return response()->json([
            'status_code' => '0x00000000',
            'data' => $list,
        ]);
    }

    //菜單：列出所有可點的品項（給點餐畫面用）
    public function menu()
    {
        $menu = Menu::orderBy('id')->get();
        return response()->json([
            'status_code' => '0x00000000',
            'data' => $menu,
        ]);
    }
}
