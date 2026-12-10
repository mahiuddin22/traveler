<?php

namespace Database\Seeders;

use App\Models\Notice;
use Illuminate\Database\Seeder;

class NoticeSeeder extends Seeder
{
    public function run(): void
    {
        if (Notice::query()->count() > 0) {
            return;
        }

        Notice::create([
            'title' => 'Winter Sajek & Bandarban Departures Open',
            'message' => 'Early-bird seats for December–January hill expeditions are now open. Use WELCOME10 at checkout for 10% instant savings.',
            'type' => 'promo',
            'target' => 'all',
            'is_active' => true,
            'expires_at' => now()->addDays(30),
        ]);
    }
}
