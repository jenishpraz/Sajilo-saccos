<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savings_applications', function (Blueprint $t) {
            $t->id();
            $t->string('reference_no', 30)->unique();
            $t->string('full_name', 150)->nullable();
            $t->string('phone', 30)->nullable();
            $t->string('status', 20)->default('pending');
            $t->text('admin_note')->nullable();
            $t->timestamp('reviewed_at')->nullable();
            $t->string('ip_address', 45)->nullable();
            $t->json('details')->nullable();
            $t->timestamps();
            $t->index(['status', 'created_at']);
        });

        Schema::create('savings_form_sections', function (Blueprint $t) {
            $t->id();
            $t->string('key', 40)->unique();
            $t->string('title_en');
            $t->string('title_ne')->nullable();
            $t->text('description_en')->nullable();
            $t->text('description_ne')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('savings_form_fields', function (Blueprint $t) {
            $t->id();
            $t->string('section_key', 40)->index();
            $t->string('key', 60)->unique();
            $t->string('type', 20);
            $t->string('label_en');
            $t->string('label_ne')->nullable();
            $t->text('options_en')->nullable();
            $t->text('options_ne')->nullable();
            $t->string('width', 10)->default('full');
            $t->boolean('is_required')->default(false);
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savings_form_fields');
        Schema::dropIfExists('savings_form_sections');
        Schema::dropIfExists('savings_applications');
    }
};