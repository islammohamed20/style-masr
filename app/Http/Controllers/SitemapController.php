<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Page;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index()
    {
        $products = Cache::remember("sitemap_products", 3600, function () {
            return Product::where("is_active", true)
                ->where("status", "published")
                ->select("slug", "updated_at")
                ->get();
        });

        $categories = Cache::remember("sitemap_categories", 3600, function () {
            return Category::where("is_active", true)
                ->select("slug", "updated_at")
                ->get();
        });

        $pages = Cache::remember("sitemap_pages", 3600, function () {
            return Page::where("is_active", true)->select("slug", "updated_at")->get();
        });

        return response()->view("sitemap", compact("products", "categories", "pages"))
            ->header("Content-Type", "application/xml");
    }
}