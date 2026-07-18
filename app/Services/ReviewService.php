<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Support\Facades\Auth;

class ReviewService extends BaseService
{
    public function createReview(array $data): ProductReview|array
    {
        $product = Product::findOrFail($data["product_id"]);

        $existingReview = ProductReview::where("user_id", Auth::id())
            ->where("product_id", $product->id)
            ->first();

        if ($existingReview) {
            return $this->errorResponse("لقد قمت بتقييم هذا المنتج بالفعل");
        }

        $review = ProductReview::create([
            "product_id" => $product->id,
            "user_id" => Auth::id(),
            "order_id" => $data["order_id"] ?? null,
            "rating" => $data["rating"],
            "title" => $data["title"] ?? null,
            "comment" => $data["comment"],
            "is_approved" => false,
            "is_verified_purchase" => $this->isVerifiedPurchase($product->id),
        ]);

        $this->updateProductRating($product);

        return $review;
    }

    public function approveReview(ProductReview $review): void
    {
        $review->update(["is_approved" => true]);
        $this->updateProductRating($review->product);
    }

    public function deleteReview(ProductReview $review): void
    {
        $product = $review->product;
        $review->delete();
        $this->updateProductRating($product);
    }

    public function updateProductRating(Product $product): void
    {
        $avg = $product->approvedReviews()->avg("rating");
        $count = $product->approvedReviews()->count();

        $product->update([
            "rating" => $avg ?? 0,
            "reviews_count" => $count,
        ]);
    }

    private function isVerifiedPurchase(int $productId): bool
    {
        return Auth::user()->orders()
            ->whereHas("items", fn($q) => $q->where("product_id", $productId))
            ->exists();
    }
}