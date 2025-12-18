<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $newOrders = Order::where('status', 'pending')->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $inProcessOrders = Order::where('status', 'processing')->count();
        $completedOrders = Order::where('status', 'completed')->count();

        return view('admin.dashboard', compact('newOrders', 'pendingOrders', 'inProcessOrders', 'completedOrders'));
    }
}
