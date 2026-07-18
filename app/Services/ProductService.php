<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductService extends BaseService
{
    public function createProduct(array $data, ?array $images = null): Product
    {
        if (empty($data["slug"])) {
            $data["slug"] = Str::slug($data["name_ar"]);
        }

        $product = Product::create($data);

        if ($images) {
            $this->handleImages($product, $images);
        }

        return $product;
    }

    public function updateProduct(Product $product, array $data, ?array $images = null): Product
    {
        if (empty($data["slug"])) {
            $data["slug"] = Str::slug($data["name_ar"]);
        }

        $product->update($data);

        if ($images) {
            $this->handleImages($product, $images);
        }

        return $product;
    }

    public function deleteProduct(Product $product): void
    {
        foreach ($product->images as $image) {
            $this->deleteImageFile($image);
            $image->delete();
        }
        $product->delete();
    }

    public function handleImages(Product $product, array $images): void
    {
        $hasPrimary = $product->images()->where("is_primary", true)->exists();

        foreach ($images as $index => $file) {
            $path = $file->store("products", "public");

            ProductImage::create([
                "product_id" => $product->id,
                "image_path" => $path,
                "thumbnail_path" => $path,
                "order" => $product->images()->count() + $index,
                "is_primary" => !$hasPrimary && $index === 0,
            ]);
        }
    }

    public function deleteProductImages(Product $product, array $imageIds): void
    {
        $images = ProductImage::where("product_id", $product->id)
            ->whereIn("id", $imageIds)
            ->get();

        foreach ($images as $image) {
            $this->deleteImageFile($image);
            $image->delete();
        }

        $hasPrimary = $product->images()->where("is_primary", true)->exists();
        if (!$hasPrimary) {
            $newPrimary = ProductImage::where("product_id", $product->id)->orderBy("order")->first();
            if ($newPrimary) {
                $newPrimary->update(["is_primary" => true]);
            }
        }
    }

    private function deleteImageFile(ProductImage $image): void
    {
        if ($image->image_path && Storage::disk("public")->exists($image->image_path)) {
            Storage::disk("public")->delete($image->image_path);
        }
        if ($image->thumbnail_path && $image->thumbnail_path !== $image->image_path
            && Storage::disk("public")->exists($image->thumbnail_path)) {
            Storage::disk("public")->delete($image->thumbnail_path);
        }
    }

    public function setPrimaryImage(Product $product, int $imageId): void
    {
        ProductImage::where("product_id", $product->id)->update(["is_primary" => false]);
        ProductImage::where("id", $imageId)->where("product_id", $product->id)->update(["is_primary" => true]);
    }
}