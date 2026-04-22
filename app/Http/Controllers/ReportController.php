<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->type ?? 'daily';
        
        if ($type === 'monthly') {
            $startDate = $request->start_date ?? Carbon::now()->format('Y-m');
            $endDate = $request->end_date ?? '01';
        } else {
            $startDate = $request->start_date ?? Carbon::today()->toDateString();
            $endDate = $request->end_date ?? Carbon::today()->toDateString();
        }

        $query = Order::where('status', 'completed');

        if ($type === 'daily') {
            $query->whereDate('created_at', $startDate);
        } elseif ($type === 'monthly') {
            $parts = explode('-', $startDate);
            if (count($parts) === 2) {
                $query->whereYear('created_at', $parts[0])
                      ->whereMonth('created_at', $parts[1]);
            }
        } elseif ($type === 'range') {
            $query->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();
        $totalSales = $orders->sum('total');
        $totalOrders = $orders->count();

        return view('reports.index', compact('orders', 'totalSales', 'totalOrders', 'type', 'startDate', 'endDate'));
    }
}