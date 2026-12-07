<?php

namespace App\Models;

class SiteContent extends ContentModel
{
    protected $table = 'site_contents';

    protected array $fileFields = ['image', 'button_file'];

    protected $casts = ['is_active' => 'boolean'];

    /** Fetch every content block keyed by its key (cached by callers). */
    public static function keyed()
    {
        return static::query()->get()->keyBy('key');
    }
}
