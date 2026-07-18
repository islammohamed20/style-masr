<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ url("/") }}</loc>
        <priority>1.0</priority>
        <changefreq>daily</changefreq>
    </url>
    <url>
        <loc>{{ url("/products") }}</loc>
        <priority>0.9</priority>
        <changefreq>daily</changefreq>
    </url>
    @foreach($products as $product)
    <url>
        <loc>{{ url("/product/" . $product->slug) }}</loc>
        <lastmod>{{ $product->updated_at->tz("Africa/Cairo")->format("Y-m-d") }}</lastmod>
        <priority>0.8</priority>
        <changefreq>weekly</changefreq>
    </url>
    @endforeach
    @foreach($categories as $category)
    <url>
        <loc>{{ url("/products?category=" . $category->slug) }}</loc>
        <lastmod>{{ $category->updated_at->tz("Africa/Cairo")->format("Y-m-d") }}</lastmod>
        <priority>0.7</priority>
        <changefreq>weekly</changefreq>
    </url>
    @endforeach
    @foreach($pages as $page)
    <url>
        <loc>{{ url("/page/" . $page->slug) }}</loc>
        <lastmod>{{ $page->updated_at->tz("Africa/Cairo")->format("Y-m-d") }}</lastmod>
        <priority>0.5</priority>
        <changefreq>monthly</changefreq>
    </url>
    @endforeach
</urlset>