<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Takes the supplier's name out of product addresses and picture file names that were
 * saved before new ones stopped using it. Nothing is deleted: pictures get a second name
 * next to the old one, and old product addresses redirect (ProductController::show).
 */
class HideSupplier extends Command
{
    protected $signature = 'products:hide-supplier {--dry-run : Only count what would change}';

    protected $description = "Remove the supplier's name from product URLs and image file names";

    private const PICTURES = ['product_images' => ['image_path', 'thumbnail_path'], 'product_variants' => ['image'], 'product_color_images' => ['image_path']];

    public function handle(): int
    {
        $dry = $this->option('dry-run');

        $slugs = DB::table('products')->where('slug', 'like', 'shein-%')->pluck('slug', 'id');
        foreach ($dry ? [] : $slugs as $id => $slug) {
            DB::table('products')->where('id', $id)->update(['slug' => preg_replace('/^shein-(sh-)?/', 'sm-', $slug)]);
        }

        $changed = $missing = 0;
        foreach (self::PICTURES as $table => $columns) {
            foreach (array_filter($columns, fn ($c) => DB::getSchemaBuilder()->hasColumn($table, $c)) as $column) {
                foreach (DB::table($table)->where($column, 'like', 'products/shein%')->pluck($column, 'id') as $id => $old) {
                    $new = preg_replace('#^products/shein([-_])(sh-)?#', 'products/sm$1', $old);
                    if ($dry || $this->giveSecondName($old, $new)) {
                        $changed++;
                        $dry || DB::table($table)->where('id', $id)->update([$column => $new]);
                    } else {
                        $missing++;
                        $this->warn("Left as it is, picture not found or name taken: {$old}");
                    }
                }
            }
        }

        $this->info(($dry ? 'Would change' : 'Changed')." {$slugs->count()} product addresses and {$changed} pictures; {$missing} pictures left.");

        return self::SUCCESS;
    }

    /** A hard link: the same file under a new name, using no extra space. */
    private function giveSecondName(string $old, string $new): bool
    {
        $disk = Storage::disk('public');

        if (! $disk->exists($old)) {
            return false;
        }

        return $disk->exists($new)
            ? fileinode($disk->path($old)) === fileinode($disk->path($new))
            : link($disk->path($old), $disk->path($new));
    }
}
