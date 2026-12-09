<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loan_applications', function (Blueprint $t) {
            $t->json('details')->nullable();
            $t->string('photo', 255)->nullable();
        });
        Schema::table('loan_applications', function (Blueprint $t) {
            $t->string('email', 190)->nullable()->change();
            $t->string('address', 255)->nullable()->change();
            $t->string('loan_type', 190)->nullable()->change();
            $t->text('purpose')->nullable()->change();
            $t->decimal('monthly_income', 14, 2)->nullable()->change();
            $t->string('repayment_period', 60)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('loan_applications', function (Blueprint $t) {
            $t->dropColumn(['details', 'photo']);
        });
    }
};