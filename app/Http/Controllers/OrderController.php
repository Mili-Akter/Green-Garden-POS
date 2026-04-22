<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Setting;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search ?? '';
        $date = $request->date ?? '';
        
        $orders = Order::with('user')
            ->when($search, function($query) use ($search) {
                $query->where('invoice_number', 'like', "%{$search}%");
            })
            ->when($date, function($query) use ($date) {
                $query->whereDate('created_at', $date);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('orders.index', compact('orders', 'search', 'date'));
    }

    public function show(Order $order)
    {
        $order->load(['orderItems.product', 'user']);
        return view('orders.show', compact('order'));
    }

    public function search(Request $request)
    {
        return $this->index($request);
    }

    public function printReceipt(Order $order)
    {
        $order->load(['orderItems.product', 'user']);
        
        $settings = [
            'system_name' => Setting::get('system_name', 'Green Garden POS'),
            'university_name' => Setting::get('university_name', 'Daffodil International University'),
            'address' => Setting::get('address', ''),
            'phone' => Setting::get('phone', ''),
            'currency' => Setting::get('currency', 'BDT'),
            'receipt_footer' => Setting::get('receipt_footer', 'Thank you for visiting!'),
        ];

        return view('receipt.print', compact('order', 'settings'));
    }
}