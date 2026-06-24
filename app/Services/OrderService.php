<?php

namespace App\Services;

use App\Repositories\OrderRepository;
use App\Repositories\OrderItemRepository; 
use App\Models\OrderItem;
use App\Models\Order;
use App\Models\Menu;


class OrderService
{
    // 建構子注入
    public function __construct(
        protected OrderRepository $orderRepository,
        protected OrderItemRepository $orderItemRepository,
    ) {
    }


    //客人入座
    public function start(array $attributes)
    {
        $attributes['order_time'] = now()->format('H:i:s'); 
        $attributes['status'] = '點餐中';                   
        $attributes['total_price'] = 0;         

        $startorder = $this->orderRepository->create($attributes);
            return $startorder;
    }

//記錄點餐
        public function items(array $attributes)
    {
    $menu = Menu::where('name', $attributes['item_name'])->first();
     $attributes['price'] = $menu->price;
    $itemorder = $this->orderItemRepository->create($attributes);
        return $itemorder;
    }

//送餐
    public function serve(array $attributes)
    {
         $id = $attributes['id'];
            $serve = OrderItem::find($id);
            $serve->status = '已出餐';
            $serve->save();
            $orderId = $serve->order_id;
    $not_served = OrderItem::where('order_id', $orderId)
        ->where('status', '未出餐')
         ->count();
    if ($not_served === 0)  {
    $order = Order::find($orderId);
    $order->status = '完成';
    $order->save();
    }
           return $serve;
    }

//結帳

    public function checkout(array $attributes)
    {
        $orderId = $attributes['order_id'];
        $not_checkout = OrderItem::where('order_id', $orderId)
            ->where('status', '未出餐')
            ->count();
        if ($not_checkout > 0) {
            abort(400, "還有 {$not_checkout} 筆餐點還沒出，不能結帳");
        }

        $amount = 0;
        foreach (OrderItem::where('order_id', $orderId)->get() as $item) {
            $amount += $item->price * $item->item_quantity;
        }

        $order = Order::find($orderId);
        $order->status = '結帳中';
        $order->total_price = $amount;
        $order->save();

        return $order;
    }

//收款
    public function payment(array $attributes)
    {
        $orderId = $attributes['order_id'];

        $order = Order::find($orderId);
        if ($order->status !== '結帳中') {
     abort(400, '這張訂單不是結帳中，不能收款');
        }
        $order->status = '已付款';
     $order->save();
        $items = OrderItem::where('order_id', $orderId)->get();

        return [
            'order_id'    => $order->id,
            'table_no'    => $order->table_no,
            'items'       => $items,
            'total_price' => $order->total_price,
        ];
    }
    public function checkoutList()
    {
        return Order::where('status', '結帳中')->get();
    }
}