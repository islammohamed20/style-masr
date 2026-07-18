<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SheinProductVerifier
{
    public function __construct(protected OtCommerceService $otCommerce)
    {
    }

    /**
     * Verify that a product genuinely exists on SHEIN and can be ordered.
     *
     * @return array{valid: bool, reason: string, itemInfo: ?array, price?: array, images?: array, name?: string, goods_url?: string}
     */
    public function verify(string $goodsId, bool $checkSheinPage = false): array
    {
        $goodsId = trim($goodsId);
        if ($goodsId === '') {
            return $this->fail('معرف المنتج فارغ');
        }

        $this->otCommerce->clearItemCache($goodsId);

        $itemInfo = $this->otCommerce->getItemFullInfo($goodsId, 'ar');
        if (!$itemInfo || empty($itemInfo['info'])) {
            return $this->fail('المنتج غير موجود في شي إن');
        }

        $info = $itemInfo['info'];
        $returnedId = (string) ($info['goods_id'] ?? '');
        if (!$this->idsMatch($goodsId, $returnedId)) {
            return $this->fail('معرف المنتج لا يتطابق مع بيانات شي إن');
        }

        $name = trim((string) ($info['goods_name'] ?? ''));
        if (mb_strlen($name) < 3) {
            return $this->fail('اسم المنتج غير صالح');
        }

        $price = $this->extractPrice($info);
        if ($price === null) {
            return $this->fail('سعر المنتج غير متوفر على شي إن');
        }

        // Skip sold-out products
        if (($info['out_of_stock'] ?? false) === true) {
            return $this->fail('المنتج غير متوفر حالياً (Sold Out)');
        }

        $images = $this->extractImages($itemInfo);
        if (empty($images)) {
            return $this->fail('لا توجد صور للمنتج على شي إن');
        }

        $goodsUrl = trim((string) ($info['goods_url'] ?? ''));
        if (!$this->isValidSheinProductUrl($goodsUrl, $goodsId)) {
            return $this->fail('رابط المنتج على شي إن غير صالح — المنتج قد لا يكون متاحاً');
        }

        if ($checkSheinPage && !$this->sheinPageExists($goodsUrl)) {
            return $this->fail('صفحة المنتج غير متاحة على موقع شي إن');
        }

        return [
            'valid'      => true,
            'reason'     => '',
            'itemInfo'   => $itemInfo,
            'price'      => $price,
            'images'     => $images,
            'name'       => $name,
            'goods_url'  => $goodsUrl,
        ];
    }

    public function normalizeId(string $id): string
    {
        return preg_replace('/^sh-/i', '', strtolower(trim($id)));
    }

    public function extractPriceFromSearchItem(array $item): ?array
    {
        foreach (['salePrice', 'sale_price', 'retailPrice', 'retail_price'] as $key) {
            if (!empty($item[$key]['amount']) && (float) $item[$key]['amount'] > 0) {
                return [
                    'amount'   => (float) $item[$key]['amount'],
                    'currency' => $item[$key]['currency'] ?? 'SAR',
                ];
            }

            if (!empty($item[$key]) && is_numeric($item[$key])) {
                return [
                    'amount'   => (float) $item[$key],
                    'currency' => $item['currency'] ?? 'SAR',
                ];
            }
        }

        return null;
    }

    protected function idsMatch(string $requested, string $returned): bool
    {
        return $this->normalizeId($requested) === $this->normalizeId($returned);
    }

    protected function isValidSheinProductUrl(string $url, string $goodsId): bool
    {
        if ($url === '' || !str_contains(strtolower($url), 'shein.com')) {
            return false;
        }

        $numId = preg_quote($this->normalizeId($goodsId), '/');

        return (bool) preg_match('/-p-' . $numId . '\.html/i', $url);
    }

    protected function extractPrice(array $info): ?array
    {
        foreach (['sale_price', 'salePrice', 'retail_price', 'retailPrice'] as $key) {
            if (!empty($info[$key]['amount']) && (float) $info[$key]['amount'] > 0) {
                return [
                    'amount'   => (float) $info[$key]['amount'],
                    'currency' => $info[$key]['currency'] ?? 'SAR',
                ];
            }
        }

        return null;
    }

    protected function extractImages(array $itemInfo): array
    {
        $images = [];
        $info = $itemInfo['info'] ?? [];

        if (!empty($info['goods_img'])) {
            $images[] = $info['goods_img'];
        }

        foreach ($itemInfo['detail']['goods_imgs'] ?? [] as $img) {
            $url = is_array($img) ? ($img['origin_image'] ?? $img['thumbnail'] ?? '') : (string) $img;
            if ($url !== '') {
                $images[] = $url;
            }
        }

        return array_values(array_unique(array_filter($images)));
    }

    protected function sheinPageExists(string $url): bool
    {
        try {
            $response = Http::timeout(12)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                    'Accept-Language' => 'ar-SA,ar;q=0.9',
                ])
                ->get($url);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::warning('Shein page check failed', ['url' => $url, 'error' => $e->getMessage()]);

            return false;
        }
    }

    protected function fail(string $reason): array
    {
        return [
            'valid'    => false,
            'reason'   => $reason,
            'itemInfo' => null,
        ];
    }
}
