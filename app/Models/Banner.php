<?php

namespace App\Models;

use App\Services\MediaService;

class Banner extends ContentModel
{
    protected array $fileFields = ['image'];

    protected static function booted(): void
    {
        static::deleting(function ($m) {
            foreach ((array) $m->extra_images as $p) {
                MediaService::delete($p);
            }
        });
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'extra_images' => 'array'];
    }
}
