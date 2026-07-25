<?php

namespace App\Console\Commands;

use App\Jobs\CheckWebsite;
use App\Models\Website;
use Illuminate\Console\Command;

class CheckWebsites extends Command
{
    protected $signature = 'websites:check';

    protected $description = 'Queue uptime checks for all websites';

    public function handle(): int
    {
        foreach (Website::query()->cursor() as $website) {
            CheckWebsite::dispatch($website);
        }

        return self::SUCCESS;
    }
}
