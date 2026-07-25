<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_lists_clients_with_websites(): void
    {
        $client = Client::create(['email' => 'rahul@manek.com']);
        Website::create([
            'client_id' => $client->id,
            'url' => 'https://google.com',
        ]);

        $response = $this->getJson('/api/clients');

        $response->assertOk()
            ->assertJsonFragment(['email' => 'rahul@manek.com'])
            ->assertJsonFragment(['url' => 'https://google.com']);
    }
}
