<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('notices', function (Blueprint $table) {
            $table->string('cooperative_name')->nullable();
            $table->string('cooperative_tagline')->nullable();
            $table->string('header_text')->nullable();
            $table->text('footer_text')->nullable();
            $table->text('contact_address')->nullable();
            $table->string('contact_phone', 60)->nullable();
            $table->string('contact_email', 190)->nullable();
            $table->string('contact_website')->nullable();
            $table->string('notice_logo')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notices', function (Blueprint $table) {
            $table->dropColumn([
                'cooperative_name',
                'cooperative_tagline',
                'header_text',
                'footer_text',
                'contact_address',
                'contact_phone',
                'contact_email',
                'contact_website',
                'notice_logo',
            ]);
        });
    }
};
