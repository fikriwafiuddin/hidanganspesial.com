<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('orderItems')->get();
        $menus = Menu::all();

        return view('order.index', compact('orders', 'menus'));
    }

    public function show($id)
    {
        $order = Order::with('orderItems.menu')->findOrFail($id);
        return view('order.detail', compact('order'));
    }

    public function store(Request $request)
    {
        $menu = Menu::findOrFail($request['menu_id']);
        $totalAmount = $menu['price'] * $request['quantity'];
        $order = Order::create(['total_amount' => $totalAmount]);
        $orderItem = OrderItem::create([
            'menu_id' => $request['menu_id'],
            'price' => $menu['price'],
            'quantity' => $request['quantity'],
            'order_id' => $order->id
        ]);

        return redirect()->back();
    }

    public function destroy($id)
    {
        $order = Order::findOrFail();
        $order->delete();

        return redirect()->back();
    }
}
