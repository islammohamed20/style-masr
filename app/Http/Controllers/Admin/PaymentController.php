<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Order::whereIn('payment_status', ['paid', 'failed', 'refunded', 'pending'])
            ->with('user:id,name,email')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $totalRevenue = Order::where('payment_status', 'paid')->sum('total');
        $pendingAmount = Order::where('payment_status', 'pending')->sum('total');

        return view('admin.payments.index', compact('payments', 'totalRevenue', 'pendingAmount'));
    }

    public function show(Order $payment)
    {
        $payment->load('user:id,name,email', 'items.product:id,name_ar,name_en,slug');
        return view('admin.payments.show', compact('payment'));
    }
}
