<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table): void {
            $table->string('locality', 80)->default('Tilak Nagar')->after('title');
            $table->index(['locality', 'category', 'transaction_type']);
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table): void {
            $table->dropIndex(['locality', 'category', 'transaction_type']);
            $table->dropColumn('locality');
        });
    }
};
