<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SavingsApplication extends Model
{
    public const STATUSES = [
        'pending' => 'Pending',
        'under_review' => 'Under review',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ];

    protected $guarded = ['id'];

    protected $casts = ['details' => 'array', 'reviewed_at' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(function (self $m) {
            if (! $m->reference_no) {
                do {
                    $ref = 'SV-'.date('Y').'-'.strtoupper(Str::random(6));
                } while (static::where('reference_no', $ref)->exists());
                $m->reference_no = $ref;
            }
        });
    }
}