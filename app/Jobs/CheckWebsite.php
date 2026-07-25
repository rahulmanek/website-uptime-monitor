<?php

namespace App\Jobs;

use App\Mail\WebsiteDown;
use App\Models\Website;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class CheckWebsite implements ShouldQueue
{
    use Queueable;

    public function __construct(public Website $website) {}

    public function handle(): void
    {
        $wasUp = $this->website->is_up;
        $isUp = $this->ping($this->website->url);

        $this->website->update([
            'is_up' => $isUp,
            'last_checked_at' => now(),
        ]);

        if ($wasUp && ! $isUp) {
            $this->website->loadMissing('client');

            Mail::to($this->website->client->email)
                ->send(new WebsiteDown($this->website->url));
        }
    }

    private function ping(string $url): bool
    {
        try {
            return Http::timeout(10)->get($url)->successful();
        } catch (\Throwable) {
            return false;
        }
    }
}
