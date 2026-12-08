<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = collect(Schema::getColumns('dokumentasi_aktivitas'));
        $communityColumnExists = $columns->contains(fn (array $column) => $column['name'] === 'community_id');

        if (! $communityColumnExists) {
            Schema::table('dokumentasi_aktivitas', function (Blueprint $table): void {
                $table->unsignedBigInteger('community_id')->nullable()->after('id');
            });
        }

        $activityColumn = $columns->firstWhere('name', 'activity_id');
        if ($activityColumn && ! ($activityColumn['nullable'] ?? false)) {
            Schema::table('dokumentasi_aktivitas', function (Blueprint $table): void {
                $table->dropForeign(['activity_id']);
                $table->unsignedBigInteger('activity_id')->nullable()->change();
                $table->foreign('activity_id')->references('id')->on('activities')->cascadeOnDelete();
            });
        }

        DB::table('dokumentasi_aktivitas')
            ->join('activities', 'activities.id', '=', 'dokumentasi_aktivitas.activity_id')
            ->whereNull('dokumentasi_aktivitas.community_id')
            ->update(['dokumentasi_aktivitas.community_id' => DB::raw('activities.community_id')]);

        Schema::table('dokumentasi_aktivitas', function (Blueprint $table) use ($communityColumnExists): void {
            if (! $communityColumnExists) {
                $table->unsignedBigInteger('community_id')->nullable(false)->change();
                $table->foreign('community_id')->references('id')->on('communities')->cascadeOnDelete();
            }
        });
    }

    public function down(): void
    {
        if (DB::table('dokumentasi_aktivitas')->whereNull('activity_id')->exists()) {
            throw new RuntimeException('Community gallery records without an activity cannot be rolled back safely.');
        }

        Schema::table('dokumentasi_aktivitas', function (Blueprint $table): void {
            $table->dropForeign(['community_id']);
            $table->dropColumn('community_id');
            $table->dropForeign(['activity_id']);
            $table->unsignedBigInteger('activity_id')->nullable(false)->change();
            $table->foreign('activity_id')->references('id')->on('activities')->cascadeOnDelete();
        });
    }
};
