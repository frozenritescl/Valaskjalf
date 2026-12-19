<?php

namespace App\Providers;

use App\Support\ImageOptimizer;
use Carbon\Carbon;
use Filament\Forms\Components\BaseFileUpload;
use Filament\Forms\Components\FileUpload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Carbon::setLocale('es');
        Model::preventLazyLoading(! $this->app->isProduction());

        if ($this->app->isProduction()) {
            URL::forceHttps();
        }

        // ->optimized('cover'|'post'|'logo') on any FileUpload: stores a resized WebP, or the original if that fails.
        FileUpload::macro('optimized', function (string $size): FileUpload {
            /** @var FileUpload $this */
            return $this->saveUploadedFileUsing(function (BaseFileUpload $component, TemporaryUploadedFile $file) use ($size): ?string {
                return ImageOptimizer::store((string) $file->get(), $component->getDiskName(), $component->getDirectory() ?? '', $size)
                    ?? $component->saveUploadedFile($file);
            });
        });
    }
}
