<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_contents', fn (Blueprint $t) => $t->string('button_file')->nullable());
    }

    public function down(): void
    {
        Schema::table('site_contents', fn (Blueprint $t) => $t->dropColumn('button_file'));
    }
};