<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCouponRequest;
use App\Models\Coupon;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::query()
            ->when(request("search"), fn($q, $s) => $q->where("code", "like", "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view("admin.coupons.index", compact("coupons"));
    }

    public function create()
    {
        $coupon = new Coupon();
        return view("admin.coupons.create", compact("coupon"));
    }

    public function store(StoreCouponRequest $request)
    {
        $data = $request->validated();
        $data["code"] = strtoupper($data["code"]);
        $data["is_active"] = $request->boolean("is_active");

        $coupon = Coupon::create($data);

        return redirect()->route("control-style.coupons.edit", $coupon)->with("success", "تم إنشاء الكوبون بنجاح");
    }

    public function show(Coupon $coupon)
    {
        return view("admin.coupons.show", compact("coupon"));
    }

    public function edit(Coupon $coupon)
    {
        return view("admin.coupons.edit", compact("coupon"));
    }

    public function update(StoreCouponRequest $request, Coupon $coupon)
    {
        $data = $request->validated();
        $data["code"] = strtoupper($data["code"]);
        $data["is_active"] = $request->boolean("is_active");

        $coupon->update($data);

        return redirect()->route("control-style.coupons.edit", $coupon)->with("success", "تم تحديث الكوبون بنجاح");
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return redirect()->route("control-style.coupons.index")->with("success", "تم حذف الكوبون بنجاح");
    }
}