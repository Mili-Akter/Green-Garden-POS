<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class PosController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', true)->get();
        $products = Product::with('category')->where('status', true)->get();
        $taxPercent = Setting::get('tax_percent', 0);
        
        return view('pos.index', compact('categories', 'products', 'taxPercent'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'items' => 'required',
            'payment_method' => 'required|in:cash,card,mobile_banking',
        ]);

        $items = json_decode($request->items, true);
        
        if (!is_array($items) || empty($items)) {
            return back()->with('error', 'Cart is empty!');
        }
        
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $taxPercent = floatval(Setting::get('tax_percent', 0));
        $tax = round($subtotal * ($taxPercent / 100), 2);
        $discount = floatval($request->discount ?? 0);
        $total = $subtotal + $tax - $discount;

        $order = Order::create([
            'invoice_number' => Order::generateInvoiceNumber(),
            'user_id' => Auth::id(),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'total' => $total,
            'payment_method' => $request->payment_method,
            'status' => 'completed',
        ]);

        foreach ($items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
                'subtotal' => $item['price'] * $item['quantity'],
            ]);
        }

        return redirect()->route('orders.show', $order->id)->with('success', 'Order placed successfully!');
    }
}