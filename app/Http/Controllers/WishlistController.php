<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Auth::user()
            ->wishlists()
            ->with(['product.primaryImage', 'product.brand', 'variant'])
            ->latest()
            ->get();

        return view('wishlist.index', compact('wishlists'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
        ]);

        $wishlist = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->where('product_variant_id', $request->variant_id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            $message = __('تم إزالة المنتج من المفضلة');
            $action = 'removed';
        } else {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'product_variant_id' => $request->variant_id,
            ]);
            $message = __('تم إضافة المنتج إلى المفضلة');
            $action = 'added';
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'action' => $action, 'message' => $message, 'count' => Auth::user()->wishlists()->count()]);
        }

        return redirect()->back()->with('success', $message);
    }

    public function destroy(Request $request, Wishlist $wishlist)
    {
        if ($wishlist->user_id !== Auth::id()) {
            abort(403);
        }

        $wishlist->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('تم إزالة المنتج من المفضلة'),
                'count' => Auth::user()->wishlists()->count(),
            ]);
        }

        return redirect()->back()->with('success', __('تم إزالة المنتج من المفضلة'));
    }
}
