<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Product;
use App\Services\ReviewService;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function __construct(protected ReviewService $reviewService)
    {
        $this->middleware("auth");
    }

    public function store(StoreReviewRequest $request)
    {
        $result = $this->reviewService->createReview($request->validated());

        if ($result instanceof \App\Models\ProductReview) {
            return redirect()->back()->with("success", "تم إضافة تقييمك بنجاح. سيظهر بعد المراجعة.");
        }

        return redirect()->back()->with("error", $result["message"]);
    }

    public function destroy(Product $product)
    {
        $review = \App\Models\ProductReview::where("product_id", $product->id)
            ->where("user_id", Auth::id())
            ->firstOrFail();

        $this->reviewService->deleteReview($review);

        return redirect()->back()->with("success", "تم حذف التقييم");
    }
}