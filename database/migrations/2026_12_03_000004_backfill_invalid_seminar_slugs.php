<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('seminars')) {
            return;
        }

        DB::table('seminars')
            ->select(['id', 'title', 'slug'])
            ->orderBy('id')
            ->each(function (object $seminar): void {
                $currentSlug = trim((string) $seminar->slug);

                if ($currentSlug !== '' && ! str_starts_with($currentSlug, '-')) {
                    return;
                }

                $base = Str::slug((string) $seminar->title) ?: 'seminar';
                $slug = $base;
                $suffix = 2;

                while (
                    DB::table('seminars')
                        ->where('slug', $slug)
                        ->where('id', '!=', $seminar->id)
                        ->exists()
                ) {
                    $slug = "{$base}-{$suffix}";
                    $suffix++;
                }

                DB::table('seminars')
                    ->where('id', $seminar->id)
                    ->update(['slug' => $slug]);
            });
    }

    public function down(): void
    {
        // Preserve repaired slugs because they are used in public URLs.
    }
};
