<?php

namespace Tests\Feature;

use App\Jobs\CheckWebsite;
use App\Mail\WebsiteDown;
use App\Models\Client;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CheckWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_if_site_down(): void
    {
        Mail::fake();

        $client = Client::create(['email' => 'test@test.com']);
        $website = Website::create([
            'client_id' => $client->id,
            'url' => 'https://google.com',
            'is_up' => true,
        ]);

        Http::fake(['*' => Http::response('', 500)]);

        (new CheckWebsite($website))->handle();

        Mail::assertSent(WebsiteDown::class, function ($mail) use ($client) {
            return $mail->hasTo($client->email)
                && $mail->envelope()->subject === 'https://google.com is down!';
        });

        $this->assertFalse($website->fresh()->is_up);
    }

    public function test_no_email_if_site_up(): void
    {
        Mail::fake();

        $client = Client::create(['email' => 'test@example.com']);
        $website = Website::create([
            'client_id' => $client->id,
            'url' => 'https://example.com',
            'is_up' => false,
        ]);

        Http::fake(['*' => Http::response('ok', 200)]);

        (new CheckWebsite($website))->handle();

        Mail::assertNothingSent();
        $this->assertTrue($website->fresh()->is_up);
    }
}
