<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanApplication extends Model
{
    public const STATUSES = [
        'pending' => 'Pending',
        'under_review' => 'Under review',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ];

    protected $fillable = [
        'reference_no', 'submission_token', 'full_name', 'phone', 'email', 'address', 'loan_type',
        'amount', 'purpose', 'monthly_income', 'repayment_period', 'message', 'admin_note', 'status',
        'reviewed_at', 'ip_address', 'details', 'photo',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'monthly_income' => 'decimal:2', 'reviewed_at' => 'datetime', 'details' => 'array'];
    }
}