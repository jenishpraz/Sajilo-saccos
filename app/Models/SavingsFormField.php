<?php

namespace App\Models;

use Illuminate\Support\Str;

class SavingsFormField extends ContentModel
{
    protected $table = 'savings_form_fields';

    protected $casts = ['is_active' => 'boolean', 'is_required' => 'boolean'];

    protected static function booted(): void
    {
        static::creating(function (self $m) {
            if (! $m->key) {
                $m->key = 'x_'.Str::lower(Str::random(8));
            }
        });
    }

    /** Option value (English line) => label shown in the current language. */
    public function optionsList(): array
    {
        $en = preg_split('/\r?\n/', (string) $this->options_en);
        $ne = preg_split('/\r?\n/', (string) $this->options_ne);
        $nepali = app()->getLocale() === 'ne';
        $out = [];
        foreach ($en as $i => $value) {
            $value = trim($value);
            if ($value === '') {
                continue;
            }
            $label = trim($ne[$i] ?? '');
            $out[$value] = ($nepali && $label !== '') ? $label : $value;
        }

        return $out;
    }
}