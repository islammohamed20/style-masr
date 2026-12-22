<?php

namespace App\Jobs;

use App\Models\Product;
use App\Models\SheinSyncBatch;
use App\Services\SheinBatchStockSyncService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncSheinStockBatch implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 600;

    /**
     * @param int   $batchId    Batch record id
     * @param array $productIds Chunk of product ids processed in this single job
     * @param int   $batchSize  Size of the chunk (for progress math)
     */
    public function __construct(
        public int $batchId,
        public array $productIds,
        public int $chunkSize,
    ) {}

    public function handle(SheinBatchStockSyncService $service): void
    {
        $batch = SheinSyncBatch::find($this->batchId);
        if (!$batch || !$batch->isActive()) {
            return;
        }

        foreach ($this->productIds as $productId) {
            // Stop early if the batch was externally cancelled/finished.
            $batch->refresh();
            if (!$batch->isActive()) {
                return;
            }

            $product = Product::find($productId);
            if (!$product) {
                $this->increment($batch, 'skipped');
                continue;
            }

            $sheinUrl = $service->resolveSheinUrl($product);
            if (!$sheinUrl) {
                $this->increment($batch, 'skipped');
                continue;
            }

            $parsed = $service->fetchFromShein($sheinUrl);
            if ($parsed === null) {
                $this->increment($batch, 'failed', "Product #{$productId}: unparseable / fetch failed");
                continue;
            }

            try {
                $service->persistStock($product, $parsed);
                $service->markSynced($product);
                $this->increment($batch, 'succeeded');
            } catch (\Throwable $e) {
                Log::warning('SyncSheinStockBatch persist error: ' . $e->getMessage());
                $this->increment($batch, 'failed', "Product #{$productId}: " . $e->getMessage());
            }

            // Be polite to BrightData / SHEIN — small delay between requests.
            usleep(500000); // 0.5s
        }
    }

    protected function increment(SheinSyncBatch $batch, string $field, ?string $error = null): void
    {
        $batch->increment('processed');
        $batch->increment($field);

        if ($error) {
            $errors = $batch->errors ? explode("\n", $batch->errors) : [];
            $errors[] = $error;
            $batch->errors = implode("\n", array_slice($errors, -50));
            $batch->saveQuietly();
        }

        // Finish the batch when all products are processed.
        if ($batch->processed >= $batch->total) {
            $batch->status = $batch->failed > 0 && $batch->succeeded === 0 ? 'failed'
                : ($batch->failed > 0 ? 'partial' : 'completed');
            $batch->finished_at = now();
            $batch->saveQuietly();
        }
    }
}
