<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('provider_profiles')) {
            Schema::create('provider_profiles', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('user_id')->unique();
                $table->string('headline', 150);
                $table->text('bio');
                $table->json('categories');
                $table->string('service_area', 255);
                $table->unsignedTinyInteger('years_experience');
                $table->decimal('hourly_rate', 10, 2)->nullable();
                $table->timestamps();
            });
        } elseif (DB::table('provider_profiles')->exists()) {
            // A failed legacy migration may leave records; preserve them and surface incompatibility.
            throw new RuntimeException('Provider profiles already contain records. Resolve their user_id type before migration.');
        } elseif (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `provider_profiles` MODIFY `user_id` INT UNSIGNED NOT NULL');
        }

        $hasUserForeignKey = DB::getDriverName() === 'mysql'
            && DB::table('information_schema.KEY_COLUMN_USAGE')->where('TABLE_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', 'provider_profiles')->where('COLUMN_NAME', 'user_id')
                ->where('REFERENCED_TABLE_NAME', 'users')->exists();
        if (! $hasUserForeignKey) {
            Schema::table('provider_profiles', fn (Blueprint $table) => $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete());
        }
    }

    public function down(): void
    {
        if (DB::table('provider_profiles')->exists()) {
            throw new RuntimeException('Provider profiles exist. Export and review them before rolling back.');
        }
        Schema::dropIfExists('provider_profiles');
    }
};
