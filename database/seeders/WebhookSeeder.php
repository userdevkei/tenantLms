<?php

namespace Database\Seeders;

use App\Models\Webhook;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WebhookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $events = config('webhooks.events');

        foreach ($events as $event => $details) {
            Webhook::updateOrCreate(
                ['event' => $event],
                [
                    'description' => $details['description'],
                    'is_enabled' => true,
                    'endpoint_url' => $details['endpoint_url'],
                ]
            );
        }
    }
}
