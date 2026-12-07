<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('savings_form_sections', fn (Blueprint $t) => $t->string('show_if', 120)->nullable()->after('is_active'));
        $now = now();

        DB::table('savings_form_sections')->where('key', 'application')->update([
            'description_en' => 'Please fill in the form below. Fields marked * are required.',
        ]);
        DB::table('savings_form_sections')->where('key', 'savings')->update([
            'title_en' => 'Savings type & account operation', 'title_ne' => "\u{92c}\u{91a}\u{924}\u{915}\u{94b} \u{92a}\u{94d}\u{930}\u{915}\u{93e}\u{930} \u{930} \u{916}\u{93e}\u{924}\u{93e} \u{938}\u{902}\u{91a}\u{93e}\u{932}\u{928}",
            'description_en' => 'Select the savings type(s) you want to open and how the account will be operated.',
            'description_ne' => "\u{916}\u{94b}\u{932}\u{94d}\u{928} \u{91a}\u{93e}\u{939}\u{947}\u{915}\u{94b} \u{92c}\u{91a}\u{924}\u{915}\u{94b} \u{92a}\u{94d}\u{930}\u{915}\u{93e}\u{930} \u{930} \u{916}\u{93e}\u{924}\u{93e} \u{938}\u{902}\u{91a}\u{93e}\u{932}\u{928} \u{91b}\u{93e}\u{928}\u{94d}\u{928}\u{941}\u{939}\u{94b}\u{938}\u{94d} \u{964}", 'sort_order' => 4,
        ]);
        DB::table('savings_form_sections')->where('key', 'minor')->update(['show_if' => 'is_minor', 'sort_order' => 5]);
        DB::table('savings_form_sections')->where('key', 'signatories')->update([
            'key' => 'joint', 'title_en' => 'Other account holders', 'title_ne' => "\u{938}\u{902}\u{92f}\u{941}\u{915}\u{94d}\u{924}/\u{905}\u{928}\u{94d}\u{92f} \u{916}\u{93e}\u{924}\u{93e}\u{915}\u{93e} \u{905}\u{928}\u{94d}\u{92f} \u{916}\u{93e}\u{924}\u{93e}\u{935}\u{93e}\u{932}\u{93e}",
            'description_en' => 'Fill this only for joint or other accounts.', 'description_ne' => "\u{938}\u{902}\u{92f}\u{941}\u{915}\u{94d}\u{924} \u{935}\u{93e} \u{905}\u{928}\u{94d}\u{92f} \u{916}\u{93e}\u{924}\u{93e}\u{915}\u{94b} \u{932}\u{93e}\u{917}\u{93f} \u{92e}\u{93e}\u{924}\u{94d}\u{930} \u{92d}\u{930}\u{94d}\u{928}\u{941}\u{939}\u{94b}\u{938}\u{94d} \u{964}",
            'show_if' => 'operation=Joint|Other', 'sort_order' => 6,
        ]);
        DB::table('savings_form_fields')->where('section_key', 'signatories')->update(['section_key' => 'joint']);

        // Internal / duplicated items are not asked from the applicant.
        DB::table('savings_form_fields')->whereIn('key', ['account_type', 'sign1_name', 'sign1_file', 'introducer_sign'])->delete();

        DB::table('savings_form_fields')->where('key', 'savings_types')->update(['section_key' => 'savings', 'sort_order' => 20]);
        DB::table('savings_form_fields')->where('key', 'operation')->update(['section_key' => 'savings', 'sort_order' => 21, 'is_required' => true]);
        DB::table('savings_form_fields')->where('key', 'special_instruction')->update(['section_key' => 'savings', 'sort_order' => 23]);
        foreach ([2, 3, 4] as $n) {
            DB::table('savings_form_fields')->where('key', "sign{$n}_name")->update(['label_en' => "Account holder {$n} - name"]);
            DB::table('savings_form_fields')->where('key', "sign{$n}_file")->update(['label_en' => "Account holder {$n} - thumbprint & signature"]);
        }
        DB::table('savings_form_fields')->updateOrInsert(['key' => 'is_minor'], [
            'section_key' => 'savings', 'type' => 'check', 'is_required' => false, 'width' => 'full',
            'label_en' => 'The account holder is a minor', 'label_ne' => "\u{916}\u{93e}\u{924}\u{93e}\u{935}\u{93e}\u{932} \u{928}\u{93e}\u{92c}\u{93e}\u{932}\u{915} \u{92d}\u{90f}\u{92e}\u{93e}",
            'sort_order' => 22, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
        ]);

        DB::table('site_contents')->updateOrInsert(['key' => 'savings_form'], [
            'title_en' => 'Savings Account Application', 'title_ne' => "\u{916}\u{93e}\u{924}\u{93e} \u{916}\u{94b}\u{932}\u{94d}\u{928}\u{947} \u{92c}\u{93e}\u{930}\u{947} \u{928}\u{93f}\u{935}\u{947}\u{926}\u{928}",
            'body_en' => 'Fill in the details below to apply for a savings account.', 'body_ne' => "\u{92c}\u{91a}\u{924} \u{916}\u{93e}\u{924}\u{93e} \u{916}\u{94b}\u{932}\u{94d}\u{928} \u{924}\u{932} \u{926}\u{93f}\u{907}\u{90f}\u{915}\u{94b} \u{935}\u{93f}\u{935}\u{930}\u{923} \u{92d}\u{930}\u{94d}\u{928}\u{941}\u{939}\u{94b}\u{938}\u{94d} \u{964}",
            'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        Schema::table('savings_form_sections', fn (Blueprint $t) => $t->dropColumn('show_if'));
    }
};