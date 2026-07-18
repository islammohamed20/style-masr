<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Attribute;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\ProductService;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function __construct(protected ProductService $productService) {}

    public function index()
    {
        $products = Product::query()
            ->with(["category:id,name_ar", "brand:id,name_ar", "images", "sheinProduct"])
            ->when(request("search"), function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where("name_ar", "like", "%{$search}%")
                        ->orWhere("name_en", "like", "%{$search}%")
                        ->orWhere("sku", "like", "%{$search}%")
                        ->orWhere("slug", "like", "%{$search}%");
                });
            })
            ->when(request("status"), fn($query, $status) => $query->where("status", $status))
            ->when(request("category"), fn($query, $category) => $query->where("category_id", $category))
            ->latest()
            ->paginate(min((int) request('per_page', 50), 100))
            ->withQueryString();

        $categories = Category::where("is_active", true)->orderBy("name_ar")->get(["id", "name_ar"]);

        return view("admin.products.index", compact("products", "categories"));
    }

    public function create()
    {
        $categories = Category::orderBy("name_ar")->get(["id", "name_ar"]);
        $brands = Brand::orderBy("name_ar")->get(["id", "name_ar"]);
        $attributes = Attribute::with(["values" => fn($q) => $q->orderBy("order")])->where("is_visible", true)->orderBy("order")->get();
        $product = new Product();

        return view("admin.products.create", compact("categories", "brands", "attributes", "product"));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $data["manage_stock"] = $request->boolean("manage_stock");
        $data["is_featured"] = $request->boolean("is_featured");
        $data["is_new"] = $request->boolean("is_new");
        $data["new_expires_at"] = $request->input("new_expires_at") ?: null;
        $data["is_bestseller"] = $request->boolean("is_bestseller");
        $data["is_active"] = $request->boolean("is_active");
        $data["tags"] = $this->normalizeTags($request->input("tags"));

        if (!$data["is_new"]) {
            $data["new_expires_at"] = null;
        }

        if (!empty($data["new_expires_at"]) && Carbon::parse($data["new_expires_at"])->isPast()) {
            $data["is_new"] = false;
        }

        $product = $this->productService->createProduct($data, $request->file("images"));

        // Sync attributes
        $this->syncAttributes($product, $request->input("attributes", []));

        return redirect()->route("control-style.products.edit", $product)->with("success", "تم إنشاء المنتج بنجاح");
    }

    public function show(Product $product)
    {
        $product->load(["category:id,name_ar", "brand:id,name_ar", "images", "sheinProduct"]);
        return view("admin.products.show", compact("product"));
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy("name_ar")->get(["id", "name_ar"]);
        $brands = Brand::orderBy("name_ar")->get(["id", "name_ar"]);
        $attributes = Attribute::with(["values" => fn($q) => $q->orderBy("order")])->where("is_visible", true)->orderBy("order")->get();
        $product->load(["images", "variants"]);
        $variantsJson = json_encode($product->variants->toArray());

        return view("admin.products.edit", compact("product", "categories", "brands", "attributes", "variantsJson"));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $data["manage_stock"] = $request->boolean("manage_stock");
        $data["is_featured"] = $request->boolean("is_featured");
        $data["is_new"] = $request->boolean("is_new");
        $data["new_expires_at"] = $request->input("new_expires_at") ?: null;
        $data["is_bestseller"] = $request->boolean("is_bestseller");
        $data["is_active"] = $request->boolean("is_active");
        $data["tags"] = $this->normalizeTags($request->input("tags"));

        if (!$data["is_new"]) {
            $data["new_expires_at"] = null;
        }

        if (!empty($data["new_expires_at"]) && Carbon::parse($data["new_expires_at"])->isPast()) {
            $data["is_new"] = false;
        }

        // Product stock is variant-driven when variants exist.
        if ($product->variants()->exists()) {
            $data["stock_quantity"] = (int) $product->variants()->sum("stock_quantity");
        }

        $this->productService->updateProduct($product, $data, $request->file("images"));

        // Sync attributes
        $this->syncAttributes($product, $request->input("attributes", []));

        if ($request->has("delete_images")) {
            $this->productService->deleteProductImages($product, $request->input("delete_images"));
        }

        if ($request->has("primary_image")) {
            $this->productService->setPrimaryImage($product, $request->input("primary_image"));
        }

        return redirect()->route("control-style.products.edit", $product)->with("success", "تم تحديث المنتج بنجاح");
    }

    public function destroy(Product $product)
    {
        $this->productService->deleteProduct($product);
        return redirect()->route("control-style.products.index")->with("success", "تم حذف المنتج بنجاح");
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids)) {
            return redirect()->route('control-style.products.index')->with('error', 'لم يتم تحديد أي منتجات');
        }

        Product::whereIn('id', $ids)->delete();
        return redirect()->route('control-style.products.index')->with('success', 'تم حذف ' . count($ids) . ' منتج بنجاح');
    }


    private function syncAttributes(Product $product, array $attributeData): void
    {
        $product->attributes()->detach();
        foreach ($attributeData as $attributeId => $valueIds) {
            if (is_array($valueIds)) {
                foreach ($valueIds as $valueId) {
                    $product->attributes()->attach($valueId, [
                        "attribute_id" => $attributeId,
                    ]);
                }
            }
        }
    }

    private function normalizeTags(?string $tags): ?array
    {
        if (!$tags) return null;
        $normalized = collect(explode(",", $tags))
            ->map(fn($tag) => trim($tag))
            ->filter()->unique()->values()->all();
        return empty($normalized) ? null : $normalized;
    }
}
