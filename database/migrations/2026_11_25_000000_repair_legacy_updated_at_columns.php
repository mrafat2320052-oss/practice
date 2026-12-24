<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['users', 'bookings', 'bidding_posts', 'bids'] as $table) {
            if (Schema::hasTable($table) && ! Schema::hasColumn($table, 'updated_at')) {
                Schema::table($table, fn (Blueprint $blueprint) => $blueprint->timestamp('updated_at')->nullable());

                if (Schema::hasColumn($table, 'created_at')) {
                    DB::table($table)->whereNull('updated_at')->update(['updated_at' => DB::raw('created_at')]);
                }
            }
        }
    }

    public function down(): void
    {
        // Keep repaired legacy columns to preserve compatibility with existing records.
    }
};
