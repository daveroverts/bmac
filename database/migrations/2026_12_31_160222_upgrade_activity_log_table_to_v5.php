<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Collection;

return new class () extends Migration {
    /**
     * Every step can run again, because MySQL and MariaDB cannot roll back schema changes after a failure.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('activity_log', 'attribute_changes')) {
            Schema::table('activity_log', function (Blueprint $table): void {
                $table->json('attribute_changes')->nullable()->after('causer_type');
            });
        }

        $this->moveChangesOutOfProperties();

        if (Schema::hasColumn('activity_log', 'batch_uuid')) {
            Schema::table('activity_log', function (Blueprint $table): void {
                $table->dropColumn('batch_uuid');
            });
        }
    }

    /**
     * The batch UUIDs themselves cannot be restored.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('activity_log', 'batch_uuid')) {
            Schema::table('activity_log', function (Blueprint $table): void {
                $table->uuid('batch_uuid')->nullable()->after('properties');
            });
        }

        if (Schema::hasColumn('activity_log', 'attribute_changes')) {
            $this->moveChangesBackIntoProperties();

            Schema::table('activity_log', function (Blueprint $table): void {
                $table->dropColumn('attribute_changes');
            });
        }
    }

    /**
     * Decodes in PHP, because PostgreSQL has no JSON operators for the text column `properties`.
     */
    private function moveChangesOutOfProperties(): void
    {
        DB::table('activity_log')
            ->select(['id', 'properties'])
            ->whereNotNull('properties')
            ->chunkById(500, function (Collection $activities): void {
                foreach ($activities as $activity) {
                    $properties = $this->decode($activity->properties);
                    $changes = array_intersect_key($properties, ['attributes' => true, 'old' => true]);

                    if ($changes === []) {
                        continue;
                    }

                    $remaining = array_diff_key($properties, $changes);

                    DB::table('activity_log')->where('id', $activity->id)->update([
                        'attribute_changes' => $this->encode($changes),
                        'properties' => $remaining === [] ? null : $this->encode($remaining),
                    ]);
                }
            });
    }

    private function moveChangesBackIntoProperties(): void
    {
        DB::table('activity_log')
            ->select(['id', 'properties', 'attribute_changes'])
            ->whereNotNull('attribute_changes')
            ->chunkById(500, function (Collection $activities): void {
                foreach ($activities as $activity) {
                    $changes = $this->decode($activity->attribute_changes);

                    if ($changes === []) {
                        continue;
                    }

                    DB::table('activity_log')->where('id', $activity->id)->update([
                        'attribute_changes' => null,
                        'properties' => $this->encode([...$this->decode($activity->properties), ...$changes]),
                    ]);
                }
            });
    }

    /**
     * Nested values stay objects, so an empty object is not turned into an empty array.
     *
     * @return array<string, mixed>
     */
    private function decode(?string $json): array
    {
        $decoded = json_decode($json ?? '');

        return is_object($decoded) ? get_object_vars($decoded) : [];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function encode(array $data): string
    {
        return json_encode($data, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION);
    }
};
