<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc><?php echo e(url("/")); ?></loc>
        <priority>1.0</priority>
        <changefreq>daily</changefreq>
    </url>
    <url>
        <loc><?php echo e(url("/products")); ?></loc>
        <priority>0.9</priority>
        <changefreq>daily</changefreq>
    </url>
    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <url>
        <loc><?php echo e(url("/product/" . $product->slug)); ?></loc>
        <lastmod><?php echo e($product->updated_at->tz("Africa/Cairo")->format("Y-m-d")); ?></lastmod>
        <priority>0.8</priority>
        <changefreq>weekly</changefreq>
    </url>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <url>
        <loc><?php echo e(url("/products?category=" . $category->slug)); ?></loc>
        <lastmod><?php echo e($category->updated_at->tz("Africa/Cairo")->format("Y-m-d")); ?></lastmod>
        <priority>0.7</priority>
        <changefreq>weekly</changefreq>
    </url>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <url>
        <loc><?php echo e(url("/page/" . $page->slug)); ?></loc>
        <lastmod><?php echo e($page->updated_at->tz("Africa/Cairo")->format("Y-m-d")); ?></lastmod>
        <priority>0.5</priority>
        <changefreq>monthly</changefreq>
    </url>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</urlset><?php /**PATH /var/www/style-masr/resources/views/sitemap.blade.php ENDPATH**/ ?>