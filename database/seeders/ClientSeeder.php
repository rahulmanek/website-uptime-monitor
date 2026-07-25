<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            'rahul@1.com' => [
                'https://google.com',
                'https://instagram.com',
                'https://laaaraavell.com',
            ],
            'manek@1.com' => [
                'https://wrong-domain-name.com',
                'https://wrong-domain-name-2.com',
                'https://facebook.com',
            ],
        ];

        foreach ($clients as $email => $urls) {
            $client = Client::firstOrCreate(['email' => $email]);

            foreach ($urls as $url) {
                $client->websites()->firstOrCreate(['url' => $url]);
            }
        }
    }
}
