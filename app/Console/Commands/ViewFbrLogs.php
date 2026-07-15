<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ViewFbrLogs extends Command
{
    protected $signature = 'fbr:logs {--tail=50 : Number of lines to show}';

    protected $description = 'View FBR integration logs';

    public function handle(): int
    {
        $logFile = storage_path('logs/fbr_integration.log');

        if (!File::exists($logFile)) {
            $this->error('FBR integration log file not found.');
            return 1;
        }

        $tail = (int) $this->option('tail');
        $lines = file($logFile);
        $lastLines = array_slice($lines, max(0, count($lines) - $tail));

        $this->info("=== Last {$tail} lines from FBR Integration Log ===\n");
        foreach ($lastLines as $line) {
            $this->line(rtrim($line));
        }

        return 0;
    }
}
