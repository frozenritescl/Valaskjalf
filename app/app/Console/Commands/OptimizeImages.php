<?php

namespace App\Console\Commands;

use App\Models\Concert;
use App\Models\Post;
use App\Models\Ritual;
use App\Models\Shop;
use App\Support\ImageOptimizer;
use App\Support\Uploads;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Signature('images:optimize {--dry-run : Only report what would change}')]
#[Description('Convert already uploaded images to resized WebP and update the records that use them')]
class OptimizeImages extends Command
{
    private int $converted = 0;

    private int $savedBytes = 0;

    /** @var array<string, string> Paths already converted in this run (a replicated concert shares its poster file). */
    private array $convertedPaths = [];

    public function handle(): int
    {
        $this->convertColumns(Ritual::withTrashed(), ['image_es', 'image_en'], 'cover');
        $this->convertColumns(Concert::withTrashed(), ['image'], 'cover');
        $this->convertColumns(Shop::withTrashed(), ['logo'], 'logo');
        $this->convertColumns(Post::withTrashed(), ['image'], 'post');

        Concert::withTrashed()->whereNotNull('band_logos')->each(function (Concert $concert): void {
            $logos = array_map(fn (string $path) => $this->convertPath($path, 'logo') ?? $path, (array) $concert->band_logos);

            if ($logos !== $concert->band_logos && ! $this->option('dry-run')) {
                $concert->forceFill(['band_logos' => $logos])->saveQuietly();
            }
        });

        $verb = $this->option('dry-run') ? 'Se convertirían' : 'Convertidas';
        $this->info(sprintf('%s %d imágenes, ahorro %s.', $verb, $this->converted, number_format($this->savedBytes / 1048576, 1, ',', '.').' MB'));

        return self::SUCCESS;
    }

    /** @param list<string> $columns */
    private function convertColumns($query, array $columns, string $size): void
    {
        $query->where(fn ($q) => collect($columns)->each(fn (string $c) => $q->orWhereNotNull($c)))
            ->each(function (Model $model) use ($columns, $size): void {
                $changes = [];

                foreach ($columns as $column) {
                    if (filled($model->{$column}) && ($new = $this->convertPath($model->{$column}, $size))) {
                        $changes[$column] = $new;
                    }
                }

                if ($changes && ! $this->option('dry-run')) {
                    $model->forceFill($changes)->saveQuietly();
                }
            });
    }

    /** Returns the new WebP path, or null when the file is missing, already WebP or would not get smaller. */
    private function convertPath(string $path, string $size): ?string
    {
        if (isset($this->convertedPaths[$path])) {
            return $this->convertedPaths[$path];
        }

        $disk = Storage::disk(Uploads::DISK);

        if (str_ends_with(strtolower($path), '.webp') || ! $disk->exists($path)) {
            return null;
        }

        $original = $disk->get($path);
        $webp = ImageOptimizer::toWebp($original, $size);

        if ($webp === null) {
            return null;
        }

        $newPath = preg_replace('/\.[^.\/]+$/', '', $path).'.webp';
        $this->converted++;
        $this->savedBytes += strlen($original) - strlen($webp);
        $this->line(sprintf('  %s → %s (%d KB → %d KB)', $path, $newPath, strlen($original) / 1024, strlen($webp) / 1024));

        if (! $this->option('dry-run')) {
            $disk->put($newPath, $webp, 'public');
            $disk->delete($path);
        }

        return $this->convertedPaths[$path] = $newPath;
    }
}
