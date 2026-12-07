<?php

namespace App\Models;

use Illuminate\Support\Str;

class SavingsFormSection extends ContentModel
{
    protected $table = 'savings_form_sections';

    protected $casts = ['is_active' => 'boolean'];

    protected static function booted(): void
    {
        static::creating(function (self $m) {
            if (! $m->key) {
                $m->key = 's_'.Str::lower(Str::random(8));
            }
        });
    }
}