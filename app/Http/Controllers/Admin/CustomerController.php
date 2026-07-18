<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::where('is_admin', false)
            ->withCount('orders')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer)
    {
        if ($customer->is_admin) {
            abort(404);
        }
        $customer->loadCount('orders');
        $customer->load(['orders' => function ($q) {
            $q->latest()->limit(10);
        }]);

        $totalSpent = $customer->orders()->where('payment_status', 'paid')->sum('total');
        $orderCount = $customer->orders()->count();

        return view('admin.customers.show', compact('customer', 'totalSpent', 'orderCount'));
    }
}
