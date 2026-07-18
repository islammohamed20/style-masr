<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function __construct(protected ImageService $imageService) {}

    public function index()
    {
        $categories = Category::with("parent:id,name_ar")
            ->withCount("products")
            ->orderBy("order")
            ->paginate(15);

        return view("admin.categories.index", compact("categories"));
    }

    public function create()
    {
        $parentCategories = Category::whereNull("parent_id")->orderBy("name_ar")->get();
        $category = new Category();
        return view("admin.categories.create", compact("parentCategories", "category"));
    }

    public function store(StoreCategoryRequest $request)
    {
        $data = $request->validated();
        $data["slug"] = $data["slug"] ?? Str::slug($data["name_ar"]);
        $data["is_active"] = $request->boolean("is_active");
        $data["is_featured"] = $request->boolean("is_featured");
        $data["shein_fetch_method"] = $data["shein_fetch_method"] ?? 'none';
        $data["shein_fetch_limit"] = $data["shein_fetch_limit"] ?? 50;
        $data["shein_default_stock"] = $data["shein_default_stock"] ?? 100;
        $data["show_in_homepage"] = $request->boolean("show_in_homepage");
        $data["homepage_section"] = $data["homepage_section"] ?? 'new_arrivals';
        $data["homepage_product_count"] = $data["homepage_product_count"] ?? 8;
        $data["traffic_auto_import"] = $request->boolean("traffic_auto_import");
        $data["traffic_keywords"] = $data["traffic_keywords"] ?? null;
        $data["traffic_max_products"] = $data["traffic_max_products"] ?? 50;
        $data["traffic_default_stock"] = $data["traffic_default_stock"] ?? 100;

        if ($request->hasFile("image")) {
            $data["image"] = $this->imageService->upload($request->file("image"), "categories");
        }

        $category = Category::create($data);

        return redirect()->route("control-style.categories.edit", $category)->with("success", "╪ز┘à ╪ح┘╪┤╪د╪ة ╪د┘╪ز╪╡┘┘è┘ ╪ذ┘╪ش╪د╪ص");
    }

    public function show(Category $category)
    {
        $category->load("parent", "children", "products");
        return view("admin.categories.show", compact("category"));
    }

    public function edit(Category $category)
    {
        $parentCategories = Category::whereNull("parent_id")->where("id", "!=", $category->id)->orderBy("name_ar")->get();
        return view("admin.categories.edit", compact("category", "parentCategories"));
    }

    public function update(StoreCategoryRequest $request, Category $category)
    {
        $data = $request->validated();
        $data["slug"] = $data["slug"] ?: $category->slug ?: Str::slug($data["name_ar"]);
        
        // Handle boolean fields
        $data["is_active"] = $request->boolean("is_active");
        $data["is_featured"] = $request->boolean("is_featured");
        
        // Handle shein fields
        $data["shein_fetch_method"] = $data["shein_fetch_method"] ?? 'none';
        $data["shein_url"] = $data["shein_url"] ?? null;
        $data["shein_category_id"] = $data["shein_category_id"] ?? null;
        $data["shein_fetch_limit"] = $data["shein_fetch_limit"] ?? 50;
        $data["shein_category_url"] = $data["shein_category_url"] ?? null;
        $data["shein_max_products"] = $data["shein_max_products"] ?? 20;
        $data["shein_default_stock"] = $data["shein_default_stock"] ?? 100;
        $data["show_in_homepage"] = $request->boolean("show_in_homepage");
        $data["homepage_section"] = $data["homepage_section"] ?? 'new_arrivals';
        $data["homepage_product_count"] = $data["homepage_product_count"] ?? 8;
        $data["traffic_auto_import"] = $request->boolean("traffic_auto_import");
        $data["traffic_keywords"] = $data["traffic_keywords"] ?? null;
        $data["traffic_max_products"] = $data["traffic_max_products"] ?? 50;
        $data["traffic_default_stock"] = $data["traffic_default_stock"] ?? 100;

        if ($request->hasFile("image")) {
            if ($category->image) {
                $this->imageService->delete($category->image);
            }
            $data["image"] = $this->imageService->upload($request->file("image"), "categories");
        }

        $category->update($data);

        return redirect()->route("control-style.categories.edit", $category)->with("success", "╪ز┘à ╪ز╪ص╪»┘è╪س ╪د┘╪ز╪╡┘┘è┘ ╪ذ┘╪ش╪د╪ص");
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return redirect()->back()->with("error", "┘╪د ┘è┘à┘â┘ ╪ص╪░┘ ╪ز╪╡┘┘è┘ ┘è╪ص╪ز┘ê┘è ╪╣┘┘ë ┘à┘╪ز╪ش╪د╪ز");
        }
        if ($category->children()->exists()) {
            return redirect()->back()->with("error", "┘╪د ┘è┘à┘â┘ ╪ص╪░┘ ╪ز╪╡┘┘è┘ ┘è╪ص╪ز┘ê┘è ╪╣┘┘ë ╪ز╪╡┘┘è┘╪د╪ز ┘╪▒╪╣┘è╪ر");
        }
        if ($category->image) {
            $this->imageService->delete($category->image);
        }
        $category->delete();
        return redirect()->route("control-style.categories.index")->with("success", "╪ز┘à ╪ص╪░┘ ╪د┘╪ز╪╡┘┘è┘ ╪ذ┘╪ش╪د╪ص");
    }

    public function toggleActive(Category $category)
    {
        $category->update(['is_active' => ! $category->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $category->is_active,
            'message' => $category->is_active ? '╪ز┘à ╪ز┘╪┤┘è╪╖ ╪د┘╪ز╪╡┘┘è┘' : '╪ز┘à ╪ز╪╣╪╖┘è┘ ╪د┘╪ز╪╡┘┘è┘',
        ]);
    }

    public function fetchSheinProducts(Category $category)
    {
        if (!$category->shein_category_url) {
            return back()->with('error', 'لم يتم تحديد رابط SHEIN لهذا التصنيف');
        }

        try {
            \Artisan::call('shein:fetch-category', ['categoryId' => $category->id]);
            
            return back()->with('success', 'تم جلب المنتجات من SHEIN بنجاح!');
        } catch (\Exception $e) {
            \Log::error('Error fetching SHEIN products: ' . $e->getMessage());
            return back()->with('error', 'حدث خطأ أثناء جلب المنتجات: ' . $e->getMessage());
        }
    }
}
