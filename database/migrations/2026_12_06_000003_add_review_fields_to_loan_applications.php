<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loan_applications', function (Blueprint $t) {
            $t->text('admin_note')->nullable()->after('message');
            $t->timestamp('reviewed_at')->nullable()->after('status');
        });

        DB::table('loan_applications')->where('status', 'new')->update(['status' => 'pending']);
    }

    public function down(): void
    {
        Schema::table('loan_applications', function (Blueprint $t) {
            $t->dropColumn(['admin_note', 'reviewed_at']);
        });
    }
};