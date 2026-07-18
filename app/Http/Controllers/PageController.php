<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show($slug)
    {
        $page = Page::where("slug", $slug)->where("is_active", true)->firstOrFail();
        return view("page", compact("page"));
    }
}