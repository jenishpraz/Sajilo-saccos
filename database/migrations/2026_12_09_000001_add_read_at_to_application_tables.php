<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    private array $tables = ['membership_applications', 'loan_applications', 'savings_applications'];
    public function up(): void {
        foreach ($this->tables as $t) {
            if (! Schema::hasColumn($t, 'read_at')) {
                Schema::table($t, fn (Blueprint $b) => $b->timestamp('read_at')->nullable());
                DB::table($t)->update(['read_at' => now()]);
            }
        }
    }
    public function down(): void {
        foreach ($this->tables as $t) {
            if (Schema::hasColumn($t, 'read_at')) { Schema::table($t, fn (Blueprint $b) => $b->dropColumn('read_at')); }
        }
    }
};