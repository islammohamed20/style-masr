<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Support\SupplierText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SupplierHiddenTest extends TestCase
{
    use RefreshDatabase;

    private const SUPPLIER = '/shein|شي ?[إا]ن(?!\p{L})/iu';

    public function test_text_is_cleaned_without_touching_other_words(): void
    {
        foreach ([
            'SHEIN Najma Elegant Dress' => 'Najma Elegant Dress',
            'أحذية بالية شبكية | شي إن' => 'أحذية بالية شبكية',
            'Product from SHEIN' => '',
            'منتج SHEIN' => 'منتج',
            'اكتشفوا أحدث أحذية بالية في شي إن، وتسوقوا أحذية. شحن مجاني للطلبات SAR199+ للسعودية.' => 'أحذية بالية',
            'Discover the latest the Abaya at SHEIN, shop weekly. Free Shipping over SAR199' => 'Abaya',
            'فستان مشي إنجليزي' => 'فستان مشي إنجليزي',
        ] as $text => $clean) {
            $this->assertSame($clean, SupplierText::clean($text));
        }
    }

    public function test_customers_never_see_the_supplier(): void
    {
        $this->withoutVite();
        $category = Category::create(['slug' => 'c', 'name_ar' => 'ف', 'name_en' => 'C', 'is_active' => true]);
        $product = Product::create(['sku' => 'SHEIN-123', 'name_ar' => 'x', 'name_en' => 'x', 'slug' => 'd', 'price' => 300,
            'category_id' => $category->id, 'stock_quantity' => 10, 'is_active' => true, 'status' => 'published']);
        // A row saved before the cleaning existed.
        DB::table('products')->where('id', $product->id)->update(['name_ar' => 'فستان | شي إن', 'name_en' => 'SHEIN Dress',
            'description_ar' => 'اكتشفوا أحدث فستان في شي إن، وتسوقوا', 'description_en' => 'Product from SHEIN']);

        foreach (['ar', 'en'] as $locale) {
            $this->get('/language/'.$locale);
            foreach (['/', '/products', '/product/d'] as $url) {
                $this->assertDoesNotMatchRegularExpression(self::SUPPLIER, $this->get($url)->assertOk()->getContent(), "$locale $url");
            }
        }
        $this->assertDoesNotMatchRegularExpression(self::SUPPLIER, $this->get('/api/live-product/'.$product->id)->getContent());
        $this->post('/cart/add', ['product_id' => $product->id, 'quantity' => 1]);
        $this->assertDoesNotMatchRegularExpression(self::SUPPLIER, $this->get('/cart')->assertOk()->getContent());
        $this->assertDoesNotMatchRegularExpression(self::SUPPLIER, $this->get('/checkout')->assertOk()->getContent());

        $this->get('/shein')->assertRedirect('/products');
        $this->get('/shein/product/123')->assertRedirect(route('products.show', 'd'));
        $this->get('/shein/product/9')->assertRedirect(route('products.index'));
        DB::table('products')->where('id', $product->id)->update(['slug' => 'shein-sh-5-ab']);
        $this->artisan('products:hide-supplier')->assertSuccessful();
        $this->assertSame('sm-5-ab', $product->refresh()->slug);
        $this->get('/product/shein-sh-5-ab')->assertRedirect('/product/sm-5-ab');
        $this->get('/product/sm-5-ab')->assertOk();
        $this->assertSame('sm-7-x', (new Product(['slug' => 'shein-7-x']))->slug);

        $this->post('/shein/cart/add', ['item_id' => '1', 'name' => 'x', 'price' => 0, 'quantity' => 1])->assertNotFound();
    }
}
