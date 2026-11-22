<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\GalleryPhoto;
use App\Services\MediaService;
use Illuminate\Console\Command;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class GalleryImport extends Command
{
    protected $signature = 'gallery:import {folder : Folder containing the photos} {--category=Programs : Gallery category (English name)}';

    protected $description = 'Import every jpg/png/webp in a folder into the photo gallery';

    public function handle(): int
    {
        $folder = rtrim((string) $this->argument('folder'), '\\/');
        if (! is_dir($folder)) {
            $this->error("Folder not found: {$folder}");

            return self::FAILURE;
        }

        $categoryId = Category::where('type', 'gallery')->where('name_en', $this->option('category'))->value('id');
        if (! $categoryId) {
            $this->warn('Category not found; photos will be imported without a category.');
        }

        $files = collect(glob($folder.DIRECTORY_SEPARATOR.'*.*'))
            ->filter(fn ($f) => preg_match('/\.(jpe?g|png|webp)$/i', $f))
            ->sort(SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        if ($files->isEmpty()) {
            $this->warn('No jpg/png/webp files found.');

            return self::SUCCESS;
        }

        $order = (int) GalleryPhoto::max('sort_order');
        $added = 0;

        foreach ($files as $file) {
            $name = pathinfo($file, PATHINFO_FILENAME);
            $title = Str::title(trim(preg_replace('/[-_\s]+/', ' ', $name)));

            if (GalleryPhoto::where('title_en', $title)->exists()) {
                $this->line("skip  {$title} (already in gallery)");

                continue;
            }

            $mime = mime_content_type($file) ?: 'image/jpeg';
            $upload = new UploadedFile($file, basename($file), $mime, null, true);
            $path = MediaService::storeImage($upload, 'gallery', 2000);

            GalleryPhoto::create([
                'category_id' => $categoryId,
                'title_en' => $title,
                'image' => $path,
                'sort_order' => ++$order,
                'is_active' => true,
            ]);

            $this->info("added {$title}");
            $added++;
        }

        $this->info("Done. {$added} photo(s) imported.");

        return self::SUCCESS;
    }
}
