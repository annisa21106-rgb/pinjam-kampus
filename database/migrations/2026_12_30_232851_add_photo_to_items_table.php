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
    Schema::table('items', function (Blueprint $table) {
        if (!Schema::hasColumn('items', 'photo')) {
            $table->string('photo')->nullable()->after('condition_status');
        }
    });
}

public function down(): void
{
    Schema::table('items', function (Blueprint $table) {
        if (Schema::hasColumn('items', 'photo')) {
            $table->dropColumn('photo');
        }
    });
}
};
