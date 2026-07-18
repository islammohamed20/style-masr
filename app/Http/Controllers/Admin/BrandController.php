<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBrandRequest;
use App\Models\Brand;
use App\Services\ImageService;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    public function __construct(protected ImageService $imageService) {}

    public function index()
    {
        $brands = Brand::query()
            ->withCount("products")
            ->when(request("search"), fn($q, $s) => $q->where("name_ar", "like", "%{$s}%"))
            ->orderBy("order")
            ->paginate(15);

        return view("admin.brands.index", compact("brands"));
    }

    public function create()
    {
        $brand = new Brand();
        return view("admin.brands.create", compact("brand"));
    }

    public function store(StoreBrandRequest $request)
    {
        $data = $request->validated();
        $data["slug"] = $data["slug"] ?? Str::slug($data["name_ar"]);
        $data["is_active"] = $request->boolean("is_active");
        $data["is_featured"] = $request->boolean("is_featured");
        $data["is_local"] = $request->boolean("is_local");

        if ($request->hasFile("logo")) {
            $data["logo"] = $this->imageService->upload($request->file("logo"), "brands/logos");
        }
        if ($request->hasFile("banner")) {
            $data["banner"] = $this->imageService->upload($request->file("banner"), "brands/banners");
        }

        $brand = Brand::create($data);

        return redirect()->route("control-style.brands.edit", $brand)->with("success", "تم إنشاء الماركة بنجاح");
    }

    public function show(Brand $brand)
    {
        return view("admin.brands.show", compact("brand"));
    }

    public function edit(Brand $brand)
    {
        return view("admin.brands.edit", compact("brand"));
    }

    public function update(StoreBrandRequest $request, Brand $brand)
    {
        $data = $request->validated();
        $data["slug"] = $data["slug"] ?: $brand->slug ?: Str::slug($data["name_ar"]);
        $data["is_active"] = $request->boolean("is_active");
        $data["is_featured"] = $request->boolean("is_featured");
        $data["is_local"] = $request->boolean("is_local");

        if ($request->hasFile("logo")) {
            if ($brand->logo) {
                $this->imageService->delete($brand->logo);
            }
            $data["logo"] = $this->imageService->upload($request->file("logo"), "brands/logos");
        }
        if ($request->hasFile("banner")) {
            if ($brand->banner) {
                $this->imageService->delete($brand->banner);
            }
            $data["banner"] = $this->imageService->upload($request->file("banner"), "brands/banners");
        }

        $brand->update($data);

        return redirect()->route("control-style.brands.edit", $brand)->with("success", "تم تحديث الماركة بنجاح");
    }

    public function destroy(Brand $brand)
    {
        if ($brand->products()->exists()) {
            return redirect()->back()->with("error", "لا يمكن حذف ماركة تحتوي على منتجات");
        }
        if ($brand->logo) {
            $this->imageService->delete($brand->logo);
        }
        if ($brand->banner) {
            $this->imageService->delete($brand->banner);
        }
        $brand->delete();
        return redirect()->route("control-style.brands.index")->with("success", "تم حذف الماركة بنجاح");
    }
}