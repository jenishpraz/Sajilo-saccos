<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_contents', function (Blueprint $t) {
            $t->string('button_en')->nullable();
            $t->string('button_ne')->nullable();
            $t->string('button_url')->nullable();
            $t->boolean('is_active')->default(true);
        });
        DB::table('site_contents')->updateOrInsert(['key' => 'savings_cta'], [
            'title_en' => 'Ready to Start Saving?',
            'title_ne' => "\u{92c}\u{91a}\u{924} \u{917}\u{930}\u{94d}\u{928} \u{924}\u{92f}\u{93e}\u{930} \u{939}\u{941}\u{928}\u{941}\u{939}\u{941}\u{928}\u{94d}\u{91b}?",
            'body_en' => 'Open a savings account with Sajilo Savings & Credit Cooperative and start building a secure financial future.',
            'body_ne' => "\u{938}\u{91c}\u{93f}\u{932}\u{94b} \u{92c}\u{91a}\u{924} \u{924}\u{925}\u{93e} \u{90b}\u{923} \u{938}\u{939}\u{915}\u{93e}\u{930}\u{940} \u{938}\u{902}\u{938}\u{94d}\u{925}\u{93e}\u{938}\u{901}\u{917} \u{92c}\u{91a}\u{924} \u{916}\u{93e}\u{924}\u{93e} \u{916}\u{94b}\u{932}\u{94d}\u{928}\u{941}\u{939}\u{94b}\u{938}\u{94d} \u{930} \u{938}\u{941}\u{930}\u{915}\u{94d}\u{937}\u{93f}\u{924} \u{906}\u{930}\u{94d}\u{925}\u{93f}\u{915} \u{92d}\u{935}\u{93f}\u{937}\u{94d}\u{92f} \u{928}\u{93f}\u{930}\u{94d}\u{92e}\u{93e}\u{923} \u{917}\u{930}\u{94d}\u{928} \u{938}\u{941}\u{930}\u{941} \u{917}\u{930}\u{94d}\u{928}\u{941}\u{939}\u{94b}\u{938}\u{94d}\u{964}",
            'button_en' => 'Open a Savings Account',
            'button_ne' => "\u{92c}\u{91a}\u{924} \u{916}\u{93e}\u{924}\u{93e} \u{916}\u{94b}\u{932}\u{94d}\u{928}\u{941}\u{939}\u{94b}\u{938}\u{94d}",
            'button_url' => '/documents',
            'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('site_contents')->where('key', 'savings_cta')->delete();
        Schema::table('site_contents', fn (Blueprint $t) => $t->dropColumn(['button_en', 'button_ne', 'button_url', 'is_active']));
    }
};