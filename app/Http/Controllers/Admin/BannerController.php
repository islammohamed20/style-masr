<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBannerRequest;
use App\Models\Banner;
use App\Services\ImageService;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function __construct(protected ImageService $imageService) {}

    public function index()
    {
        $banners = Banner::query()
            ->when(request("search"), fn($q, $s) => $q->where("title_ar", "like", "%{$s}%"))
            ->orderBy("order")
            ->latest("id")
            ->paginate(15);

        return view("admin.banners.index", compact("banners"));
    }

    public function create()
    {
        $banner = new Banner();
        return view("admin.banners.create", compact("banner"));
    }

    public function store(StoreBannerRequest $request)
    {
        $data = $request->validated();
        $data["is_active"] = $request->boolean("is_active");
        $data["image_desktop"] = $this->imageService->upload($request->file("image_desktop"), "banners");

        if ($request->hasFile("image_mobile")) {
            $data["image_mobile"] = $this->imageService->upload($request->file("image_mobile"), "banners");
        }

        $banner = Banner::create($data);

        return redirect()->route("control-style.banners.edit", $banner)->with("success", "تم إنشاء البنر بنجاح");
    }

    public function show(Banner $banner)
    {
        return view("admin.banners.show", compact("banner"));
    }

    public function edit(Banner $banner)
    {
        return view("admin.banners.edit", compact("banner"));
    }

    public function update(StoreBannerRequest $request, Banner $banner)
    {
        $data = $request->validated();
        $data["is_active"] = $request->boolean("is_active");

        if ($request->hasFile("image_desktop")) {
            $this->imageService->delete($banner->image_desktop);
            $data["image_desktop"] = $this->imageService->upload($request->file("image_desktop"), "banners");
        }

        if ($request->hasFile("image_mobile")) {
            $this->imageService->delete($banner->image_mobile);
            $data["image_mobile"] = $this->imageService->upload($request->file("image_mobile"), "banners");
        }

        $banner->update($data);

        return redirect()->route("control-style.banners.edit", $banner)->with("success", "تم تحديث البنر بنجاح");
    }

    public function destroy(Banner $banner)
    {
        $this->imageService->delete($banner->image_desktop);
        $this->imageService->delete($banner->image_mobile);
        $banner->delete();

        return redirect()->route("control-style.banners.index")->with("success", "تم حذف البنر بنجاح");
    }
}