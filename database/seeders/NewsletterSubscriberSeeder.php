<?php

namespace Database\Seeders;

use App\Models\NewsletterSubscriber;
use Illuminate\Database\Seeder;

class NewsletterSubscriberSeeder extends Seeder
{
    public function run(): void
    {
        NewsletterSubscriber::query()->firstOrCreate(
            ['email' => 'arafat@traveler.test'],
            ['name' => 'Arafat Rahman', 'status' => 'active', 'subscribed_at' => now()->subDays(5)]
        );
        NewsletterSubscriber::query()->firstOrCreate(
            ['email' => 'nadia@traveler.test'],
            ['name' => 'Nadia Karim', 'status' => 'active', 'subscribed_at' => now()->subDays(2)]
        );
    }
}
