<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membership_applications', function (Blueprint $table) {
            $table->json('details')->nullable()->after('message');
            $table->string('voter_id_document')->nullable()->after('document');
            $table->string('passport_document')->nullable()->after('voter_id_document');
        });
    }

    public function down(): void
    {
        Schema::table('membership_applications', function (Blueprint $table) {
            $table->dropColumn(['details', 'voter_id_document', 'passport_document']);
        });
    }
};
