<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            if (Schema::hasColumn('borrowings', 'photo_before')) {
                $table->string('photo_before')->nullable()->change();
            } else {
                $table->string('photo_before')->nullable();
            }

            if (!Schema::hasColumn('borrowings', 'pickup_location')) {
                $table->string('pickup_location')->nullable()->after('purpose');
            }

            if (!Schema::hasColumn('borrowings', 'pickup_time')) {
                $table->time('pickup_time')->nullable()->after('pickup_location');
            }

            if (!Schema::hasColumn('borrowings', 'picked_up_at')) {
                $table->timestamp('picked_up_at')->nullable()->after('pickup_time');
            }

            if (!Schema::hasColumn('borrowings', 'picked_up_by')) {
                $table->foreignId('picked_up_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete()
                    ->after('picked_up_at');
            }

            if (!Schema::hasColumn('borrowings', 'photo_after')) {
                $table->string('photo_after')->nullable()->after('photo_before');
            }

            if (!Schema::hasColumn('borrowings', 'return_notes')) {
                $table->text('return_notes')->nullable()->after('photo_after');
            }

            if (!Schema::hasColumn('borrowings', 'returned_at')) {
                $table->timestamp('returned_at')->nullable()->after('return_notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            if (Schema::hasColumn('borrowings', 'picked_up_by')) {
                $table->dropConstrainedForeignId('picked_up_by');
            }

            $columns = array_values(array_filter([
                'pickup_location',
                'pickup_time',
                'picked_up_at',
                'photo_after',
                'return_notes',
                'returned_at',
            ], fn ($col) => Schema::hasColumn('borrowings', $col)));

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
