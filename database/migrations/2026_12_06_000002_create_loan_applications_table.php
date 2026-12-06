<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_applications', function (Blueprint $t) {
            $t->id();
            $t->string('reference_no', 30)->unique();
            $t->string('submission_token', 64)->nullable()->unique();
            $t->string('full_name', 190);
            $t->string('phone', 30);
            $t->string('email', 190);
            $t->string('address', 255);
            $t->string('loan_type', 190);
            $t->decimal('amount', 14, 2);
            $t->text('purpose');
            $t->decimal('monthly_income', 14, 2);
            $t->string('repayment_period', 60);
            $t->text('message')->nullable();
            $t->string('status', 20)->default('new');
            $t->string('ip_address', 45)->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_applications');
    }
};