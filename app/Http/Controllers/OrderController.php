<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of the user's orders.
     */
    public function index()
    {
        $orders = Auth::user()->orders()
            ->with(['items.product.primaryImage'])
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        // Ensure the user owns this order
        if ($order->user_id !== Auth::id()) {
            abort(403, 'غير مصرح لك بعرض هذا الطلب.');
        }

        $order->load(['items.product.primaryImage', 'items.variant']);

        return view('orders.show', compact('order'));
    }
}
