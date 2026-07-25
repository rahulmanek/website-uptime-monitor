<?php

namespace Tests\Feature;

use App\Jobs\CheckWebsite;
use App\Models\Client;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class CheckWebsitesCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_dispatches_check_job_for_all_websites(): void
    {
        Queue::fake();

        $client = Client::create(['email' => 'test@test.com']);
        Website::create(['client_id' => $client->id, 'url' => 'https://a.com']);
        Website::create(['client_id' => $client->id, 'url' => 'https://b.com']);

        $this->artisan('websites:check')->assertSuccessful();

        Queue::assertPushed(CheckWebsite::class, 2);
    }
}
