<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Services\SheinProductVerifier;
use App\Services\SheinUrlParser;
use Illuminate\Console\Command;

class PurgeInvalidSheinProducts extends Command
{
    protected $signature = 'shein:purge-invalid
                            {--check-page : تحقق من صفحة المنتج على موقع شي إن (أبطأ لكن أدق)}
                            {--wrong-category : إخفاء المنتجات التي لا تطابق رابط تصنيف شي إن}
                            {--delete : حذف المنتجات غير الصالحة بدلاً من إخفائها فقط}';

    protected $description = 'إزالة أو إخفاء منتجات SHEIN غير الموجودة فعلياً على شي إن';

    public function handle(SheinProductVerifier $verifier): int
    {
        $checkPage = (bool) $this->option('check-page');
        $wrongCategory = (bool) $this->option('wrong-category');
        $delete = (bool) $this->option('delete');

        $products = Product::with('category')->where('sku', 'like', 'SHEIN-%')->get();
        $this->info("فحص {$products->count()} منتج SHEIN...");

        $invalid = 0;
        $valid = 0;

        foreach ($products as $product) {
            $goodsId = str_replace('SHEIN-', '', $product->sku);
            $reason = null;

            if (!$wrongCategory) {
                $result = $verifier->verify($goodsId, $checkPage);
                if ($result['valid']) {
                    $valid++;
                    continue;
                }
                $reason = $result['reason'];
            } else {
                $sheinUrl = $product->category?->shein_category_url ?? $product->category?->shein_url ?? '';
                $keywords = SheinUrlParser::extractCategoryKeywords($sheinUrl);
                $name = $product->name_ar ?: $product->name_en ?: '';

                if ($keywords && !SheinUrlParser::productMatchesCategory($name, $keywords)) {
                    $reason = 'لا ينتمي لتصنيف شي إن: ' . ($product->category?->name_ar ?? '—');
                } else {
                    $valid++;
                    continue;
                }
            }

            $invalid++;
            $this->warn("  ✗ {$goodsId}: {$reason}");

            if ($delete) {
                $product->images()->delete();
                $product->delete();
            } else {
                $product->update([
                    'is_active' => false,
                    'status'    => 'draft',
                ]);
            }
        }

        $action = $delete ? 'حُذف' : 'أُخفِي';
        $this->info("النتيجة: {$valid} صالح، {$invalid} غير صالح ({$action})");

        return 0;
    }
}
