<?php

namespace App\Console\Commands;

use App\Models\Resume;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PrivatizeResumeFiles extends Command
{
    protected $signature = 'resumes:privatize {--dry-run : Show what would be moved without changing files}';
    protected $description = 'Move legacy resume files from public storage to the private local disk.';

    public function handle(): int
    {
        $moved = 0; $missing = 0;
        Resume::query()->orderBy('id')->chunkById(100, function ($resumes) use (&$moved, &$missing) {
            foreach ($resumes as $resume) {
                $path = $resume->file_path;
                if (Storage::disk('local')->exists($path)) {
                    if (Storage::disk('public')->exists($path) && ! $this->option('dry-run')) Storage::disk('public')->delete($path);
                    continue;
                }
                if (! Storage::disk('public')->exists($path)) {
                    $this->warn("Missing: {$path}"); $missing++; continue;
                }
                $this->line(($this->option('dry-run') ? 'Would move: ' : 'Moving: ').$path);
                if (! $this->option('dry-run')) {
                    Storage::disk('local')->put($path, Storage::disk('public')->get($path));
                    Storage::disk('public')->delete($path);
                }
                $moved++;
            }
        });
        $this->info("Resume files processed: {$moved}; missing: {$missing}.");
        return self::SUCCESS;
    }
}
